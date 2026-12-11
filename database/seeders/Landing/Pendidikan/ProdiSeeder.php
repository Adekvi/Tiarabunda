<?php

namespace Database\Seeders\Landing\Pendidikan;

use App\Models\Pendidikan\Akreditasi;
use App\Models\Pendidikan\Program\Fakultas;
use App\Models\Pendidikan\Program\Prodi;
use App\Services\Landing\Pendidikan\ProgramService;
use App\Services\Media\ImageOptimizer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ProdiSeeder extends Seeder
{
    public function run(ImageOptimizer $optimizer): void
    {
        $fakultasCodes = [
            'FIKES',
            'FKIP',
            'FIKOM',
            'FEB',
        ];

        $fakultasMap = [];
        foreach ($fakultasCodes as $i => $kode) {
            $fakultasMap[$i] = Fakultas::query()
                ->where('kodhe', $kode)
                ->firstOrFail();
        }

        $akrFarmasi     = Akreditasi::where('jeneng', 'Sertifikat Akreditasi D3 Farmasi')->value('id');
        $akrKebidananD3 = Akreditasi::where('jeneng', 'Sertifikat Akreditasi D3 Kebidanan')->value('id');
        $akrProfesi     = Akreditasi::where('jeneng', 'Sertifikat Akreditasi Pendidikan Profesi Bidan')->value('id');
        $akrKebidananD4 = Akreditasi::where('jeneng', 'Sertifikat Akreditasi Sarjana Terapan Kebidanan')->value('id');
        $akrAnestesi    = Akreditasi::where('jeneng', 'Sertifikat Akreditasi Sarjana Terapan Keperawatan Anestesiologi')->value('id');

        $prodis = [
            // === Fakultas Ilmu Kesehatan (0) ===
            [
                'jeneng'        => 'Farmasi',
                'undhak'        => 'D3',
                'fakultas'      => 0,
                'akreditasi_id' => $akrFarmasi,
                'katrangan'     => 'Program Studi D-III Farmasi Universitas Tiara Bunda merupakan program pendidikan vokasi kesehatan yang menghasilkan tenaga vokasi farmasi yang kompeten, profesional dan inovatif dengan keunggulan di bidang herbal medik dan pelayanan kefarmasian berbasis praktik serta bukti ilmiah (evidence-based).
                Memiliki visi menghasilkan Ahli Madya Farmasi yang unggul dan inovatif di bidang herbal medik serta pelayanan kefarmasian di Jawa Barat Tahun 2029. Visi tersebut diwujudkan melalui pelaksanaan Tridharma Perguruan Tinggi dan penguatan kerja sama dengan berbagai instansi, fasilitas pelayanan kesehatan, serta industri farmasi.
                Lulusan bergelar Ahli Madya Farmasi (A.Md.Farm) dibekali kompetensi dalam pelayanan kefarmasian, pengelolaan sediaan farmasi, produksi, pengawasan mutu, penelitian terapan, dan kewirausahaan herbal medik, sehingga siap berkarier di fasilitas pelayanan kesehatan, industri farmasi, laboratorium, maupun bidang usaha kefarmasi.',
                'path_foto'     => '/seed/program/far.webp',
            ],
            [
                'jeneng'        => 'Kebidanan',
                'undhak'        => 'D3',
                'fakultas'      => 0,
                'akreditasi_id' => $akrKebidananD3,
                'katrangan'     => 'Program Studi D-III Kebidanan berkomitmen menghasilkan lulusan bidan yang profesional, kompeten, inovatif, dan berdaya saing dalam memberikan pelayanan kesehatan ibu dan anak, khususnya melalui pengembangan pelayanan kebidanan komplementer. Didukung oleh penyelenggaraan pendidikan berkualitas, penguatan penelitian, pengembangan ilmu pengetahuan dan teknologi, serta pengabdian kepada masyarakat, program studi berupaya mencetak tenaga bidan yang terampil, mandiri, dan berintegritas. Melalui penguatan kompetensi, inovasi pelayanan, dan kemitraan lintas profesi, Program Studi D-III Kebidanan terus berupaya meningkatkan mutu pendidikan dan pelayanan kebidanan yang berorientasi pada kebutuhan masyarakat.',
                'path_foto'     => '/seed/program/Kebidanan.webp',
            ],
            [
                'jeneng'        => 'Keperawatan Anestesiologi',
                'undhak'        => 'D4',
                'fakultas'      => 0,
                'akreditasi_id' => $akrAnestesi,
                'katrangan'     => 'Program Studi Sarjana Terapan Keperawatan Anestesiologi Universitas Tiara Bunda merupakan program pendidikan tinggi vokasi yang berfokus pada pengembangan ilmu pengetahuan, keterampilan, dan kompetensi profesional di bidang Keperawatan Anestesiologi. Program studi ini berkomitmen menghasilkan lulusan Penata Anestesi yang kompeten, mandiri, dan profesional, khususnya dalam bidang kegawatdaruratan respirasi. Sejalan dengan visi: “Menghasilkan Lulusan Penata Anestesi yang Kompeten, Mandiri, dan Profesional pada Bidang Kegawatdaruratan Respirasi di Jawa Barat Tahun 2032.
                Untuk mewujudkan visi tersebut, Program Studi Sarjana Terapan Keperawatan Anestesiologi Universitas Tiara Bunda melaksanakan misi melalui penyelenggaraan pendidikan yang berkualitas untuk menghasilkan Penata Anestesi yang kompeten, mandiri, dan profesional; melaksanakan penelitian di bidang Keperawatan Anestesiologi, khususnya sistem respirasi, berdasarkan bukti ilmiah (evidence-based practice); melaksanakan pengabdian kepada masyarakat sebagai bentuk kontribusi dalam meningkatkan derajat kesehatan; serta mengimplementasikan dan mengembangkan keilmuan Keperawatan Anestesiologi berbasis ilmu pengetahuan dan teknologi (IPTEK) yang adaptif terhadap perkembangan zaman dan tantangan globalisasi.',
                'path_foto'     => '/seed/program/Keperawatan.webp',
            ],
            [
                'jeneng'        => 'Kebidanan',
                'undhak'        => 'D4',
                'fakultas'      => 0,
                'akreditasi_id' => $akrKebidananD4,
                'katrangan'     => 'Program Studi Sarjana Terapan Kebidanan dan Pendidikan Profesi Bidan merupakan program pendidikan tinggi yang telah memperoleh Akreditasi Baik Sekali dan berkomitmen menghasilkan bidan profesional yang unggul, inovatif dalam pemecahan masalah asuhan kebidanan melalui terapi komplementer, serta memiliki jiwa kewirausahaan dalam pengembangan pelayanan kebidanan.
                Dengan masa pendidikan selama 5 tahun, terdiri dari 4 tahun Sarjana Terapan Kebidanan dan 1 tahun Pendidikan Profesi Bidan, mahasiswa dibekali pengetahuan, keterampilan klinis, kemampuan berpikir kritis, serta inovasi dalam memberikan asuhan kebidanan secara komprehensif dan profesional.
                Keunggulan program studi terletak pada pengembangan kompetensi terapi komplementer sebagai pendekatan inovatif dalam pemecahan masalah asuhan kebidanan. Selain itu, mahasiswa juga dibekali kemampuan kewirausahaan agar mampu menciptakan peluang usaha dan mengembangkan inovasi dalam pelayanan kebidanan.
                Lulusan akan memperoleh gelar, yaitu Sarjana Terapan Kebidanan (S.Tr.Keb.) dan Bidan (Bdn.). Lulusan dipersiapkan menjadi bidan profesional yang unggul, inovatif, kompeten dalam penerapan terapi komplementer, serta berjiwa kewirausahaan untuk berkontribusi dalam pengembangan pelayanan kebidanan, khususnya di Jawa Barat.',
                'path_foto'     => '/seed/program/stka.webp',
            ],
            [
                'jeneng'        => 'Pendidikan Profesi Bidan',
                'undhak'        => 'Bdn',
                'fakultas'      => 0,
                'akreditasi_id' => $akrProfesi,
                'katrangan'     => 'Program Studi Sarjana Terapan Kebidanan dan Pendidikan Profesi Bidan merupakan program pendidikan tinggi yang telah memperoleh Akreditasi Baik Sekali dan berkomitmen menghasilkan bidan profesional yang unggul, inovatif dalam pemecahan masalah asuhan kebidanan melalui terapi komplementer, serta memiliki jiwa kewirausahaan dalam pengembangan pelayanan kebidanan.
                Dengan masa pendidikan selama 5 tahun, terdiri dari 4 tahun Sarjana Terapan Kebidanan dan 1 tahun Pendidikan Profesi Bidan, mahasiswa dibekali pengetahuan, keterampilan klinis, kemampuan berpikir kritis, serta inovasi dalam memberikan asuhan kebidanan secara komprehensif dan profesional.
                Keunggulan program studi terletak pada pengembangan kompetensi terapi komplementer sebagai pendekatan inovatif dalam pemecahan masalah asuhan kebidanan. Selain itu, mahasiswa juga dibekali kemampuan kewirausahaan agar mampu menciptakan peluang usaha dan mengembangkan inovasi dalam pelayanan kebidanan.
                Lulusan akan memperoleh gelar, yaitu Sarjana Terapan Kebidanan (S.Tr.Keb.) dan Bidan (Bdn.). Lulusan dipersiapkan menjadi bidan profesional yang unggul, inovatif, kompeten dalam penerapan terapi komplementer, serta berjiwa kewirausahaan untuk berkontribusi dalam pengembangan pelayanan kebidanan, khususnya di Jawa Barat.',
                'path_foto'     => '/seed/program/pbidan.webp',
            ],

            // === Fakultas Keguruan dan Ilmu Pendidikan (1) ===
            [
                'jeneng'        => 'Pendidikan Guru PAUD',
                'undhak'        => 'S1',
                'fakultas'      => 1,
                'akreditasi_id' => null,
                'katrangan'     => 'Program Studi S1 Pendidikan Guru Pendidikan Anak Usia Dini (PGPAUD) Universitas Tiara Bunda merupakan program studi yang berkomitmen menghasilkan pendidik anak usia dini yang profesional, berkarakter kepemimpinan, inovatif, humanis, dan berjiwa edupreneurship. Melalui proses pembelajaran yang berkualitas, kreatif, dan berbasis perkembangan anak, mahasiswa dibekali kompetensi dalam merancang, melaksanakan, dan mengevaluasi pembelajaran PAUD, mengembangkan media dan inovasi pembelajaran, serta mengelola satuan pendidikan anak usia dini. Prodi S1 PGPAUD Universitas Tiara Bunda mempersiapkan lulusan yang mampu menjadi guru PAUD profesional, pengelola lembaga PAUD, konsultan dan narasumber pendidikan anak, serta wirausahawan di bidang pendidikan anak usia dini yang berkontribusi dalam mewujudkan pendidikan anak usia dini yang berkualitas dan berkelanjutan.',
                'path_foto'     => '/seed/program/pgpaud.webp',
            ],
            [
                'jeneng'        => 'Pendidikan Guru Sekolah Dasar (PGSD)',
                'undhak'        => 'S1',
                'fakultas'      => 1,
                'akreditasi_id' => null,
                'katrangan'     => 'Program Studi S1 Pendidikan Guru Sekolah Dasar (PGSD) Universitas Tiara Bunda memiliki keunggulan dalam mengintegrasikan kurikulum berbasis STEAM, teknologi pembelajaran, dan riset pendidikan untuk menghasilkan lulusan yang kreatif serta siap menghadapi tantangan era digital. Mahasiswa dibekali kompetensi dalam Pembelajaran Berbasis STEAM di SD, Teknologi dan Inovasi Pembelajaran, Pengembangan Media Pembelajaran, serta keterampilan merancang dan memproduksi Alat Peraga Edukatif (APE) fisik maupun digital sejak masa kuliah. Dengan pendekatan pembelajaran yang praktis, berbasis riset, dan berfokus pada pembentukan karakter pemimpin, program studi ini mempersiapkan mahasiswa tidak hanya sebagai pendidik sekolah dasar yang inovatif, tetapi juga sebagai edupreneur, pengembang alat peraga edukatif, dan peneliti junior. Lulusan diharapkan mampu menghadirkan solusi pendidikan berbasis data, memiliki kemampuan kolaborasi dan komunikasi yang unggul, serta berdaya saing di dunia pendidikan modern.',
                'path_foto'     => '/seed/program/pgsd.webp',
            ],

            // === Fakultas Ilmu Komputer (2) ===
            [
                'jeneng'        => 'Teknologi Perangkat Lunak',
                'undhak'        => 'D4',
                'fakultas'      => 2,
                'akreditasi_id' => null,
                'katrangan'     => 'Program Studi D4 Teknologi Rekayasa Perangkat Lunak (TRPL) berfokus pada pendidikan vokasi di bidang pengembangan perangkat lunak dan teknologi digital untuk menghasilkan lulusan yang kompeten, inovatif, profesional, serta mampu bersaing di dunia industri melalui penguasaan teknologi dan pengembangan software siap industri.',
                'path_foto'     => '/seed/program/ilai.webp',
            ],
            [
                'jeneng'        => 'Sistem Informasi',
                'undhak'        => 'S1',
                'fakultas'      => 2,
                'akreditasi_id' => null,
                'katrangan'     => 'Program Studi S1 Sistem Informasi memiliki keunggulan dalam mengintegrasikan teknologi informasi, bisnis, dan manajemen untuk menghasilkan lulusan yang mampu menjawab kebutuhan transformasi digital di berbagai sektor industri. Mahasiswa dibekali kompetensi dalam analisis dan Perancangan Sistem, Data Analytics, Enterprise Architecture, Tata Kelola Teknologi Informasi, serta Manajemen Proyek TI. Dengan kurikulum yang disesuaikan terhadap perkembangan teknologi dan kebutuhan industri, program studi ini mempersiapkan mahasiswa tidak hanya sebagai tenaga profesional di bidang teknologi, tetapi juga sebagai analis, konsultan, pemimpin proyek, dan technopreneur yang inovatif. Lulusan diharapkan mampu menjadi penghubung strategis antara kebutuhan bisnis dan solusi teknologi, serta memiliki daya saing di tingkat nasional maupun global.',
                'path_foto'     => '/seed/program/si.webp',
            ],
            [
                'jeneng'        => 'Kecerdasan Buatan',
                'undhak'        => 'S1',
                'fakultas'      => 2,
                'akreditasi_id' => null,
                'katrangan'     => 'Program Studi S1 Kecerdasan Buatan Universitas Tiara Bunda merupakan program pendidikan tinggi yang berfokus pada pengembangan ilmu pengetahuan dan teknologi kecerdasan buatan (Artificial Intelligence) untuk menghasilkan solusi inovatif dalam menghadapi tantangan era digital. Program studi ini membekali mahasiswa dengan kompetensi di bidang machine learning, deep learning, data science, computer vision, natural language processing, dan intelligent systems melalui pembelajaran berbasis proyek, penelitian, serta penerapan teknologi pada berbagai sektor industri dan masyarakat. Dengan mengintegrasikan kemampuan teknis, pemikiran kritis, etika teknologi, kepemimpinan, dan kewirausahaan, Program Studi Kecerdasan Buatan berkomitmen menghasilkan lulusan yang kompeten sebagai AI Engineer, Data Scientist, maupun AI Entrepreneur, serta mampu menciptakan inovasi teknologi yang adaptif, bertanggung jawab, dan berdaya saing global.',
                'path_foto'     => '/seed/program/ai.webp',
            ],
            [
                'jeneng'        => 'Ilmu Komputer',
                'undhak'        => 'S1',
                'fakultas'      => 2,
                'akreditasi_id' => null,
                'katrangan'     => 'Program Studi S1 Ilmu Komputer Universitas Tiara Bunda (UTB) menghasilkan lulusan Sarjana Komputer (S.Kom.) yang menguasai prinsip komputasi, kecerdasan buatan (AI), cloud computing, Internet of Things (IoT), dan keamanan siber.
                Dengan kurikulum Outcome-Based Education (OBE) sebanyak 144 SKS dalam 8 semester berorientasi Computational Intelligence and Systems Engineering, mahasiswa mendapat praktik intensif melalui Capstone Project dan magang industri. Lulusan siap berkarier sebagai Software Engineer, Cloud Infrastructure Engineer, Data/AI Engineer, Secure Computing Engineer, atau Computing Scientist.',
                'path_foto'     => '/seed/program/ilkom.webp',
            ],

            // === Fakultas Ekonomi Bisnis (3) ===
            [
                'jeneng'        => 'Logistik Bisnis',
                'undhak'        => 'D4',
                'fakultas'      => 3,
                'akreditasi_id' => null,
                'katrangan'     => 'Program Studi Sarjana Terapan (D4) Universitas Tiara Bunda (Akreditasi Baik) mencetak tenaga profesional, manajer lapangan, dan technopreneur siap kerja di era Industri 4.0 dan Society 5.0. Dengan kurikulum dominan praktik (59% praktik, 41% teori), mahasiswa dibekali simulasi langsung Export-Import, Kepabeanan, Sistem Logistik, dan E-Logistik melalui pembelajaran blended learning. Melalui program Kampus Berdampak, mahasiswa memperoleh kesempatan magang industri penuh. Lulusan bergelar Sarjana Terapan (S.Tr) siap berkarier sebagai Supply Chain Manager, Export-Import Supervisor, Warehousing Supervisor, Admin Logistik, hingga Entrepreneur.',
                'path_foto'     => '/seed/program/logbis.webp',
            ],
            [
                'jeneng'        => 'Bisnis Digital',
                'undhak'        => 'D4',
                'fakultas'      => 3,
                'akreditasi_id' => null,
                'katrangan'     => 'Program Studi Sarjana Terapan (D4) Universitas Tiara Bunda (Akreditasi Baik) mencetak tenaga profesional, manajer lapangan, dan technopreneur siap kerja di era Industri 4.0 dan Society 5.0. Dengan kurikulum dominan praktik (59% praktik, 41% teori), mahasiswa dibekali simulasi langsung Export-Import, Kepabeanan, Sistem Logistik, dan E-Logistik melalui pembelajaran blended learning. Melalui program Kampus Berdampak, mahasiswa memperoleh kesempatan magang industri penuh. Lulusan bergelar Sarjana Terapan (S.Tr) siap berkarier sebagai Supply Chain Manager, Export-Import Supervisor, Warehousing Supervisor, Admin Logistik, hingga Entrepreneur.
                Program Studi D4 Bisnis Digital Universitas Tiara Bunda membekali mahasiswa dengan kompetensi bisnis, manajemen, dan teknologi digital melalui kurikulum yang selaras dengan kebutuhan industri. Dengan pembelajaran 60% praktik dan 40% teori, mahasiswa dipersiapkan menjadi Digital Marketer, Digital Business Analyst, Business Consultant, dan Entrepreneur yang siap menghadapi era transformasi digital. Melalui pembelajaran berbasis proyek, magang, proyek industri, dan kolaborasi dengan Dunia Usaha dan Dunia Industri (DUDI) serta dosen praktisi, mahasiswa memperoleh pengalaman nyata untuk mengembangkan solusi bisnis berbasis teknologi. Lulusan diharapkan menjadi tenaga profesional yang siap kerja, inovatif, adaptif, dan mampu bersaing di era ekonomi digital.',
                'path_foto'     => '/seed/program/bisdig.webp',
            ],
            [
                'jeneng'        => 'Manajemen',
                'undhak'        => 'S1',
                'fakultas'      => 3,
                'akreditasi_id' => null,
                'katrangan'     => 'Program Studi S1 Manajemen Universitas Tiara Bunda (UTB) merupakan program pendidikan tinggi yang berkomitmen menghasilkan lulusan unggul, inovatif, dan berdaya saing global melalui pengembangan kompetensi manajerial, kepemimpinan, dan kewirausahaan dengan pendekatan interdisipliner. Program studi ini mengintegrasikan penguasaan ilmu manajemen dengan pembentukan karakter, integritas, etika profesional, serta kemampuan beradaptasi terhadap dinamika dunia bisnis dan industri. Melalui proses pembelajaran yang inovatif, penelitian, pengabdian kepada masyarakat, serta kerja sama strategis dengan berbagai pihak, Program Studi S1 Manajemen UTB mempersiapkan lulusan yang mampu menjadi pemimpin bisnis, profesional, dan wirausahawan yang kreatif, bertanggung jawab, serta mampu menciptakan nilai dan memberikan kontribusi nyata bagi masyarakat dan pembangunan ekonomi.',
                'path_foto'     => '/seed/program/manajemen.webp',
            ],
        ];

        foreach ($prodis as $i => $p) {
            $fakultas = $fakultasMap[$p['fakultas']];

            $tandha = Str::slug(
                ($p['undhak'] ? $p['undhak'] . '-' : '') . $p['jeneng']
            );

            $storedPath = null;
            $rawFoto = ltrim((string) ($p['path_foto'] ?? ''), '/');

            if ($rawFoto !== '' && is_file(public_path($rawFoto))) {
                $res = $optimizer->storeFromPath(
                    sourcePath: public_path($rawFoto),
                    folder: 'prodi',
                    fixedName: $tandha,
                    withThumb: false
                );
                $storedPath = $res['path'];
            }

            $prodi = Prodi::withTrashed()->updateOrCreate(
                ['tandha' => $tandha],
                [
                    'fakultas_id'   => $fakultas->id,
                    'jeneng'        => $p['jeneng'],
                    'undhak'        => $p['undhak'],
                    'akreditasi_id' => $p['akreditasi_id'],
                    'katrangan'     => $p['katrangan'],
                    'path_foto'     => $storedPath,
                    'urutan'        => $i + 1,
                    'urip'          => true,
                ]
            );

            if ($prodi->trashed()) {
                $prodi->restore();
            }
        }

        Cache::forget('landing.home.fakultas_prodi');
        app(ProgramService::class)->clearCache();
    }
}
