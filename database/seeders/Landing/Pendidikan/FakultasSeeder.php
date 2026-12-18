<?php

namespace Database\Seeders\Landing\Pendidikan;

use App\Models\Pendidikan\Program\Fakultas;
use App\Services\Landing\Pendidikan\ProgramService;
use App\Services\Media\ImageOptimizer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class FakultasSeeder extends Seeder
{
    public function run(ImageOptimizer $optimizer): void
    {
        $items = [
            [
                'jeneng'            => 'Fakultas Ilmu Kesehatan',
                'kodhe'             => 'FIKES',
                'path_foto'         => 'seed/program/Farmasi.webp',
                'path_bendera'      => 'seed/bendera/fikes.webp',
                'bendera_katrangan' => 'Bendera Fakultas Ilmu Kesehatan berwarna merah dengan lambang Universitas Tiara Bunda.',
                'katrangan'         => 'Fakultas Ilmu Kesehatan Universitas Tiara Bunda merupakan salah satu fakultas yang berkomitmen dalam menyelenggarakan pendidikan tinggi di bidang kesehatan yang berkualitas, profesional, dan berorientasi pada kebutuhan masyarakat. Fakultas Ilmu Kesehatan hadir untuk menghasilkan tenaga kesehatan yang kompeten, berintegritas, beretika, serta mampu memberikan pelayanan kesehatan yang berkualitas sesuai dengan perkembangan ilmu pengetahuan dan teknologi.
Dalam penyelenggaraan pendidikan, Fakultas Ilmu Kesehatan didukung oleh Dosen yang profesional, kurikulum berbasis kompetensi, serta kegiatan pembelajaran yang mengintegrasikan teori, praktik laboratorium, praktik klinik, dan pengabdian kepada masyarakat. Hal ini bertujuan untuk membekali mahasiswa dengan pengetahuan, keterampilan, sikap profesional, serta kemampuan berpikir kritis dan inovatif dalam menghadapi tantangan dunia kesehatan.
Fakultas Ilmu Kesehatan menaungi lima program studi, yaitu:
1. Diploma Tiga Farmasi
2. Diploma Tiga Kebidanan
3. Sarjana Terapan Kebidanan
4. Sarjana Terapan Keperawatan Anestesiologi
5. Pendidikan Profesi Bidan
Melalui kelima program studi tersebut, Fakultas Ilmu Kesehatan berupaya mengembangkan pendidikan kesehatan yang unggul dan adaptif terhadap perkembangan kebutuhan pelayanan kesehatan. Selain menyelenggarakan pendidikan, fakultas juga mengembangkan kegiatan penelitian dan pengabdian kepada masyarakat sebagai bentuk kontribusi nyata dalam meningkatkan derajat kesehatan masyarakat.
Dengan semangat profesionalisme, inovasi, dan pelayanan yang berorientasi pada keselamatan serta kebutuhan pasien, Fakultas Ilmu Kesehatan Universitas Tiara Bunda berkomitmen menjadi institusi pendidikan tinggi yang mampu menghasilkan lulusan berkualitas, kompeten, inovatif, berdaya saing, dan siap berkontribusi dalam pembangunan kesehatan di tingkat nasional maupun global.',
            ],
            [
                'jeneng'            => 'Fakultas Keguruan dan Ilmu Pendidikan',
                'kodhe'             => 'FKIP',
                'path_foto'         => 'seed/program/guru.webp',
                'path_bendera'      => 'seed/bendera/fkip.webp',
                'bendera_katrangan' => 'Bendera Fakultas Keguruan dan Ilmu Pendidikan berwarna ungu dengan lambang Universitas Tiara Bunda.',
                'katrangan'         => 'Merupakan fakultas yang berkomitmen menyelenggarakan pendidikan tinggi berkualitas dalam menghasilkan tenaga pendidik yang profesional, berkarakter kepemimpinan, inovatif, dan berjiwa kewirausahaan. Dengan menaungi Program Studi S1 Pendidikan Guru Sekolah Dasar (PGSD) dan S1 Pendidikan Guru Pendidikan Anak Usia Dini (PGPAUD), FKIP Universitas Tiara Bunda membekali mahasiswa dengan kompetensi pedagogik, profesional, sosial, dan kepribadian melalui pembelajaran yang kreatif, inovatif, adaptif, serta berkelanjutan. FKIP Universitas Tiara Bunda berkomitmen mencetak calon pendidik yang inspiratif, kompeten, dan mampu berkontribusi dalam meningkatkan kualitas pendidikan, baik pada jenjang pendidikan anak usia dini maupun pendidikan sekolah dasar, serta memiliki daya saing dalam menghadapi tantangan pendidikan di era global.',
            ],
            [
                'jeneng'            => 'Fakultas Ilmu Komputer',
                'kodhe'             => 'FIKOM',
                'path_foto'         => 'seed/program/ilai.webp',
                'path_bendera'      => 'seed/bendera/ilkom.webp',
                'bendera_katrangan' => 'Bendera Fakultas Ilmu Komputer berwarna biru tua dengan lambang Universitas Tiara Bunda.',
                'katrangan'         => 'Merupakan fakultas yang berfokus pada pengembangan ilmu pengetahuan, teknologi informasi, dan inovasi digital untuk menjawab tantangan era transformasi digital. Melalui empat program studi, yaitu D4 Teknik Rekayasa Perangkat Lunak, S1 Sistem Informasi, S1 Ilmu Komputer, dan S1 Kecerdasan Buatan, fakultas berkomitmen menyelenggarakan pendidikan yang adaptif, inovatif, dan berorientasi pada kebutuhan industri serta perkembangan teknologi global. Dengan mengintegrasikan kompetensi akademik, keterampilan profesional, penelitian, kepemimpinan, dan kewirausahaan, Fakultas Ilmu Komputer berupaya menghasilkan lulusan yang kompeten, kreatif, berintegritas, dan mampu menciptakan solusi teknologi yang memberikan dampak positif bagi masyarakat serta memiliki daya saing global.',
            ],
            [
                'jeneng'            => 'Fakultas Ekonomi & Bisnis',
                'kodhe'             => 'FEB',
                'path_foto'         => 'seed/program/Ekbis.webp',
                'path_bendera'      => 'seed/bendera/feb.webp',
                'bendera_katrangan' => 'Bendera Fakultas Ekonomi dan Bisnis berwarna kuning dengan lambang Universitas Tiara Bunda.',
                'katrangan'         => 'Fakultas Ekonomi dan Bisnis Universitas Tiara Bunda berkomitmen menyelenggarakan pendidikan tinggi berkualitas di bidang ekonomi dan bisnis melalui pengembangan ilmu pengetahuan, profesionalisme, kepemimpinan, kewirausahaan, dan inovasi. Dengan pendekatan pembelajaran yang inovatif dan berorientasi pada kebutuhan dunia usaha dan industri, Fakultas Ekonomi dan Bisnis Universitas Tiara Bunda membentuk lulusan yang unggul, berintegritas, adaptif terhadap teknologi, serta memiliki kemampuan berpikir kritis, kreatif, dan problem solving untuk menghadapi persaingan global.
Fakultas Ekonomi dan Bisnis Universitas Tiara Bunda memiliki tiga program studi yang dirancang untuk menjawab kebutuhan dunia kerja saat ini. Program Studi D4 Bisnis Digital berfokus pada pengembangan kemampuan bisnis berbasis teknologi digital, digital marketing, analisis bisnis, transformasi digital, dan kewirausahaan digital. Program Studi D4 Logistik Bisnis menyiapkan lulusan yang kompeten dalam manajemen rantai pasok, pergudangan, distribusi, serta optimalisasi dan inovasi sistem logistik bisnis. Program Studi S1 Manajemen berorientasi pada pengembangan kompetensi manajemen organisasi, kepemimpinan, strategi bisnis, sumber daya manusia, dan kewirausahaan. Melalui pelaksanaan Tridharma Perguruan Tinggi dan penguatan kerja sama dengan berbagai mitra, Fakultas Ekonomi dan Bisnis Universitas Tiara Bunda terus menghasilkan lulusan profesional, inovatif, dan berjiwa wirausaha yang siap berkontribusi bagi dunia usaha, industri, serta pengembangan UMKM dan masyarakat.',
            ],
        ];

        foreach ($items as $i => $row) {
            $slug  = Str::slug($row['jeneng']);
            $kodhe = strtolower($row['kodhe']);

            $payload = [
                'tandha'            => $slug,
                'jeneng'            => $row['jeneng'],
                'katrangan'         => $row['katrangan'],
                'bendera_katrangan' => $row['bendera_katrangan'] ?? null,
                'urutan'            => $i + 1,
                'urip'              => true,
            ];

            $storedFoto = $this->optimizeSeedAsset(
                $optimizer,
                $row['path_foto'] ?? null,
                'fakultas',
                $kodhe,
            );
            if ($storedFoto !== null) {
                $payload['path_foto'] = $storedFoto;
            }

            $storedBendera = $this->optimizeSeedAsset(
                $optimizer,
                $row['path_bendera'] ?? null,
                'fakultas/bendera',
                'bendera-' . $kodhe,
            );
            if ($storedBendera !== null) {
                $payload['path_bendera'] = $storedBendera;
            }

            $fakultas = Fakultas::withTrashed()->updateOrCreate(
                ['kodhe' => $row['kodhe']],
                $payload,
            );

            if ($fakultas->trashed()) {
                $fakultas->restore();
            }

            $this->command?->info("✓ {$row['kodhe']} — {$row['jeneng']}" . ($storedBendera ? ' (bendera diproses)' : ''));
        }

        Cache::forget('landing.home.fakultas_prodi');
        app(ProgramService::class)->clearCache();
    }

    private function optimizeSeedAsset(
        ImageOptimizer $optimizer,
        ?string $rawPath,
        string $folder,
        string $fixedName,
    ): ?string {
        $clean = ltrim((string) $rawPath, '/');
        if ($clean === '') {
            return null;
        }

        $sourceFile = is_file(public_path($clean))
            ? public_path($clean)
            : base_path('public/' . $clean);

        if (! is_file($sourceFile)) {
            $this->command?->warn("  ⚠ File seed tidak ditemukan: {$clean}");
            return null;
        }

        $result = $optimizer->storeFromPath(
            sourcePath: $sourceFile,
            folder: $folder,
            fixedName: $fixedName,
            withThumb: false,
        );

        return $result['path'] ?? null;
    }
}
