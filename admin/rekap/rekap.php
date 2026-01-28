<?php
require '../koneksi.php';

$tanggal_dari = $_GET['dari'] ?? '';
$tanggal_sampai = $_GET['sampai'] ?? '';

$pemasukan = [];
$pengeluaran = [];
$total_pemasukan = 0;
$total_pengeluaran = 0;

if ($tanggal_dari && $tanggal_sampai) {
    $query_pemasukan = mysqli_query($koneksi, "SELECT * FROM pemasukan WHERE tanggal BETWEEN '$tanggal_dari' AND '$tanggal_sampai'");
    $query_pengeluaran = mysqli_query($koneksi, "SELECT * FROM pengeluaran WHERE tanggal BETWEEN '$tanggal_dari' AND '$tanggal_sampai'");

    while ($row = mysqli_fetch_assoc($query_pemasukan)) {
        $pemasukan[] = $row;
        $total_pemasukan += $row['total_harga'];
    }

    while ($row = mysqli_fetch_assoc($query_pengeluaran)) {
        $pengeluaran[] = $row;
        $total_pengeluaran += $row['jumlah_pengeluaran'];
    }
}

$keuntungan = $total_pemasukan - $total_pengeluaran;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Rekap - Kang Lan</title>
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

        .sidebar a.active,
        .sidebar a:hover {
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

        .filter-form button,
        .export-link {
            padding: 8px 14px;
            background-color: #355E3B;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            text-decoration: none;
        }

        .filter-form button:hover,
        .export-link:hover {
            background-color: #6F4E37;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            font-size: 14px;
        }

        table,
        th,
        td {
            border: 1px solid #ccc;
        }

        th {
            background-color: #355E3B;
            color: white;
            padding: 10px;
        }

        td {
            padding: 10px;
            text-align: center;
        }

        h3 {
            color: #6F4E37;
            margin-top: 20px;
        }

        .summary {
            font-weight: bold;
            background-color: #f8f8f8;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 0 4px rgba(0, 0, 0, 0.1);
            font-size: 14px;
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
        <a href="../perhitungan/perhitungan.php"><i class="fas fa-chart-line"></i> Perhitungan</a>
        <a href="rekap.php" class="active"><i class="fas fa-file-alt"></i> Rekap</a>
        <a href="../user/user.php"><i class="fas fa-file-alt"></i>Data Pengguna</a>
    </div>

    <div class="content">
        <h1>Rekap Data</h1>

        <form method="GET" class="filter-form">
            <label for="dari">Tanggal</label>
            <input type="date" name="dari" id="dari" value="<?= htmlspecialchars($tanggal_dari) ?>">
            <input type="date" name="sampai" id="sampai" value="<?= htmlspecialchars($tanggal_sampai) ?>">
            <button type="submit">Tampilkan</button>
            <?php if ($tanggal_dari && $tanggal_sampai): ?>
                <a href="cetak_pdf.php" target="_blank" style="display:inline-block; margin-bottom: 15px; background-color: #6F4E37; color: white; padding: 8px 12px; border-radius: 5px; text-decoration: none;">🖨️ Cetak Rekap PDF</a>

            <?php endif; ?>
        </form>

        <?php if ($tanggal_dari && $tanggal_sampai): ?>
            <h3>Pemasukan</h3>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Berat (kg)</th>
                        <th>Harga/kg</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pemasukan as $p): ?>
                        <tr>
                            <td><?= $p['tanggal'] ?></td>
                            <td><?= $p['id_kategori'] ?></td>
                            <td><?= $p['jumlah_kg'] ?> kg</td>
                            <td>Rp<?= number_format($p['total_harga'] / $p['jumlah_kg'], 0, ',', '.') ?></td>
                            <td>Rp<?= number_format($p['total_harga'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <h3>Pengeluaran</h3>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pengeluaran as $pg): ?>
                        <tr>
                            <td><?= $pg['tanggal'] ?></td>
                            <td><?= htmlspecialchars($pg['keterangan']) ?></td>
                            <td>Rp<?= number_format($pg['jumlah_pengeluaran'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="summary">
                Total Pemasukan: Rp<?= number_format($total_pemasukan, 0, ',', '.') ?><br>
                Total Pengeluaran: Rp<?= number_format($total_pengeluaran, 0, ',', '.') ?><br>
                <strong>Keuntungan: Rp<?= number_format($keuntungan, 0, ',', '.') ?></strong>
            </div>
        <?php endif; ?>

    </div>

</body>

</html>