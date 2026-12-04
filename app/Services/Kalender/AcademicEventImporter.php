<?php

namespace App\Services\Kalender;

use App\Models\Kalender\AcademicEvent;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use SimpleXMLElement;
use Throwable;
use ZipArchive;

class AcademicEventImporter
{
    private const REQUIRED_COLUMNS = [
        'title',
        'category',
        'academic_year',
        'semester',
        'start_date',
    ];

    /**
     * @return array{inserted: int, updated: int, skipped: int, errors: array<int, string>, first_date: ?string}
     */
    public function import(UploadedFile $file, int $userId, bool $updateExisting = true): array
    {
        $rawRows = $this->parseFile($file);

        if (count($rawRows) < 2) {
            throw new RuntimeException('Berkas tidak memiliki baris data untuk diimpor.');
        }

        $headerMap = $this->mapHeaders($rawRows[0]);
        $validCategories = array_keys(AcademicEvent::CATEGORIES);
        $validSemesters = ['ganjil', 'genap', 'pendek'];

        $normalized = [];
        $errors = [];
        $skipped = 0;

        foreach (array_slice($rawRows, 1, null, true) as $rowIndex => $row) {
            $lineNumber = $rowIndex + 1;

            if ($this->isRowEmpty($row)) {
                continue;
            }

            $title = trim((string) ($row[$headerMap['title']] ?? ''));
            $category = strtolower(trim((string) ($row[$headerMap['category']] ?? '')));
            $academicYear = trim((string) ($row[$headerMap['academic_year']] ?? ''));
            $semester = strtolower(trim((string) ($row[$headerMap['semester']] ?? '')));
            $startRaw = $row[$headerMap['start_date']] ?? '';
            $endRaw = isset($headerMap['end_date']) ? ($row[$headerMap['end_date']] ?? '') : '';

            if ($title === '') {
                $errors[] = "Baris {$lineNumber}: Kolom title wajib diisi.";
                $skipped++;
                continue;
            }

            if (mb_strlen($title) > 160) {
                $title = mb_substr($title, 0, 160);
            }

            if (! in_array($category, $validCategories, true)) {
                $errors[] = "Baris {$lineNumber}: Kategori '{$category}' tidak dikenali.";
                $skipped++;
                continue;
            }

            if (! preg_match('/^\d{4}\/\d{4}$/', $academicYear)) {
                $errors[] = "Baris {$lineNumber}: Format academic_year '{$academicYear}' harus YYYY/YYYY (contoh: 2026/2027).";
                $skipped++;
                continue;
            }

            if (! in_array($semester, $validSemesters, true)) {
                $errors[] = "Baris {$lineNumber}: Semester '{$semester}' harus ganjil, genap, atau pendek.";
                $skipped++;
                continue;
            }

            $startDate = $this->parseDateValue($startRaw);
            if ($startDate === null) {
                $errors[] = "Baris {$lineNumber}: Format start_date tidak valid.";
                $skipped++;
                continue;
            }

            $endDate = trim((string) $endRaw) === '' ? $startDate : $this->parseDateValue($endRaw);
            if ($endDate === null) {
                $errors[] = "Baris {$lineNumber}: Format end_date tidak valid.";
                $skipped++;
                continue;
            }

            if ($endDate < $startDate) {
                $errors[] = "Baris {$lineNumber}: end_date ({$endDate}) lebih awal dari start_date ({$startDate}).";
                $skipped++;
                continue;
            }

            $location = isset($headerMap['location']) ? trim((string) ($row[$headerMap['location']] ?? '')) : '';
            $description = isset($headerMap['description']) ? trim((string) ($row[$headerMap['description']] ?? '')) : '';
            $isHoliday = isset($headerMap['is_holiday'])
                ? $this->parseBoolean($row[$headerMap['is_holiday']] ?? '0', $category === 'libur')
                : ($category === 'libur');
            $isPublic = isset($headerMap['is_public'])
                ? $this->parseBoolean($row[$headerMap['is_public']] ?? '1', true)
                : true;

            $dedupeKey = mb_strtolower($title) . '|' . $startDate;

            $normalized[$dedupeKey] = [
                'title' => $title,
                'category' => $category,
                'academic_year' => $academicYear,
                'semester' => $semester,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'location' => $location !== '' ? mb_substr($location, 0, 140) : null,
                'description' => $description !== '' ? mb_substr($description, 0, 1000) : null,
                'is_holiday' => $isHoliday,
                'is_public' => $isPublic,
                'created_by' => $userId,
            ];
        }

        if ($normalized === []) {
            return [
                'inserted' => 0,
                'updated' => 0,
                'skipped' => $skipped,
                'errors' => array_slice($errors, 0, 8),
                'first_date' => null,
            ];
        }

        $inserted = 0;
        $updated = 0;
        $firstDate = null;
        $now = now();

        DB::transaction(function () use ($normalized, $updateExisting, $now, &$inserted, &$updated, &$firstDate) {
            $dates = array_unique(array_column($normalized, 'start_date'));

            // 1 query tunggal + lockForUpdate untuk mencegah race condition antar-admin
            $existingRecords = AcademicEvent::query()
                ->whereIn('start_date', $dates)
                ->lockForUpdate()
                ->get()
                ->keyBy(fn(AcademicEvent $ev) => mb_strtolower($ev->title) . '|' . $ev->start_date->toDateString());

            $toInsert = [];

            foreach ($normalized as $key => $payload) {
                if ($firstDate === null || $payload['start_date'] < $firstDate) {
                    $firstDate = $payload['start_date'];
                }

                /** @var AcademicEvent|null $existing */
                $existing = $existingRecords->get($key);

                if ($existing !== null) {
                    if ($updateExisting) {
                        $existing->update([
                            'category' => $payload['category'],
                            'academic_year' => $payload['academic_year'],
                            'semester' => $payload['semester'],
                            'end_date' => $payload['end_date'],
                            'location' => $payload['location'],
                            'description' => $payload['description'],
                            'is_holiday' => $payload['is_holiday'],
                            'is_public' => $payload['is_public'],
                        ]);
                        $updated++;
                    }
                    continue;
                }

                $payload['created_at'] = $now;
                $payload['updated_at'] = $now;
                $toInsert[] = $payload;
            }

            // Batch insert per 250 baris (zero N+1)
            foreach (array_chunk($toInsert, 250) as $chunk) {
                AcademicEvent::query()->insert($chunk);
                $inserted += count($chunk);
            }
        });

        return [
            'inserted' => $inserted,
            'updated' => $updated,
            'skipped' => $skipped,
            'errors' => array_slice($errors, 0, 8),
            'first_date' => $firstDate,
        ];
    }

    /**
     * @return array<int, array<int, string>>
     */
    /**
     * @return array<int, array<int, string>>
     */
    private function parseFile(UploadedFile $file): array
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $path = $file->getRealPath();

        if ($path === false) {
            throw new RuntimeException('Berkas sementara tidak dapat dibaca oleh server.');
        }

        if (in_array($ext, ['csv', 'txt'], true)) {
            return $this->parseCsv($path);
        }

        if ($ext === 'xlsx') {
            return $this->parseXlsx($path);
        }

        throw new RuntimeException('Format berkas tidak didukung. Gunakan format .xlsx atau .csv.');
    }

    /**
     * @return array<int, array<int, string>>
     */
    private function parseCsv(string $path): array
    {
        $handle = fopen($path, 'r');
        if ($handle === false) {
            throw new RuntimeException('Gagal membuka berkas CSV.');
        }

        $firstLine = fgets($handle) ?: '';
        $firstLine = preg_replace('/^\xEF\xBB\xBF/', '', $firstLine);
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
        rewind($handle);

        $rows = [];
        while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
            if (isset($data[0])) {
                $data[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $data[0]);
            }
            $rows[] = array_map(static fn($v) => (string) $v, $data);
        }

        fclose($handle);
        return $rows;
    }

    /**
     * Pembaca .xlsx native berbasis ZipArchive + SimpleXML (ringan & cepat tanpa dependensi tambahan).
     *
     * @return array<int, array<int, string>>
     */
    private function parseXlsx(string $path): array
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP ZipArchive tidak aktif. Silakan unggah dalam format .csv.');
        }

        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('Berkas .xlsx rusak atau tidak dapat dibuka.');
        }

        $sharedStrings = [];
        $sharedXmlRaw = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXmlRaw !== false) {
            $sharedXml = new SimpleXMLElement($sharedXmlRaw);
            foreach ($sharedXml->si as $si) {
                if (isset($si->t)) {
                    $sharedStrings[] = (string) $si->t;
                } else {
                    $text = '';
                    foreach ($si->r as $run) {
                        $text .= (string) $run->t;
                    }
                    $sharedStrings[] = $text;
                }
            }
        }

        $sheetXmlRaw = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXmlRaw === false) {
            throw new RuntimeException('Worksheet pertama pada berkas .xlsx tidak ditemukan.');
        }

        $sheetXml = new SimpleXMLElement($sheetXmlRaw);
        $rows = [];

        foreach ($sheetXml->sheetData->row as $rowNode) {
            $rowValues = [];
            foreach ($rowNode->c as $cell) {
                $ref = (string) $cell['r'];
                $colIdx = $this->columnIndexFromRef($ref);
                $type = (string) $cell['t'];

                if ($type === 's') {
                    $idx = (int) $cell->v;
                    $val = $sharedStrings[$idx] ?? '';
                } elseif ($type === 'inlineStr') {
                    $val = (string) ($cell->is->t ?? '');
                } else {
                    $val = (string) ($cell->v ?? '');
                }

                $rowValues[$colIdx] = $val;
            }

            if ($rowValues !== []) {
                $maxCol = max(array_keys($rowValues));
                $filled = [];
                for ($i = 0; $i <= $maxCol; $i++) {
                    $filled[$i] = $rowValues[$i] ?? '';
                }
                $rows[] = $filled;
            }
        }

        return $rows;
    }

    /**
     * @param array<int, string> $headerRow
     * @return array<string, int>
     */
    private function mapHeaders(array $headerRow): array
    {
        $map = [];
        foreach ($headerRow as $idx => $name) {
            $clean = strtolower(trim(str_replace('*', '', (string) $name)));
            if ($clean !== '') {
                $map[$clean] = $idx;
            }
        }

        $missing = array_diff(self::REQUIRED_COLUMNS, array_keys($map));
        if ($missing !== []) {
            throw new RuntimeException(
                'Header kolom wajib tidak lengkap: ' . implode(', ', $missing) . '. Gunakan template resmi.'
            );
        }

        return $map;
    }

    private function parseDateValue(mixed $raw): ?string
    {
        $str = trim((string) $raw);
        if ($str === '') {
            return null;
        }

        if (is_numeric($str) && (float) $str > 25000 && (float) $str < 100000) {
            $unixTimestamp = (int) round(((float) $str - 25569) * 86400);
            return Carbon::createFromTimestampUTC($unixTimestamp)->toDateString();
        }

        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'Y/m/d', 'd M Y'] as $format) {
            try {
                $dt = Carbon::createFromFormat($format, $str);
                if ($dt !== false && $dt->format($format) === $str) {
                    return $dt->toDateString();
                }
            } catch (Throwable) {
            }
        }

        try {
            return Carbon::parse($str)->toDateString();
        } catch (Throwable) {
            return null;
        }
    }

    private function parseBoolean(mixed $raw, bool $default): bool
    {
        $val = strtolower(trim((string) $raw));
        if ($val === '') {
            return $default;
        }

        return in_array($val, ['1', 'true', 'ya', 'yes', 'y', 'aktif'], true);
    }

    private function isRowEmpty(array $row): bool
    {
        foreach ($row as $cell) {
            if (trim((string) $cell) !== '') {
                return false;
            }
        }
        return true;
    }

    private function columnIndexFromRef(string $cellRef): int
    {
        $letters = preg_replace('/[^A-Z]/', '', strtoupper($cellRef));
        $index = 0;
        $len = strlen($letters);
        for ($i = 0; $i < $len; $i++) {
            $index = $index * 26 + (ord($letters[$i]) - 64);
        }
        return max(0, $index - 1);
    }
}
