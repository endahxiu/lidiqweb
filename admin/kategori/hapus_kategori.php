<?php
require '../koneksi.php';
session_start();

$id = $_GET['id'];

// Ambil nama file gambar sebelum hapus
$gambar_query = mysqli_query($koneksi, "SELECT gambar FROM kategori_lidi WHERE id_kategori = $id");
$data = mysqli_fetch_assoc($gambar_query);
$gambar = $data['gambar'];

// Hapus gambar dari folder jika ada
if ($gambar && file_exists("images/$gambar")) {
    unlink("images/$gambar");
}

// Hapus data dari DB
mysqli_query($koneksi, "DELETE FROM kategori_lidi WHERE id_kategori = $id");

$_SESSION['sukses'] = "Kategori berhasil dihapus!";
header("Location: kategori.php");
exit;
