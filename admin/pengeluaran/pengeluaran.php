<?php
session_start();
require '../koneksi.php';

$halamanAktif = 'pengeluaran';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pengeluaran - Kang Lan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #ffffff;
        }

        .sidebar {
            width: 200px;
            background-color: #355E3B;
            color: white;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px;
            box-sizing: border-box;
            overflow-y: auto;
        }

        .sidebar h2 {
            color: white;
            font-weight: bold;
            margin-bottom: 12px;
            font-size: 18px;
        }

        .sidebar a {
            margin: 6px 0;
            padding: 8px 10px;
            border-radius: 5px;
            display: block;
            text-decoration: none;
            color: white;
            font-weight: bold;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: white;
            color: #355E3B;
        }

        .content {
            margin-left: 220px;
            padding: 50px 20px;
            box-sizing: border-box;
            text-align: center;
        }

        h1 {
            color: #6F4E37;
            margin-bottom: 40px;
        }

        .button-group {
            display: flex;
            justify-content: center;
            gap: 40px;
        }

        .button-group a {
            display: inline-block;
            padding: 20px 30px;
            background-color: #355E3B;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .button-group a:hover {
            background-color: #6F4E37;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>Menu</h2>
        <a href="../index.php"><i class="fas fa-home"></i> Dashboard</a>
        <a href="../kategori/kategori.php"><i class="fas fa-seedling"></i> Kategori</a>
        <a href="../pemasukan/pemasukan.php"><i class="fas fa-plus-circle"></i> Pemasukan</a>
        <a href="pengeluaran.php" class="active"><i class="fas fa-minus-circle"></i> Pengeluaran</a>
        <a href="../perhitungan/perhitungan.php"><i class="fas fa-chart-line"></i> Perhitungan</a>
        <a href="../rekap/rekap.php"><i class="fas fa-file-alt"></i> Rekap</a>
        <a href="../user/user.php"><i class="fas fa-user"></i> Data Pengguna</a>
    </div>

    <div class="content">
        <h1>Pengeluaran</h1>

        <div class="button-group">
            <a href="bayar_user.php"><i class="fas fa-users"></i> Bayar User</a>
            <a href="biaya_operasional.php"><i class="fas fa-cogs"></i> Biaya Operasional</a>
        </div>
    </div>

</body>

</html>