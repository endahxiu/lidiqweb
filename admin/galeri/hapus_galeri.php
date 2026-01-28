<?php
session_start();
require '../koneksi.php';
$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT file_foto FROM galeri_foto WHERE id=$id"));
$filepath = 'uploads/' . $data['file_foto'];

if (file_exists($filepath)) {
    unlink($filepath);
}

mysqli_query($koneksi, "DELETE FROM galeri_foto WHERE id=$id");

// Tambahkan pesan sukses
$_SESSION['sukses'] = "Foto berhasil dihapus.";
header("Location: galeri.php");
exit;
