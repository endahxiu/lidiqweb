<?php
include '../koneksi.php';

// Atur agar output berupa JSON
header('Content-Type: application/json');

// Ambil input dengan perlindungan dasar
$no_hp = isset($_POST['no_hp']) ? mysqli_real_escape_string($koneksi, $_POST['no_hp']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if (empty($no_hp) || empty($password)) {
    echo json_encode([
        'status' => false,
        'message' => 'No HP atau Password tidak boleh kosong'
    ]);
    exit;
}

// Cek user berdasarkan no_hp
$query = "SELECT * FROM user WHERE no_hp='$no_hp'";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    // Verifikasi password
    if (password_verify($password, $row['password'])) {
        echo json_encode([
            'status' => true,
            'message' => 'Login berhasil',
            'data' => $row
        ]);
    } else {
        echo json_encode([
            'status' => false,
            'message' => 'Password salah'
        ]);
    }
} else {
    echo json_encode([
        'status' => false,
        'message' => 'No HP tidak ditemukan'
    ]);
}
