<?php

namespace Database\Seeders\Landing\Profil;

use App\Models\Profil\Pimpinan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class PimpinanSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'jeneng'      => 'Dr. Bdn. Lusy Pratiwi, S.Tr.Keb., M.K.M.',
                'kalungguhan' => 'Rektor Universitas Tiara Bunda',
                'path_foto'   => 'seed/sambutan/rektor.webp',
                'unen'        => 'Selamat datang di Universitas Tiara Bunda, tempat Anda dapat mulai bertumbuh, berinovasi, dan membuat perubahan nyata.
                    Sebagai institusi pendidikan tinggi di Kota Depok yang lahir dari sinergi kuat antara pendidikan vokasi dan akademik, Universitas Tiara Bunda berupaya memfasilitasi generasi muda dari seluruh penjuru negeri untuk mengembangkan diri serta memaksimalkan potensi terbaik yang dimiliki. Dengan mengusung semangat Unggul, Terampil, dan Berkarakter, kami bertekad membekali komunitas kampus yang dinamis ini dengan pendidikan berkualitas, adaptif, dan berintegritas demi masa depan yang lebih baik.
                    Keunggulan Universitas Tiara Bunda mencakup spektrum bidang keilmuan yang luas dan relevan dengan kebutuhan zaman. Melalui empat fakultas: Fakultas Ilmu Kesehatan, Fakultas Ekonomi & Bisnis, Fakultas Ilmu Komputer, serta Fakultas Keguruan & Ilmu Pendidikan kami menyelenggarakan 14 program studi lintas jenjang Diploma Tiga (D3), Sarjana Terapan (D4), Profesi, dan Sarjana (S1). Ragam program ini dirancang untuk memperluas wawasan sekaligus memperkaya pengalaman mahasiswa dalam praktik profesional, penelitian terapan, dan kolaborasi lintas disiplin.
                    Universitas Tiara Bunda terus memperluas jaringan kemitraan strategis dengan berbagai institusi pendidikan, fasilitas layanan kesehatan, lembaga pemerintah, serta dunia usaha dan industri. Sinergi ini kami wujudkan melalui penguatan kurikulum berbasis kebutuhan lapangan, transfer pengetahuan dan teknologi, serta pengembangan kompetensi yang mempersiapkan lulusan agar tidak hanya unggul secara keilmuan dan terampil dalam dunia kerja, tetapi juga berkarakter dalam memberi manfaat langsung bagi masyarakat.
                    Berkedudukan di Kota Depok, Jawa Barat kawasan yang berkembang pesat dengan akses yang dekat ke pusat pendidikan, bisnis, dan layanan kesehatan kampus kami menghadirkan lingkungan belajar yang suportif, inklusif, dan penuh semangat kebersamaan. Kami mengundang Anda untuk menjadi bagian dari keluarga besar Universitas Tiara Bunda, tempat kita dapat bahu-membahu menciptakan dampak nyata bagi bangsa.
                    Terima kasih telah mengunjungi halaman kami. Semoga Universitas Tiara Bunda memberikan kesan yang hangat dan menjadi awal dari perjalanan sukses Anda.
                    ',
                'riwayat'     => null,
                'urutan'      => 1,
                'urip'        => true,
            ],
        ];

        foreach ($items as $item) {
            Pimpinan::withTrashed()
                ->where('jeneng', $item['jeneng'])
                ->forceDelete();

            Pimpinan::query()->create([
                'jeneng'      => $item['jeneng'],
                'kalungguhan' => $item['kalungguhan'],
                'path_foto'   => $item['path_foto'],
                'unen'        => $item['unen'],
                'riwayat'     => $item['riwayat'],
                'urutan'      => (int) $item['urutan'],
                'urip'        => (bool) $item['urip'],
            ]);
        }

        Cache::forget('landing.profil.sambutan');

        $this->command?->info('✔ ' . count($items) . ' data pimpinan berhasil di-seed.');
        $this->command?->newLine();

        $this->command?->table(
            ['#', 'Nama', 'Jabatan', 'Foto'],
            collect($items)->values()->map(fn($it, $i) => [
                $i + 1,
                $it['jeneng'],
                $it['kalungguhan'],
                $it['path_foto'] ? 'Ada' : 'Tidak',
            ])->all()
        );
    }
}
