<?php
require '../koneksi.php';

$halamanAktif = 'perhitungan';

$tanggal_dari = $_GET['dari'] ?? '';
$tanggal_sampai = $_GET['sampai'] ?? '';

$modal = 0;
$pendapatan = 0;

if ($tanggal_dari && $tanggal_sampai) {
    $query_modal = mysqli_query($koneksi, "SELECT SUM(jumlah_pengeluaran) AS total_modal 
        FROM pengeluaran 
        WHERE tanggal BETWEEN '$tanggal_dari' AND '$tanggal_sampai'");
    $modal = mysqli_fetch_assoc($query_modal)['total_modal'] ?? 0;

    $query_pendapatan = mysqli_query($koneksi, "SELECT SUM(total_harga) AS total_pendapatan 
        FROM pemasukan 
        WHERE tanggal BETWEEN '$tanggal_dari' AND '$tanggal_sampai'");
    $pendapatan = mysqli_fetch_assoc($query_pendapatan)['total_pendapatan'] ?? 0;
}

$keuntungan = $pendapatan - $modal;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Perhitungan - Kang Lan</title>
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
            padding: 20px;
            box-sizing: border-box;
        }

        h1 {
            color: #355E3B;
            font-size: 24px;
        }

        .box-container {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
        }

        .box {
            background-color: #355E3B;
            color: white;
            padding: 20px;
            flex: 1;
            border-radius: 8px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
        }

        .filter-form {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 30px;
        }

        .filter-form label {
            font-weight: 600;
            font-size: 14px;
        }

        .filter-form input[type="date"] {
            padding: 8px 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }

        .filter-form button {
            padding: 8px 14px;
            background-color: #355E3B;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }

        .filter-form button:hover {
            background-color: #6F4E37;
        }

        .footer {
            text-align: center;
            margin-top: 80px;
            color: #355E3B;
            font-style: italic;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>Menu</h2>
        <a href="../index.php"><i class="fas fa-home"></i> Dashboard</a>
        <a href="../kategori/kategori.php"><i class="fas fa-seedling"></i> Kategori</a>
        <a href="../pemasukan/pemasukan.php"><i class="fas fa-plus-circle"></i> Pemasukan</a>
        <a href="../pengeluaran/pengeluaran.php"><i class="fas fa-minus-circle"></i> Pengeluaran</a>
        <a href="perhitungan.php" class="active"><i class="fas fa-chart-line"></i> Perhitungan</a>
        <a href="../rekap/rekap.php"><i class="fas fa-file-alt"></i> Rekap</a>
        <a href="../user/user.php"><i class="fas fa-file-alt"></i>Data Pengguna</a>
    </div>

    <div class="content">
        <h1>Perhitungan</h1>

        <form method="GET" class="filter-form">
            <label for="dari">Tanggal</label>
            <input type="date" name="dari" id="dari" value="<?= htmlspecialchars($tanggal_dari) ?>">
            <input type="date" name="sampai" id="sampai" value="<?= htmlspecialchars($tanggal_sampai) ?>">
            <button type="submit">Terapkan</button>
        </form>

        <div class="box-container">
            <div class="box">Modal<br>Rp<?= number_format($modal, 0, ',', '.') ?></div>
            <div class="box">Pendapatan<br>Rp<?= number_format($pendapatan, 0, ',', '.') ?></div>
            <div class="box">Keuntungan<br>Rp<?= number_format($keuntungan, 0, ',', '.') ?></div>
        </div>

    </div>

</body>

</html>