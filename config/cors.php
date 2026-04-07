<?php

return [
    // Tentukan rute yang akan menerapkan CORS
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    // Method HTTP yang diizinkan
    'allowed_methods' => ['*'],

    // Domain asal yang diizinkan. Gunakan ['*'] hanya untuk development.
    // Untuk production, ganti dengan URL spesifik frontend Flutter Anda.
    'allowed_origins' => ['*'], 

    'allowed_origins_patterns' => [],

    // Header yang diizinkan dari client
    'allowed_headers' => ['*'],

    // Header yang diizinkan untuk diakses client
    'exposed_headers' => [],

    'max_age' => 0,

    // Set true jika menggunakan cookie/session authentication
    'supports_credentials' => false,
];