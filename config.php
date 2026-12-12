<?php
// Konfigurasi koneksi database.
// Bisa diubah langsung di sini, atau lewat environment variable (DB_HOST, DB_NAME, DB_USER, DB_PASS).
return [
    'db_host' => getenv('DB_HOST') ?: '127.0.0.1',
    'db_port' => getenv('DB_PORT') ?: '3306',
    'db_name' => getenv('DB_NAME') ?: 'true_east',
    'db_user' => getenv('DB_USER') ?: 'root',
    'db_pass' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
];
