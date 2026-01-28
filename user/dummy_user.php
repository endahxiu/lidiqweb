<?php
include '../koneksi.php';

// Dummy data
$nama = "Test User";
$no_hp = "081234567890";
$password = password_hash("123456", PASSWORD_DEFAULT); // enkripsi password

// Masukkan ke tabel user
$query = mysqli_query($koneksi, "INSERT INTO user (nama, no_hp, password) VALUES ('$nama', '$no_hp', '$password')");

if ($query) {
    echo "✅ Dummy user berhasil ditambahkan!";
} else {
    echo "❌ Gagal menambahkan user: " . mysqli_error($koneksi);
}
