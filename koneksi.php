<?php

$host     = "127.0.0.1";
$username = "root";
$password = "";
$database = "db_kang_lan";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    echo json_encode([
        'status' => false,
        'message' => 'Koneksi database gagal: ' . mysqli_connect_error()
    ]);
    exit;
}
