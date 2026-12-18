<?php

namespace Database\Seeders\Landing\Layanan;

use App\Models\Layanan\Fasilitas;
use App\Models\Pendidikan\Program\Prodi;
use App\Services\Landing\LandingHomeService;
use App\Services\Landing\Layanan\FasilitasService;
use App\Services\Media\ImageOptimizer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class FasilitasSeeder extends Seeder
{
    public function run(): void
    {
        $items     = $this->data();
        $disk      = Storage::disk('public');
        $optimizer = app(ImageOptimizer::class);
        $prodiMap  = Prodi::query()->pluck('id', 'tandha')->all();

        $disk->makeDirectory('fasilitas');

        foreach ($items as $i => $row) {
            $kategori  = $row['kategori'] ?? Fasilitas::KATEGORI_KAMPUS;
            $prodiSlug = $row['prodi_tandha'] ?? null;
            $prodiId   = null;

            if ($kategori === Fasilitas::KATEGORI_PRODI && filled($prodiSlug)) {
                $prodiId = $prodiMap[$prodiSlug] ?? null;

                if (! $prodiId) {
                    $this->command->warn("  ⚠ Prodi '{$prodiSlug}' belum ada di DB untuk: {$row['jeneng']}");
                }
            }

            $fasilitas = Fasilitas::withTrashed()
                ->where('jeneng', $row['jeneng'])
                ->first();

            $data = [
                'jeneng'    => $row['jeneng'],
                'kategori'  => $kategori,
                'prodi_id'  => $prodiId,
                'katrangan' => $row['katrangan'] ?? null,
                'urutan'    => $row['urutan'] ?? $i + 1,
                'urip'      => $row['urip'] ?? true,
            ];

            $hasPhysicalFile = $fasilitas
                && filled($fasilitas->path_gambar)
                && $disk->exists($fasilitas->path_gambar);

            if (! $hasPhysicalFile && filled($row['gambar'] ?? null)) {
                $imagePath = $this->resolveSeedImage($row['gambar']);

                if ($imagePath) {
                    try {
                        $fixedName = 'seed-' . pathinfo($imagePath, PATHINFO_FILENAME);

                        $stored = $optimizer->storeFromPath(
                            sourcePath: $imagePath,
                            folder: 'fasilitas',
                            fixedName: $fixedName,
                            withThumb: false,
                        );

                        $data['path_gambar'] = $stored['path'];
                        $data['path_thumb']  = $stored['thumb'];
                    } catch (\Throwable $e) {
                        $this->command->error("✗ Gagal proses gambar {$row['jeneng']}: {$e->getMessage()}");
                    }
                }
            }

            if ($fasilitas) {
                $fasilitas->update($data);
                $this->command->info("↻ Update: {$row['jeneng']}" . (isset($data['path_gambar']) ? ' (gambar diproses)' : ''));
            } else {
                Fasilitas::create($data);
                $this->command->info("✓ Create: {$row['jeneng']}");
            }
        }

        $this->cleanupOrphanFiles();

        app(FasilitasService::class)->clearCache();
        app(LandingHomeService::class)->forgetFasilitas();

        $this->command->newLine();
        $this->command->info('Selesai. Total fasilitas: ' . Fasilitas::withTrashed()->count());
    }

    private function cleanupOrphanFiles(): void
    {
        $disk = Storage::disk('public');

        $usedPaths = Fasilitas::withTrashed()
            ->get(['path_gambar', 'path_thumb'])
            ->toBase()
            ->flatMap(fn(Fasilitas $item): array => [$item->path_gambar, $item->path_thumb])
            ->filter()
            ->values()
            ->all();

        $orphans = array_values(array_diff($disk->files('fasilitas'), $usedPaths));

        if ($orphans !== []) {
            $disk->delete($orphans);
            $this->command->warn('🧹 Membersihkan ' . count($orphans) . ' file gambar yatim di storage.');
        }
    }

    private function resolveSeedImage(?string $filename): ?string
    {
        if (blank($filename)) {
            return null;
        }

        $candidates = [
            public_path('seed/fasilitas/' . $filename),
            public_path('seed/' . $filename),
        ];

        foreach ($candidates as $path) {
            if (File::isFile($path)) {
                return $path;
            }
        }

        $this->command->warn("  ⚠ File gambar tidak ditemukan: {$filename}");

        return null;
    }

    private function data(): array
    {
        return [
            /* =========================================================
               1. FASILITAS KAMPUS — BERFOTO (6 item)
               Urutan awal agar preview beranda (limit 8) selalu berfoto.
               ========================================================= */
            [
                'jeneng'       => 'Gedung Kampus A',
                'kategori'     => Fasilitas::KATEGORI_KAMPUS,
                'prodi_tandha' => null,
                'katrangan'    => '<p>Gedung utama perkuliahan Universitas Tiara Bunda yang dirancang untuk menunjang aktivitas akademik dan administrasi kampus, dilengkapi halaman ber-paving luas serta akses pintu masuk utama yang tertata rapi.</p>',
                'gambar'       => 'gedungA.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Gedung Kampus B',
                'kategori'     => Fasilitas::KATEGORI_KAMPUS,
                'prodi_tandha' => null,
                'katrangan'    => '<p>Gedung Kampus B (Kampus Jingga) yang melengkapi sarana perkuliahan, ruang praktik, dan kegiatan sivitas akademika dengan area halaman depan serta lingkungan yang tertata.</p>',
                'gambar'       => 'gedungB.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Ruang Kelas',
                'kategori'     => Fasilitas::KATEGORI_KAMPUS,
                'prodi_tandha' => null,
                'katrangan'    => '<p>Ruang perkuliahan terang dan nyaman dengan pencahayaan alami, kursi belajar lipat bermuatan meja tulis, papan tulis, partisi kaca, serta layar digital untuk mendukung pembelajaran interaktif dan presentasi materi.</p>',
                'gambar'       => 'kam_kelas.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Perpustakaan',
                'kategori'     => Fasilitas::KATEGORI_KAMPUS,
                'prodi_tandha' => null,
                'katrangan'    => '<p>Ruang perpustakaan ber-AC yang menyediakan koleksi buku ajar, literatur dasar sains, dan referensi bidang kesehatan serta kefarmasian untuk mendukung kebutuhan belajar, tugas, dan penelitian mahasiswa.</p>',
                'gambar'       => 'perpus.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Ruang Belajar Perpustakaan',
                'kategori'     => Fasilitas::KATEGORI_KAMPUS,
                'prodi_tandha' => null,
                'katrangan'    => '<p>Area bilik belajar mandiri di lingkungan perpustakaan yang tenang dan ber-AC, dirancang dengan sekat meja individu agar mahasiswa dapat membaca referensi dan mengerjakan tugas dengan fokus.</p>',
                'gambar'       => 'perpus_belajar.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Lahan Praktik Rumah Sakit dan Puskesmas Mitra',
                'kategori'     => Fasilitas::KATEGORI_KAMPUS,
                'prodi_tandha' => null,
                'katrangan'    => '<p>Universitas Tiara Bunda bekerja sama dengan rumah sakit, puskesmas, dan praktik mandiri bidan sebagai tempat praktik mahasiswa. Fasilitas ini memberikan pengalaman langsung dalam menangani kasus kesehatan nyata.</p>',
                'gambar'       => 'fas17.webp',
                'urip'         => true,
            ],

            /* =========================================================
               2. LABORATORIUM — BERFOTO (1 item)
               Diletakkan di sini agar preview beranda mencakup Lab.
               ========================================================= */
            [
                'jeneng'       => 'Laboratorium Terpadu',
                'kategori'     => Fasilitas::KATEGORI_LABORATORIUM,
                'prodi_tandha' => null,
                'katrangan'    => '<p>Ruang pembelajaran dan praktikum terpadu ber-AC yang dilengkapi layar digital untuk tayangan visual materi kesehatan maupun anatomi, papan tulis, lemari penyimpanan, serta perlengkapan pendukung diskusi lintas program studi.</p>',
                'gambar'       => 'kam_terpadu.webp',
                'urip'         => true,
            ],

            /* =========================================================
               3. FASILITAS PUBLIK (3 item)
               ========================================================= */
            [
                'jeneng'       => 'Lobi Utama',
                'kategori'     => Fasilitas::KATEGORI_PUBLIK,
                'prodi_tandha' => null,
                'katrangan'    => '<p>Area penerimaan tamu, pengunjung, dan sivitas akademika Universitas Tiara Bunda yang terang dan representatif, terhubung langsung dengan akses tangga serta lift menuju lantai perkuliahan dan layanan.</p>',
                'gambar'       => 'pub_lobi.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Kafetaria & Coffee Bar',
                'kategori'     => Fasilitas::KATEGORI_PUBLIK,
                'prodi_tandha' => null,
                'katrangan'    => '<p>Area kafetaria dan <em>coffee bar</em> di dalam gedung kampus yang menyediakan beragam minuman dan makanan ringan dengan tempat duduk bar serta kemudahan transaksi nontunai melalui QR.</p>',
                'gambar'       => 'pub_cafetaria.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Ruang Tunggu & Area Santai',
                'kategori'     => Fasilitas::KATEGORI_PUBLIK,
                'prodi_tandha' => null,
                'katrangan'    => '<p>Ruang komunal ber-AC yang luas dan nyaman dengan deretan meja bundar serta kursi untuk menunggu jadwal kuliah, berdiskusi kelompok, atau bersantai. Area ini terhubung langsung dengan <em>coffee bar</em> dan ruang perpustakaan.</p>',
                'gambar'       => 'pub_tunggu.webp',
                'urip'         => true,
            ],

            /* =========================================================
               4. LABORATORIUM — LINTAS PRODI / TANPA FOTO (2 item)
               ========================================================= */
            [
                'jeneng'       => 'Laboratorium Anatomi Fisiologi',
                'kategori'     => Fasilitas::KATEGORI_LABORATORIUM,
                'prodi_tandha' => null,
                'katrangan'    => '<p>Fasilitas praktikum bersama yang digunakan oleh seluruh program studi (Kebidanan, Keperawatan Anestesiologi, dan Farmasi) untuk mempelajari struktur serta fungsi organ dan sistem tubuh manusia sebagai dasar pemahaman ilmu kesehatan.</p>',
                'gambar'       => null,
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Laboratorium Farmakologi (Farmasi & Kebidanan)',
                'kategori'     => Fasilitas::KATEGORI_LABORATORIUM,
                'prodi_tandha' => null,
                'katrangan'    => '<p>Laboratorium terpadu yang digunakan bersama oleh Program Studi D3 Farmasi dan D3 Kebidanan untuk praktikum farmakologi, meliputi pemahaman mekanisme kerja obat, indikasi, dosis, efek samping, serta prinsip keamanan penggunaan obat.</p>',
                'gambar'       => null,
                'urip'         => true,
            ],

            /* =========================================================
               5. FASILITAS PRODI — D3 KEBIDANAN (10 item)
               ========================================================= */
            [
                'jeneng'       => 'Laboratorium Kebidanan',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd3-kebidanan',
                'katrangan'    => '<p>Laboratorium kebidanan dilengkapi dengan berbagai alat praktik seperti phantom, alat pemeriksaan kehamilan (ANC), delivery bed, inkubator, dan peralatan klinik lainnya. Fasilitas ini digunakan untuk melatih keterampilan mahasiswa sebelum terjun ke lapangan praktik.</p>',
                'gambar'       => 'fas18.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Laboratorium ANC Kebidanan',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd3-kebidanan',
                'katrangan'    => '<p>Di Laboratorium ANC (Antenatal Care) Kebidanan, mahasiswa belajar berbagai keterampilan penting dalam memberikan asuhan kepada ibu hamil, mulai dari anamnesis, pemeriksaan tanda-tanda vital, pemeriksaan fisik, pengukuran tinggi fundus uteri, hingga pemantauan kondisi ibu dan janin.</p>',
                'gambar'       => 'fas13.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Laboratorium INC Kebidanan',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd3-kebidanan',
                'katrangan'    => '<p>Di Laboratorium INC (Intranatal Care) &amp; GADAR (Gawat Darurat) Kebidanan, mahasiswa belajar dan berlatih memberikan asuhan pada proses persalinan secara terampil dan profesional—mulai dari persiapan persalinan, pemantauan kondisi ibu dan janin, praktik pertolongan persalinan, hingga penanganan awal kegawatdaruratan kebidanan melalui simulasi.</p>',
                'gambar'       => 'fas12.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Laboratorium PNC Kebidanan',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd3-kebidanan',
                'katrangan'    => '<p>Di Laboratorium PNC (Postnatal Care) &amp; KB (Keluarga Berencana) Kebidanan, mahasiswa berlatih memberikan asuhan masa nifas, memantau kondisi ibu dan bayi, memberikan edukasi terkait menyusui dan perawatan bayi, serta mempraktikkan layanan konseling dan asuhan keluarga berencana.</p>',
                'gambar'       => 'fas9.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Laboratorium Bayi Balita Prasekolah (Kebidanan)',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd3-kebidanan',
                'katrangan'    => '<p>Di Laboratorium Bayi, Balita &amp; Anak Prasekolah, mahasiswa Kebidanan mendapatkan kesempatan untuk belajar dan berlatih memberikan asuhan pada anak secara menyeluruh. Mulai dari pemantauan pertumbuhan, perkembangan, kebutuhan dasar anak, hingga edukasi kesehatan bagi orang tua. Melalui praktik dan simulasi di laboratorium, mahasiswa dilatih lebih teliti, komunikatif, terampil, dan percaya diri dalam memberikan pelayanan.</p>',
                'gambar'       => 'fas8.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Laboratorium Komplementer Kebidanan',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd3-kebidanan',
                'katrangan'    => '<p>Di Laboratorium Komplementer Kebidanan, mahasiswa belajar mengembangkan keterampilan untuk memberikan asuhan kebidanan yang holistik dan berpusat pada kebutuhan ibu dan anak. Mahasiswa berlatih berbagai keterampilan terapi komplementer sekaligus mengasah ketelitian, komunikasi, kreativitas, dan kepercayaan diri dalam memberikan pelayanan.</p>',
                'gambar'       => 'fas10.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Laboratorium Konseling Kebidanan',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd3-kebidanan',
                'katrangan'    => '<p>Di Laboratorium Konseling Kebidanan, mahasiswa berlatih membangun komunikasi yang efektif melalui simulasi konseling, mulai dari menggali kebutuhan pasien, memberikan informasi, memberikan edukasi, hingga membantu pasien dalam mengambil keputusan yang tepat.</p>',
                'gambar'       => 'fas6.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Laboratorium OSCE Kebidanan',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd3-kebidanan',
                'katrangan'    => '<p>Di Laboratorium OSCE Kebidanan, mahasiswa berlatih menghadapi berbagai station/kasus dengan mengutamakan ketepatan prosedur, komunikasi, keselamatan pasien, dan profesionalisme. Fasilitas ini juga digunakan bersama sebagai Laboratorium OSCE untuk Program Studi D3 Farmasi.</p>',
                'gambar'       => 'fas11.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Tempat Bank Alat Kebidanan',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd3-kebidanan',
                'katrangan'    => '<p>Bank Alat Bidan merupakan ruang penyimpanan sekaligus pengelolaan berbagai alat praktik kebidanan yang digunakan mahasiswa untuk menunjang kegiatan pembelajaran dan praktikum. Dengan fasilitas ini, mahasiswa lebih mudah mengenal alat, memahami fungsi, dan mempersiapkan kebutuhan praktik sebelum pembelajaran di laboratorium maupun lahan praktik.</p>',
                'gambar'       => 'fas7.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Laboratorium KDPK (Kebutuhan Dasar Praktik Kebidanan)',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd3-kebidanan',
                'katrangan'    => '<p>Laboratorium KDPK menjadi tempat mahasiswa Kebidanan berlatih keterampilan dasar praktik klinis sebelum memasuki asuhan lanjutan, meliputi pemenuhan kebutuhan dasar pasien, pencegahan infeksi, serta penerapan prosedur pelayanan yang aman dan sesuai standar.</p>',
                'gambar'       => null,
                'urip'         => true,
            ],

            /* =========================================================
               6. FASILITAS PRODI — D4 KEPERAWATAN ANESTESIOLOGI (9 item)
               ========================================================= */
            [
                'jeneng'       => 'Laboratorium Keperawatan Anestesiologi',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd4-keperawatan-anestesiologi',
                'katrangan'    => '<p>Fasilitas ini digunakan oleh mahasiswa Program Sarjana Terapan Keperawatan Anestesiologi untuk mempelajari prosedur anestesi, simulasi tindakan medis, dan keterampilan keperawatan khusus secara praktis.</p>',
                'gambar'       => 'fas15.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Ruang Simulasi Uji Kompetensi (OSCE) D4 Keperawatan Anestesiologi',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd4-keperawatan-anestesiologi',
                'katrangan'    => '<p>OSCE Center Keperawatan Anestesiologi menyediakan fasilitas simulasi untuk persiapan Uji Kompetensi (UKOM) dan evaluasi keterampilan klinis OSCE melalui skenario yang menyerupai kondisi pelayanan kesehatan sebenarnya.</p>',
                'gambar'       => 'fas14.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Laboratorium IGD (Instalasi Gawat Darurat)',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd4-keperawatan-anestesiologi',
                'katrangan'    => '<p>Ruang simulasi penanganan kegawatdaruratan bagi mahasiswa Keperawatan Anestesiologi untuk berlatih triase, stabilisasi awal, serta kerja sama tim klinis pada skenario kasus darurat secara cepat dan tepat.</p>',
                'gambar'       => null,
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Laboratorium KDM (Kebutuhan Dasar Manusia)',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd4-keperawatan-anestesiologi',
                'katrangan'    => '<p>Fasilitas praktikum dasar untuk melatih keterampilan pemenuhan kebutuhan dasar pasien secara menyeluruh, termasuk pemeriksaan tanda-tanda vital, perawatan dasar, kenyamanan pasien, dan standar keselamatan kerja.</p>',
                'gambar'       => null,
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Laboratorium Pra Anestesi',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd4-keperawatan-anestesiologi',
                'katrangan'    => '<p>Ruang simulasi tahapan sebelum tindakan anestesi, tempat mahasiswa berlatih pengkajian pasien, persiapan alat dan obat, edukasi pra-tindakan, serta verifikasi prosedur keselamatan pasien sebelum memasuki ruang operasi.</p>',
                'gambar'       => null,
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Laboratorium Intra Anestesi (Mini Ruang Operasi)',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd4-keperawatan-anestesiologi',
                'katrangan'    => '<p>Laboratorium simulasi yang dirancang menyerupai ruang operasi untuk melatih pendampingan tindakan anestesi, manajemen jalan napas, pemantauan kondisi pasien selama prosedur berlangsung, dan koordinasi tim kamar operasi.</p>',
                'gambar'       => null,
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Laboratorium Pasca Anestesi',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd4-keperawatan-anestesiologi',
                'katrangan'    => '<p>Fasilitas simulasi ruang pemulihan setelah tindakan anestesi bagi mahasiswa untuk berlatih pemantauan tanda vital, penilaian tingkat pemulihan pasien, pengelolaan nyeri awal, serta pencegahan komplikasi pasca-tindakan.</p>',
                'gambar'       => null,
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Laboratorium ICU (Intensive Care)',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd4-keperawatan-anestesiologi',
                'katrangan'    => '<p>Ruang simulasi perawatan intensif yang digunakan mahasiswa untuk melatih pemantauan pasien kondisi kritis, perawatan lanjutan, ketelitian pencatatan klinis, dan respon cepat terhadap perubahan kondisi pasien.</p>',
                'gambar'       => null,
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Bank Alat Keperawatan Anestesiologi',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd4-keperawatan-anestesiologi',
                'katrangan'    => '<p>Ruang penyimpanan dan pengelolaan peralatan praktik Program Studi D4 Keperawatan Anestesiologi agar mahasiswa dapat mengenal instrumen, memeriksa kesiapan alat, dan mendukung kelancaran kegiatan praktikum maupun simulasi klinis.</p>',
                'gambar'       => null,
                'urip'         => true,
            ],

            /* =========================================================
               7. FASILITAS PRODI — D3 FARMASI (7 item)
               ========================================================= */
            [
                'jeneng'       => 'Laboratorium Farmasi',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd3-farmasi',
                'katrangan'    => '<p>Sebagai kampus yang memiliki Program Studi D3 Farmasi, laboratorium ini disediakan untuk mendukung pembelajaran praktikum, peracikan obat, dan pengujian sediaan farmasi.</p>',
                'gambar'       => 'fas16.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Laboratorium Kimia Farmasi',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd3-farmasi',
                'katrangan'    => '<p>Di Laboratorium Kimia Farmasi, mahasiswa Farmasi belajar memahami sifat dan karakteristik bahan obat melalui berbagai kegiatan praktikum, mulai dari identifikasi senyawa, analisis bahan, hingga pengujian secara kualitatif maupun kuantitatif.</p>',
                'gambar'       => 'fas5.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Laboratorium Mikrobiologi',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd3-farmasi',
                'katrangan'    => '<p>Mikrobiologi memiliki hubungan yang erat dengan bidang kefarmasian, termasuk pengendalian kontaminasi, pengujian mikrobiologi, dan keamanan produk. Mahasiswa berlatih mengamati, melakukan praktik, mencatat hasil, menganalisis data, serta menyusun kesimpulan secara sistematis.</p>',
                'gambar'       => 'fas3.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Laboratorium Farmasetika',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd3-farmasi',
                'katrangan'    => '<p>Laboratorium Farmasetika mendukung mahasiswa Program Studi Farmasi dalam memahami dan mempraktikkan proses pembuatan berbagai bentuk sediaan farmasi dengan memperhatikan ketepatan dosis, homogenitas, stabilitas, keamanan, serta mutu sediaan.</p>',
                'gambar'       => 'fas4.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Laboratorium Farmakognosi',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd3-farmasi',
                'katrangan'    => '<p>Laboratorium Farmakognosi mempelajari berbagai aspek bahan alam yang digunakan sebagai bahan obat atau bahan pendukung pengembangan produk kefarmasian. Mahasiswa memperoleh pengalaman mengidentifikasi, mengamati, mengolah, dan menganalisis bahan alam berdasarkan karakteristik dan sifatnya.</p>',
                'gambar'       => 'fas1.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Laboratorium Teknologi Farmasi',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd3-farmasi',
                'katrangan'    => '<p>Laboratorium Teknologi Farmasi mendukung pengembangan sediaan dengan karakteristik mutu, stabilitas, keamanan, dan kemudahan penggunaan yang baik melalui kegiatan pembelajaran berbasis praktik dan analisis teknis kefarmasian.</p>',
                'gambar'       => 'fas2.webp',
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Apotek Mini & Bank Alat Farmasi',
                'kategori'     => Fasilitas::KATEGORI_PRODI,
                'prodi_tandha' => 'd3-farmasi',
                'katrangan'    => '<p>Fasilitas simulasi pelayanan kefarmasian sekaligus ruang penyimpanan dan pengelolaan alat praktik (bank alat) Program Studi D3 Farmasi. Mahasiswa dapat berlatih pengelolaan sediaan, penyiapan obat, komunikasi informasi obat kepada pasien, serta persiapan instrumen praktikum.</p>',
                'gambar'       => null,
                'urip'         => true,
            ],
        ];
    }
}
