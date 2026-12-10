<?php

namespace Database\Seeders\Landing\Profil;

use App\Models\Profil\Visimisi;
use App\Models\User;
use Illuminate\Database\Seeder;

class VisiSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->value('id');

        $items = [
            // VISI
            [
                'bagean'  => 'visi',
                'judhul'  => 'Visi',
                'isi'     => 'Menjadi Universitas Unggul Dalam Pembentukan Karakter Kepemimpinan Dan Kewirausahaan Yang Berdaya Saing Global',
                'dhaptar' => null,
                'urutan'  => 1,
                'urip'    => true,
                'dianyari_dening' => $adminId,
            ],
            // MISI
            [
                'bagean'  => 'misi',
                'judhul'  => 'Misi',
                'isi'     => null,
                'dhaptar' => [
                    'Menyelenggarakan pendidikan tinggi yang berorientasi pada penguatan karakter kepemimpinan dan jiwa kewirausahaan.',
                    'Mengembangkan kurikulum inovatif yang adaptif terhadap tantangan global dan kebutuhan dunia kerja.',
                    'Mendorong pengembangan riset dan inovasi yang mendukung lahirnya pemimpin dan wirausahawan muda.',
                    'Melaksanakan pengabdian kepada masyarakat berbasis kepemimpinan dan kewirausahaan.',
                    'Membangun jejaring dan kerja sama strategis di tingkat nasional dan internasional.',
                ],
                'urutan'  => 2,
                'urip'    => true,
                'dianyari_dening' => $adminId,
            ],
            // Tujuan
            [
                'bagean'  => 'tujuan',
                'judhul'  => 'Tujuan',
                'isi'     => null,
                'dhaptar' => [
                    'Menghasilkan lulusan yang memiliki karakter kepemimpinan, jiwa kewirausahaan, dan daya saing global.',
                    'Meningkatkan kualitas pembelajaran, penelitian, dan pengabdian kepada masyarakat yang berorientasi pada leadership dan entrepreneurship.',
                    'Menghasilkan inovasi dan produk kewirausahaan yang berdampak bagi masyarakat dan dunia industri.',
                    'Memperkuat reputasi universitas di tingkat nasional dan internasional',
                ],
                'urutan'  => 3,
                'urip'    => true,
                'dianyari_dening' => $adminId,
            ],
            // Strategi
            [
                'bagean'  => 'strategi',
                'judhul'  => 'Strategi',
                'isi'     => null,
                'dhaptar' => [
                    'Integrasi nilai leadership dan entrepreneurship ke dalam kurikulum, pembelajaran, dan kegiatan kemahasiswaan.',
                    'Penguatan pusat kewirausahaan, inkubator bisnis, dan program pengembangan kepemimpinan mahasiswa.',
                    'Peningkatan kompetensi dosen dan tenaga kependidikan melalui pelatihan, sertifikasi, dan kolaborasi global.',
                    'Pengembangan riset terapan dan inovasi berbasis kebutuhan masyarakat dan industri.',
                    'Perluasan kerja sama strategis dengan dunia usaha, industri, pemerintah, dan institusi internasional.'
                ],
                'urutan'  => 4,
                'urip'    => true,
                'dianyari_dening' => $adminId,
            ],
        ];

        foreach ($items as $item) {
            Visimisi::query()->create($item);
        }
    }
}
