<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: *");

include '../koneksi.php';
header('Content-Type: application/json');

// Ambil body JSON
$data = json_decode(file_get_contents("php://input"), true);

$nama     = $data['nama'] ?? '';
$no_hp    = $data['no_hp'] ?? '';
$password = $data['password'] ?? '';

// DEBUG: Print semua isi $_POST
file_put_contents("debug_post.txt", print_r($_POST, true));

if (empty($nama) || empty($no_hp) || empty($password)) {
    echo json_encode(['status' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

// Cek apakah no_hp sudah dipakai
$cek = mysqli_query($koneksi, "SELECT * FROM user WHERE no_hp='$no_hp'");
if (mysqli_num_rows($cek) > 0) {
    echo json_encode(['status' => false, 'message' => 'No HP sudah digunakan']);
    exit;
}

// Hash password
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Simpan user baru
$query = "INSERT INTO user (nama, no_hp, password) VALUES ('$nama', '$no_hp', '$hashed')";
$insert = mysqli_query($koneksi, $query);

if ($insert) {
    echo json_encode(['status' => true, 'message' => 'Registrasi berhasil']);
} else {
    echo json_encode(['status' => false, 'message' => 'Gagal menyimpan data']);
}
