<?php
require '../koneksi.php';
$halamanAktif = 'pengeluaran';

// Ambil data pengeluaran yang khusus Biaya Operasional
$data = mysqli_query($koneksi, "
    SELECT p.*, k.nama_kategori 
    FROM pengeluaran p
    LEFT JOIN kategori_lidi k ON p.id_kategori = k.id_kategori
    WHERE jenis_pengeluaran = 'Biaya Operasional'
    ORDER BY p.tanggal DESC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Lihat Biaya Operasional - Kang Lan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background: #fff;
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
        }

        .sidebar h2 {
            font-size: 18px;
            margin-bottom: 12px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            margin: 6px 0;
            padding: 8px 10px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: white;
            color: #355E3B;
        }

        .main-content {
            margin-left: 220px;
            padding: 30px;
        }

        h2 {
            color: #355E3B;
            text-align: center;
            margin-bottom: 30px;
        }

        .back-btn {
            margin-bottom: 20px;
            padding: 10px 20px;
            background-color: #355E3B;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.2s ease-in-out;
        }

        .back-btn:hover {
            background-color: #6F4E37;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            padding: 12px;
            border: 1px solid #ccc;
            font-size: 14px;
            text-align: center;
        }

        th {
            background-color: #355E3B;
            color: white;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>Menu</h2>
        <a href="../index.php">Dashboard</a>
        <a href="../kategori/kategori.php">Kategori</a>
        <a href="../pemasukan/pemasukan.php">Pemasukan</a>
        <a href="pengeluaran.php" class="active">Pengeluaran</a>
        <a href="../perhitungan/perhitungan.php">Perhitungan</a>
        <a href="../rekap/rekap.php">Rekap</a>
        <a href="../user/user.php">Data Pengguna</a>
    </div>

    <div class="main-content">
        <button class="back-btn" onclick="window.location.href='pengeluaran.php'">← Kembali</button>
        <h2>Riwayat Biaya Operasional</h2>

        <table id="operasionalTable">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Jumlah (kg)</th>
                    <th>Total Harga</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($data)) : ?>
                    <tr>
                        <td><?= $row['nama_kategori'] ?? '-' ?></td>
                        <td><?= $row['jumlah_kg'] ?> kg</td>
                        <td>Rp<?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                        <td><?= $row['tanggal'] ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- DataTables Script -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#operasionalTable').DataTable({
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    paginate: {
                        first: "Pertama",
                        last: "Terakhir",
                        next: "Berikutnya",
                        previous: "Sebelumnya"
                    }
                }
            });
        });
    </script>

</body>

</html>