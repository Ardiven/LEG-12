<?php
$c = require __DIR__ . '/config.php';

$con = mysqli_connect(
    $c['db_host'],
    $c['db_user'],
    $c['db_pass'],
    $c['db_name'],
    (int) $c['db_port']
);

if (!$con) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

mysqli_set_charset($con, 'utf8mb4');
