<?php

return [
    'menus' => [
        'profil',
        'pendidikan',
        'layanan',
        'lembaga',
        'informasi'
    ],
    'quick_exit_seconds' => 10,
    'max_duration' => 3600,
    'periods' => [
        'day'    => [
            'label' => 'Per Hari',
            'from' => 'today',
            'bucket' => 'hour'
        ],
        'week'   => [
            'label' => 'Per Minggu',
            'from' => '-6 days',
            'bucket' => 'day'
        ],
        'month'  => [
            'label' => 'Per Bulan',
            'from' => '-29 days',
            'bucket' => 'day'
        ],
        '3month' => [
            'label' => 'Per 3 Bulan',
            'from' => '-3 months',
            'bucket' => 'week'
        ],
        '6month' => [
            'label' => 'Per 6 Bulan',
            'from' => '-6 months',
            'bucket' => 'week'
        ],
        'year'   => [
            'label' => 'Per Tahun',
            'from' => '-1 year',
            'bucket' => 'month'
        ],
    ],
];
