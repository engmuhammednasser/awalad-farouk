<?php

return [
    'source' => [
        'host' => env('WOOCOMMERCE_DB_HOST', 'localhost'),
        'port' => (int) env('WOOCOMMERCE_DB_PORT', 3306),
        'database' => env('WOOCOMMERCE_DB_DATABASE', 'awald-farouk'),
        'username' => env('WOOCOMMERCE_DB_USERNAME', 'root'),
        'password' => env('WOOCOMMERCE_DB_PASSWORD', ''),
        'charset' => env('WOOCOMMERCE_DB_CHARSET', 'utf8mb4'),
        'prefix' => env('WOOCOMMERCE_DB_PREFIX', 'wp_'),
    ],

    'uploads_path' => env(
        'WOOCOMMERCE_UPLOADS_PATH',
        'C:\\xampp\\htdocs\\awald-farouk\\wp-content\\uploads'
    ),

    'site_url' => env('WOOCOMMERCE_SITE_URL', 'http://localhost/awald-farouk'),
];
