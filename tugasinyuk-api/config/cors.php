<?php

return [

    /*
    |--------------------------------------------------------------------------
    | 'paths'
    |--------------------------------------------------------------------------
    |
    | Cukup 'api/*' karena semua rute kita ada di bawah /api
    |
    */
    'paths' => [
    'api/*',
    'login',
    'logout',
    'register',
    'sanctum/csrf-cookie'
    ],

    'allowed_methods' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | 'allowed_origins'
    |--------------------------------------------------------------------------
    |
    | Pengaturan Anda di sini sudah SEMPURNA.
    | Ini mengizinkan frontend Nuxt Anda.
    |
    */
    'allowed_origins' => ['http://localhost:3000'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    /*
    |--------------------------------------------------------------------------
    | 'supports_credentials'
    |--------------------------------------------------------------------------
    |
    | Pengaturan Anda di sini sudah TEPAT.
    |
    */
    'supports_credentials' => true,

];