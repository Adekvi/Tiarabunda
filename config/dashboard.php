<?php

return [
    'brand_subtitle' => 'Panel Superadmin',

    'nav' => [
        ['type' => 'sep', 'label' => 'Utama'],

        [
            'type'   => 'link',
            'label'  => 'Dashboard',
            'icon'   => 'home',
            'route'  => 'superadmin.dashboard',
            'active' => 'superadmin.dashboard',
        ],

        ['type' => 'sep', 'label' => 'Konten Landing'],

        [
            'type'     => 'group',
            'label'    => 'Layout',
            'icon'     => 'layout',
            'children' => [
                [
                    'label'  => 'Welcome Pop-up',
                    'route'  => 'superadmin.popup.index',
                    'active' => 'superadmin.popup.*',
                ],
                [
                    'label'  => 'Hero Section',
                    'route'  => 'superadmin.hero.index',
                    'active' => 'superadmin.hero.*',
                ],
                [
                    'label'  => 'Lokasi',
                    'route'  => 'superadmin.lokasi.index',
                    'active' => 'superadmin.lokasi.*',
                ],
                [
                    'label'  => 'Testimoni',
                    'route'  => 'superadmin.testimoni.index',
                    'active' => 'superadmin.testimoni.*',
                ],
            ],
        ],

        [
            'type'     => 'group',
            'label'    => 'Profil',
            'icon'     => 'bldg',
            'children' => [
                [
                    'label'  => 'Sejarah',
                    'route'  => 'superadmin.sejarah.index',
                    'active' => 'superadmin.sejarah.*',
                ],
                [
                    'label'  => 'Visi & Misi',
                    'route'  => 'superadmin.visimisi.index',
                    'active' => 'superadmin.visimisi.*',
                ],
                [
                    'label'  => 'Sambutan Rektor',
                    'tandha' => 'sambutan',
                    'route'  => 'superadmin.pimpinan.index',
                    'active' => 'superadmin.pimpinan.*',
                ],
                [
                    'label'  => 'Struktur Organisasi',
                    'tandha' => 'struktur',
                    'route'  => 'superadmin.struktur.index',
                    'active' => 'superadmin.struktur.*',
                ],
                [
                    'label'  => 'Akreditasi',
                    'route'  => 'superadmin.akreditasi.index',
                    'active' => 'superadmin.akreditasi.*',
                ],
            ],
        ],

        [
            'type'     => 'group',
            'label'    => 'Pendidikan',
            'icon'     => 'book',
            'children' => [
                [
                    'label'  => 'Fakultas',
                    'tandha' => 'program-pendidikan',
                    'route'  => 'superadmin.fakultas.index',
                    'active' => 'superadmin.fakultas.*',
                ],
                [
                    'label'  => 'Program Studi',
                    'route'  => 'superadmin.prodi.index',
                    'active' => 'superadmin.prodi.*',
                ],
            ],
        ],

        [
            'type'     => 'group',
            'label'    => 'Layanan',
            'icon'     => 'box',
            'children' => [
                [
                    'label'  => 'Perpustakaan',
                    'route'  => 'superadmin.perpus.index',
                    'active' => 'superadmin.perpus.*',
                ],
                [
                    'label'  => 'Kemahasiswaan',
                    'route'  => 'superadmin.kemaha.index',
                    'active' => 'superadmin.kemaha.*',
                ],
                [
                    'label'  => 'Beasiswa',
                    'route'  => 'superadmin.beasiswa.index',
                    'active' => 'superadmin.beasiswa.*',
                ],
                [
                    'label'  => 'Akademik',
                    'route'  => 'superadmin.akademik.index',
                    'active' => 'superadmin.akademik.*',
                ],
                [
                    'label'  => 'Pusat Karier',
                    'route'  => 'superadmin.karir.index',
                    'active' => 'superadmin.karir.*',
                ],
                [
                    'label'  => 'Fasilitas',
                    'route'  => 'superadmin.fasilitas.index',
                    'active' => 'superadmin.fasilitas.*',
                ],
                [
                    'label'  => 'Kerjasama',
                    'route'  => 'superadmin.kerjasama.index',
                    'active' => 'superadmin.kerjasama.*',
                ],
            ],
        ],

        [
            'type'     => 'group',
            'label'    => 'Lembaga',
            'icon'     => 'book',
            'children' => [
                [
                    'label'  => 'LPPM',
                    'route'  => 'superadmin.lppm.index',
                    'active' => 'superadmin.lppm.*',
                ],
                [
                    'label'  => 'LPM',
                    'route'  => 'superadmin.lpm.index',
                    'active' => 'superadmin.lpm.*',
                ],
            ],
        ],

        [
            'type'     => 'group',
            'label'    => 'Informasi',
            'icon'     => 'info',
            'children' => [
                [
                    'label'  => 'Berita',
                    'tandha' => 'berita-terbaru',
                    'route'  => 'superadmin.berita.index',
                    'active' => 'superadmin.berita.*',
                ],
                [
                    'label'  => 'Kegiatan',
                    'tandha' => 'kegiatan-kampus',
                    'route'  => 'superadmin.kegiatan.index',
                    'active' => 'superadmin.kegiatan.*',
                ],
                [
                    'label'  => 'FAQ',
                    'route'  => 'superadmin.faq.index',
                    'active' => 'superadmin.faq.*',
                ],
            ],
        ],

        ['type' => 'sep', 'label' => 'Analitik & Laporan'],

        [
            'type'   => 'link',
            'label'  => 'Report & Insight',
            'icon'   => 'chart',
            'route'  => 'superadmin.report.index',
            'active' => 'superadmin.report.*',
        ],

        ['type' => 'sep', 'label' => 'Pengaturan & Sistem'],

        [
            'type'   => 'link',
            'label'  => 'Pengguna',
            'icon'   => 'users',
            'route'  => 'superadmin.users',
            'active' => 'superadmin.users',
        ],
        [
            'type'   => 'link',
            'label'  => 'Kalender',
            'icon'   => 'cal',
            'route'  => 'superadmin.calendar',
            'active' => 'superadmin.calendar',
        ],
        [
            'type'   => 'link',
            'label'  => 'Manajemen Menu',
            'icon'   => 'layout',
            'route'  => 'superadmin.menu.index',
            'active' => 'superadmin.menu.*',
        ],
    ],
];
