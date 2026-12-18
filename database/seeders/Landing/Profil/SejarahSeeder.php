<?php

namespace Database\Seeders\Landing\Profil;

use App\Models\Profil\Sejarah;
use App\Models\User;
use Illuminate\Database\Seeder;

class SejarahSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->value('id');

        $items = [
            [
                'judhul' => 'Sinergi Vokasi dan Akademik Menuju Universitas Tiara Bunda',
                'isi' => <<<HTML
<p>Universitas Tiara Bunda lahir dari semangat untuk menghadirkan pendidikan tinggi yang adaptif, terintegrasi, dan relevan dengan kebutuhan masyarakat serta perkembangan zaman. Diselenggarakan oleh Yayasan Cerdas Mutiara Bangsa, perguruan tinggi yang berkedudukan di Kota Depok, Provinsi Jawa Barat ini merupakan wujud kesinambungan dari perjalanan panjang pendidikan vokasi yang kini berkembang menjadi institusi pendidikan tinggi lintas disiplin.</p>

<p>Cikal bakal Universitas Tiara Bunda berawal dari dua institusi yang telah lebih dahulu membangun fondasi keilmuannya. Di Kota Depok, perjalanan ini dimulai melalui pendirian Akademi Kebidanan Tiara Bunda di Krukut, Limo–Depok pada tahun 2007 berdasarkan Salinan Keputusan Menteri Pendidikan Nasional Republik Indonesia Nomor 152/D/O/2007 tanggal 14 Agustus 2007, sebelum bertransformasi menjadi Politeknik Tiara Bunda melalui Keputusan Menteri Riset, Teknologi, dan Pendidikan Tinggi Nomor 860/KPT/I/2019 tanggal 27 September 2019. Politeknik Tiara Bunda berkembang pesat dengan mengelola Kampus A di kawasan Cinere dan Kampus B di Krukut, Limo, serta menyelenggarakan program studi kesehatan yang terakreditasi Baik hingga Baik Sekali.</p>

<p>Di sisi lain, Politeknik Bisnis Digital Indonesia hadir di Kabupaten Bogor pada 19 Oktober 2023 berdasarkan Keputusan Menteri Pendidikan, Kebudayaan, Riset, dan Teknologi Nomor 267/D/OT/2023 di bawah naungan Yayasan Pengembangan dan Pemberdayaan Bisnis Bogor. Berlokasi di kawasan Cileungsi, institusi ini membawa kekuatan baru di bidang teknologi dan bisnis modern melalui program studi Sarjana Terapan Bisnis Digital, Logistik Bisnis, dan Teknologi Rekayasa Perangkat Lunak.</p>

<p>Sinergi kedua institusi mencapai puncaknya melalui Keputusan Menteri Pendidikan Tinggi, Sains, dan Teknologi Republik Indonesia Nomor 1229/B/O/2026. Melalui ketetapan ini, Politeknik Tiara Bunda dan Politeknik Bisnis Digital Indonesia resmi bergabung menjadi Universitas Tiara Bunda yang diselenggarakan oleh Yayasan Cerdas Mutiara Bangsa—memperluas skala kelembagaan sekaligus memperkuat peran di bidang kesehatan, ekonomi digital, teknologi informasi, dan pendidikan dasar.</p>

<p>Kini, Universitas Tiara Bunda menaungi empat fakultas lintas jenjang Diploma Tiga (D3), Sarjana Terapan (D4), Profesi, dan Sarjana (S1): Fakultas Ilmu Kesehatan, Fakultas Ekonomi &amp; Bisnis, Fakultas Ilmu Komputer, serta Fakultas Keguruan &amp; Ilmu Pendidikan. Dengan memadukan kekuatan vokasi yang aplikatif dan kedalaman akademik yang visioner, kampus ini berkomitmen mencetak lulusan yang <strong>UNGGUL, TERAMPIL &amp; BERKARAKTER</strong>.</p>
HTML,
                'kronologi' => [
                    [
                        'tahun' => '2007',
                        'judhul' => 'Akademi Kebidanan Tiara Bunda',
                        'isi' => 'Didirikan di Krukut, Limo–Depok (SK Mendiknas No. 152/D/O/2007, 14 Agustus 2007) sebagai fondasi pendidikan kesehatan.',
                    ],
                    [
                        'tahun' => '2019',
                        'judhul' => 'Politeknik Tiara Bunda',
                        'isi' => 'Bertransformasi berdasarkan SK Kemenristekdikti No. 860/KPT/I/2019 dengan Kampus A (Cinere) dan Kampus B (Krukut, Limo).',
                    ],
                    [
                        'tahun' => '2023',
                        'judhul' => 'Politeknik Bisnis Digital Indonesia',
                        'isi' => 'Hadir di Cileungsi, Kabupaten Bogor (SK Kemendikbudristek No. 267/D/OT/2023) dengan prodi D4 Bisnis Digital, Logistik Bisnis, dan TRPL.',
                    ],
                    [
                        'tahun' => '2026',
                        'judhul' => 'Penggabungan Menjadi Universitas Tiara Bunda',
                        'isi' => 'Resmi bersinergi berdasarkan SK Kemdiktisaintek No. 1229/B/O/2026 di bawah Yayasan Cerdas Mutiara Bangsa.',
                    ],
                    [
                        'tahun' => 'Kini',
                        'judhul' => '4 Fakultas Lintas Jenjang',
                        'isi' => 'Menyelenggarakan D3, D4, Profesi, dan S1 untuk mencetak lulusan Unggul, Terampil & Berkarakter.',
                    ],
                ],
                'path_sampul' => null,
                'urutan' => 1,
                'urip' => true,
                'dianyari_dening' => $adminId,
            ],
        ];

        foreach ($items as $item) {
            Sejarah::query()->updateOrCreate(
                ['urutan' => $item['urutan']],
                $item,
            );
        }
    }
}
