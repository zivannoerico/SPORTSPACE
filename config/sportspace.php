<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Initial Super Admin Credentials (via .env)
    |--------------------------------------------------------------------------
    */
    'admin' => [
        'name' => env('SPORTSPACE_ADMIN_NAME', 'Super Admin SportSpace'),
        'email' => env('SPORTSPACE_ADMIN_EMAIL', ''),
        'whatsapp' => env('SPORTSPACE_ADMIN_WHATSAPP', ''),
        'password' => env('SPORTSPACE_ADMIN_PASSWORD', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | Optional Demo Account Password (via .env)
    |--------------------------------------------------------------------------
    */
    'demo_password' => env('SPORTSPACE_DEMO_PASSWORD', ''),

    /*
    |--------------------------------------------------------------------------
    | Geographic Scope: Kabupaten Banyuwangi, Jawa Timur
    |--------------------------------------------------------------------------
    */
    'banyuwangi_districts' => [
        'Banyuwangi Kota',
        'Banyuwangi',
        'Bangorejo',
        'Blimbingsari',
        'Cluring',
        'Gambiran',
        'Genteng',
        'Giri',
        'Glagah',
        'Glenmore',
        'Kabat',
        'Kalibaru',
        'Kalipuro',
        'Licin',
        'Muncar',
        'Pesanggaran',
        'Purwoharjo',
        'Rogojampi',
        'Sempu',
        'Siliragung',
        'Singojuruh',
        'Songgon',
        'Srono',
        'Tegaldlimo',
        'Tegalsari',
        'Wongsorejo',
    ],

    'banyuwangi_bounds' => [
        'lat_min' => -8.85,
        'lat_max' => -7.75,
        'lng_min' => 113.85,
        'lng_max' => 114.65,
    ],
];
