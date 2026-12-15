<?php
// Konfigurasi koneksi database.
// Bisa diubah langsung di sini, atau lewat environment variable (DB_HOST, DB_NAME, DB_USER, DB_PASS).
return [
    'db_host' => getenv('DB_HOST') ?: 'localhost',
    'db_port' => getenv('DB_PORT') ?: '3306',
    'db_name' => getenv('DB_NAME') ?: 'tps_tps',
    'db_user' => getenv('DB_USER') ?: 'tps_tps',
    'db_pass' => getenv('DB_PASS') ?: 'dbTPS@UKP',
];
