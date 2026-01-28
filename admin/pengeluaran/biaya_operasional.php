<?php
session_start();
require '../koneksi.php';

$halamanAktif = 'pengeluaran';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal = $_POST['tanggal'];
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $jumlah = floatval($_POST['jumlah_pengeluaran']);

    $query = "INSERT INTO pengeluaran (id_user, id_kategori, jumlah_kg, jenis_pengeluaran, tanggal, total_harga)
              VALUES (NULL, NULL, 0, 'Biaya Operasional', '$tanggal', '$jumlah')";

    if (mysqli_query($koneksi, $query)) {
        $_SESSION['sukses'] = "Biaya operasional berhasil disimpan.";
        header("Location: lihat_biayaoperasional.php");
        exit;
    } else {
        echo "Gagal menyimpan: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Biaya Operasional - Kang Lan</title>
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
            padding: 30px;
            box-sizing: border-box;
        }

        h1 {
            color: #355E3B;
            margin-top: 0;
        }

        .alert {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .button-group {
            margin-bottom: 20px;
        }

        .btn {
            background-color: #355E3B;
            color: white;
            padding: 10px 20px;
            margin-right: 10px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.2s ease-in-out;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #6F4E37;
        }

        form {
            background: #f4f4f4;
            padding: 20px;
            border-radius: 8px;
            max-width: 500px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 14px;
        }

        input[type="date"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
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
        <a href="../user/user.php"><i class="fas fa-users"></i> Data Pengguna</a>
    </div>

    <div class="content">
        <h1>Biaya Operasional</h1>

        <?php if (isset($_SESSION['sukses'])) : ?>
            <div class="alert"><?= $_SESSION['sukses'];
                                unset($_SESSION['sukses']); ?></div>
        <?php endif; ?>

        <div class="button-group">
            <a href="pengeluaran.php" class="btn"><i class="fas fa-arrow-left"></i> Kembali</a>
            <a href="lihat_biayaoperasional.php" class="btn"><i class="fas fa-eye"></i> Lihat Riwayat Biaya Operasional</a>
        </div>

        <form method="POST" action="">
            <label for="tanggal">Tanggal Pengeluaran</label>
            <input type="date" name="tanggal" required>

            <label for="keterangan">Keterangan</label>
            <textarea name="keterangan" rows="3" required></textarea>

            <label for="jumlah_pengeluaran">Jumlah Pengeluaran (Rp)</label>
            <input type="number" name="jumlah_pengeluaran" required>

            <button type="submit" class="btn">Simpan</button>
        </form>
    </div>

</body>

</html>