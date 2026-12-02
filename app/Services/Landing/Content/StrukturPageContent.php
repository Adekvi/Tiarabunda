<?php

namespace App\Services\Landing\Content;

use App\Services\Landing\Contracts\PageContentInterface;
use App\Services\Landing\Profil\StrukturService;

class StrukturPageContent implements PageContentInterface
{
    public function __construct(private readonly StrukturService $strukturService) {}

    public function getData(?string $prodiSlug = null): array
    {
        $tree = $this->strukturService->getTree();
        $isDummy = false;

        if ($tree === []) {
            $tree = $this->dummyTree();
            $isDummy = true;
        }

        return [
            'struktur'        => $tree,
            'isDummyStruktur' => $isDummy,
        ];
    }

    /**
     * Fallback pohon hierarki saat tabel strukturs belum diisi.
     *
     * @return array<int, array<string, mixed>>
     */
    private function dummyTree(): array
    {
        return [
            [
                'id'          => 1,
                'parent_id'   => null,
                'judhul'      => 'Rektor Universitas Tiara Bunda',
                'jeneng'      => config('landing.home.rektor.nama', 'Dr. Bdn. Lusy Pratiwi, S.Tr.Keb., M.K.M.'),
                'kunci_induk' => 'rektor',
                'foto_url'    => null,
                'urutan'      => 1,
                'children'    => [
                    [
                        'id'          => 2,
                        'parent_id'   => 1,
                        'judhul'      => 'Wakil Rektor I Bidang Akademik & Kemahasiswaan',
                        'jeneng'      => 'Ns. Rahmawati Putri, S.Kep., M.Kep.',
                        'kunci_induk' => 'warek_1',
                        'foto_url'    => null,
                        'urutan'      => 1,
                        'children'    => [
                            [
                                'id'          => 5,
                                'parent_id'   => 2,
                                'judhul'      => 'Dekan Fakultas Ilmu Kesehatan',
                                'jeneng'      => 'Bdn. Siti Nurhaliza, S.Tr.Keb., M.Keb.',
                                'kunci_induk' => 'dekan_fikes',
                                'foto_url'    => null,
                                'urutan'      => 1,
                                'children'    => [],
                            ],
                            [
                                'id'          => 6,
                                'parent_id'   => 2,
                                'judhul'      => 'Dekan Fakultas Keguruan & Ilmu Pendidikan',
                                'jeneng'      => 'Dr. Rina Marlina, M.Pd.',
                                'kunci_induk' => 'dekan_fkip',
                                'foto_url'    => null,
                                'urutan'      => 2,
                                'children'    => [],
                            ],
                            [
                                'id'          => 7,
                                'parent_id'   => 2,
                                'judhul'      => 'Dekan Fakultas Ilmu Komputer',
                                'jeneng'      => 'Ahmad Fauzi, S.Kom., M.T.I.',
                                'kunci_induk' => 'dekan_fikom',
                                'foto_url'    => null,
                                'urutan'      => 3,
                                'children'    => [],
                            ],
                            [
                                'id'          => 8,
                                'parent_id'   => 2,
                                'judhul'      => 'Dekan Fakultas Ekonomi Bisnis',
                                'jeneng'      => 'Nadia Kusuma, S.E., M.Ak.',
                                'kunci_induk' => 'dekan_feb',
                                'foto_url'    => null,
                                'urutan'      => 4,
                                'children'    => [],
                            ],
                            [
                                'id'          => 9,
                                'parent_id'   => 2,
                                'judhul'      => 'Kepala LPPM',
                                'jeneng'      => 'Dr. apt. Yudha Saputra, M.Farm.',
                                'kunci_induk' => 'kepala_lppm',
                                'foto_url'    => null,
                                'urutan'      => 5,
                                'children'    => [],
                            ],
                            [
                                'id'          => 10,
                                'parent_id'   => 2,
                                'judhul'      => 'Kepala LPM',
                                'jeneng'      => 'Ratna Dewi, S.K.M., M.Kes.',
                                'kunci_induk' => 'kepala_lpm',
                                'foto_url'    => null,
                                'urutan'      => 6,
                                'children'    => [],
                            ],
                        ],
                    ],
                    [
                        'id'          => 3,
                        'parent_id'   => 1,
                        'judhul'      => 'Wakil Rektor II Bidang Administrasi Umum & Keuangan',
                        'jeneng'      => 'Hendra Wijaya, S.E., M.M.',
                        'kunci_induk' => 'warek_2',
                        'foto_url'    => null,
                        'urutan'      => 2,
                        'children'    => [],
                    ],
                    [
                        'id'          => 4,
                        'parent_id'   => 1,
                        'judhul'      => 'Wakil Rektor III Bidang Kerjasama & Inovasi',
                        'jeneng'      => 'Dr. Ir. Dimas Pratama, M.Kom.',
                        'kunci_induk' => 'warek_3',
                        'foto_url'    => null,
                        'urutan'      => 3,
                        'children'    => [],
                    ],
                ],
            ],
        ];
    }
}
