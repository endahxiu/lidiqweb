<?php
session_start();
require '../koneksi.php';

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM pemasukan WHERE id_pemasukan = $id");

$_SESSION['sukses'] = "Data pemasukan berhasil dihapus.";
header("Location: pemasukan.php");
exit;
