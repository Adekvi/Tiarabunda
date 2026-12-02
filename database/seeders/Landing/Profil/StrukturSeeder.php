<?php

namespace Database\Seeders\Landing\Profil;

use App\Models\Profil\Struktur;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class StrukturSeeder extends Seeder
{
    public function run(): void
    {
        $rektorNama = config(
            'landing.home.rektor.nama',
            'Dr. Bdn. Lusy Pratiwi, S.Tr.Keb., M.K.M.'
        );

        DB::transaction(function () use ($rektorNama) {
            $rektor = Struktur::withTrashed()->updateOrCreate(
                ['kunci_induk' => 'rektor'],
                [
                    'parent_id' => null,
                    'judhul'    => 'Rektor Universitas Tiara Bunda',
                    'jeneng'    => $rektorNama,
                    'urutan'    => 1,
                    'urip'      => true,
                ]
            );
            if ($rektor->trashed()) {
                $rektor->restore();
            }

            // Level 2: Wakil Rektor
            $warek1 = $this->upsertNode([
                'kunci_induk' => 'warek_1',
                'parent_id'   => $rektor->id,
                'judhul'      => 'Wakil Rektor I Bidang Akademik & Kemahasiswaan',
                'jeneng'      => 'Ns. Rahmawati Putri, S.Kep., M.Kep.',
                'urutan'      => 1,
            ]);

            $this->upsertNode([
                'kunci_induk' => 'warek_2',
                'parent_id'   => $rektor->id,
                'judhul'      => 'Wakil Rektor II Bidang Administrasi Umum & Keuangan',
                'jeneng'      => 'Hendra Wijaya, S.E., M.M.',
                'urutan'      => 2,
            ]);

            $this->upsertNode([
                'kunci_induk' => 'warek_3',
                'parent_id'   => $rektor->id,
                'judhul'      => 'Wakil Rektor III Bidang Kerjasama & Inovasi',
                'jeneng'      => 'Dr. Ir. Dimas Pratama, M.Kom.',
                'urutan'      => 3,
            ]);

            // Level 3: Dekan Fakultas & Kepala Lembaga (di bawah Wakil Rektor I)
            $level3Units = [
                [
                    'kunci_induk' => 'dekan_fikes',
                    'judhul'      => 'Dekan Fakultas Ilmu Kesehatan',
                    'jeneng'      => 'Bdn. Siti Nurhaliza, S.Tr.Keb., M.Keb.',
                    'urutan'      => 1,
                ],
                [
                    'kunci_induk' => 'dekan_fkip',
                    'judhul'      => 'Dekan Fakultas Keguruan & Ilmu Pendidikan',
                    'jeneng'      => 'Dr. Rina Marlina, M.Pd.',
                    'urutan'      => 2,
                ],
                [
                    'kunci_induk' => 'dekan_fikom',
                    'judhul'      => 'Dekan Fakultas Ilmu Komputer',
                    'jeneng'      => 'Ahmad Fauzi, S.Kom., M.T.I.',
                    'urutan'      => 3,
                ],
                [
                    'kunci_induk' => 'dekan_feb',
                    'judhul'      => 'Dekan Fakultas Ekonomi Bisnis',
                    'jeneng'      => 'Nadia Kusuma, S.E., M.Ak.',
                    'urutan'      => 4,
                ],
                [
                    'kunci_induk' => 'kepala_lppm',
                    'judhul'      => 'Kepala Lembaga Penelitian & Pengabdian Masyarakat (LPPM)',
                    'jeneng'      => 'Dr. apt. Yudha Saputra, M.Farm.',
                    'urutan'      => 5,
                ],
                [
                    'kunci_induk' => 'kepala_lpm',
                    'judhul'      => 'Kepala Lembaga Penjaminan Mutu (LPM)',
                    'jeneng'      => 'Ratna Dewi, S.K.M., M.Kes.',
                    'urutan'      => 6,
                ],
            ];

            foreach ($level3Units as $unit) {
                $this->upsertNode(array_merge($unit, [
                    'parent_id' => $warek1->id,
                ]));
            }
        });

        Cache::forget('superadmin:struktur:parent_options');
        Cache::forget('landing:profil:struktur');
    }

    private function upsertNode(array $attributes): Struktur
    {
        $node = Struktur::withTrashed()->updateOrCreate(
            ['kunci_induk' => $attributes['kunci_induk']],
            [
                'parent_id' => $attributes['parent_id'],
                'judhul'    => $attributes['judhul'],
                'jeneng'    => $attributes['jeneng'],
                'urutan'    => $attributes['urutan'],
                'urip'      => true,
            ]
        );

        if ($node->trashed()) {
            $node->restore();
        }

        return $node;
    }
}
