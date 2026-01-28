<?php
session_start();
require '../koneksi.php';

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM pengeluaran WHERE id_pengeluaran = $id");

$_SESSION['sukses'] = "Data pengeluaran berhasil dihapus.";
header("Location: pengeluaran.php");
exit;
