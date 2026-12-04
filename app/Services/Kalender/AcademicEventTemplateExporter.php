<?php

namespace App\Services\Kalender;

use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;

class AcademicEventTemplateExporter
{
    public const HEADERS = [
        'title',
        'category',
        'academic_year',
        'semester',
        'start_date',
        'end_date',
        'location',
        'description',
        'is_holiday',
        'is_public',
    ];

    public function download(): StreamedResponse
    {
        $rows = [
            self::HEADERS,
            [
                'Awal Perkuliahan Semester Genap TA 2026/2027',
                'perkuliahan',
                '2026/2027',
                'genap',
                '2027-02-08',
                '2027-02-08',
                'Seluruh Fakultas & Program Studi',
                'Hari pertama kegiatan perkuliahan aktif semester genap.',
                '0',
                '1',
            ],
            [
                'Ujian Tengah Semester (UTS) Genap TA 2026/2027',
                'ujian',
                '2026/2027',
                'genap',
                '2027-04-05',
                '2027-04-16',
                'Gedung Kuliah Terpadu & Lab CBT',
                'Pelaksanaan evaluasi tengah semester untuk seluruh mata kuliah.',
                '0',
                '1',
            ],
        ];

        if (class_exists(ZipArchive::class)) {
            return $this->streamXlsx($rows, 'template_kalender_akademik.xlsx');
        }

        return $this->streamCsv($rows, 'template_kalender_akademik.csv');
    }

    /**
     * Bangun berkas .xlsx murni yang ringan dan langsung terbaca di Microsoft Excel / LibreOffice / WPS.
     */
    private function streamXlsx(array $rows, string $filename): StreamedResponse
    {
        $tmpFile = tempnam(sys_get_temp_dir(), 'cal_tpl_');
        $zip = new ZipArchive();
        $zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $zip->addFromString('[Content_Types].xml', <<<'XML'
                <?xml version="1.0" encoding="UTF-8" standalone="yes"?>
                <Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
                    <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
                    <Default Extension="xml" ContentType="application/xml"/>
                    <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
                    <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
                    <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
                </Types>
            XML);

        $zip->addFromString('_rels/.rels', <<<'XML'
                <?xml version="1.0" encoding="UTF-8" standalone="yes"?>
                <Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
                    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
                </Relationships>
            XML);

        $zip->addFromString('xl/_rels/workbook.xml.rels', <<<'XML'
                <?xml version="1.0" encoding="UTF-8" standalone="yes"?>
                <Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
                    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
                    <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
                </Relationships>
            XML);

        $zip->addFromString('xl/workbook.xml', <<<'XML'
                <?xml version="1.0" encoding="UTF-8" standalone="yes"?>
                <workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
                    <sheets>
                        <sheet name="KalenderAkademik" sheetId="1" r:id="rId1"/>
                    </sheets>
                </workbook>
            XML);

        $zip->addFromString('xl/styles.xml', <<<'XML'
                <?xml version="1.0" encoding="UTF-8" standalone="yes"?>
                <styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
                    <fonts count="2">
                        <font><sz val="11"/><name val="Calibri"/></font>
                        <font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>
                    </fonts>
                    <fills count="3">
                        <fill><patternFill patternType="none"/></fill>
                        <fill><patternFill patternType="gray125"/></fill>
                        <fill><patternFill patternType="solid"><fgColor rgb="FF1E3A8A"/></patternFill></fill>
                    </fills>
                    <borders count="1"><border/></borders>
                    <cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
                    <cellXfs count="2">
                        <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>
                        <xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>
                    </cellXfs>
                </styleSheet>
            XML);

        $sheetRowsXml = '';
        foreach ($rows as $rIdx => $row) {
            $rowNum = $rIdx + 1;
            $styleAttr = $rowNum === 1 ? ' s="1"' : '';
            $sheetRowsXml .= "<row r=\"{$rowNum}\">";

            foreach ($row as $cIdx => $val) {
                $colLetter = $this->columnLetter($cIdx);
                $escaped = htmlspecialchars((string) $val, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $sheetRowsXml .= "<c r=\"{$colLetter}{$rowNum}\" t=\"inlineStr\"{$styleAttr}><is><t>{$escaped}</t></is></c>";
            }

            $sheetRowsXml .= '</row>';
        }

        $worksheetXml = <<<XML
                <?xml version="1.0" encoding="UTF-8" standalone="yes"?>
                <worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
                    <sheetData>{$sheetRowsXml}</sheetData>
                </worksheet>
            XML;

        $zip->addFromString('xl/worksheets/sheet1.xml', $worksheetXml);
        $zip->close();

        return response()->streamDownload(function () use ($tmpFile) {
            readfile($tmpFile);
            @unlink($tmpFile);
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function streamCsv(array $rows, string $filename): StreamedResponse
    {
        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            foreach ($rows as $row) {
                fputcsv($out, $row, ';');
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function columnLetter(int $index): string
    {
        $letter = '';
        while ($index >= 0) {
            $letter = chr(($index % 26) + 65) . $letter;
            $index = intdiv($index, 26) - 1;
        }
        return $letter;
    }
}
