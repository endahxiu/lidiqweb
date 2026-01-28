<?php
include '../koneksi.php';
$users = mysqli_query($koneksi, "SELECT * FROM user");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Data Pengguna - Admin</title>
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }

        h3 {
            color: #355E3B;
        }

        .table thead {
            background-color: #355E3B;
            color: #fff;
        }

        .btn-danger {
            background-color: #6F4E37;
            border-color: #6F4E37;
        }

        .btn-danger:hover {
            background-color: #5a3e2f;
            border-color: #5a3e2f;
        }

        .btn-secondary {
            background-color: #355E3B;
            border-color: #355E3B;
        }

        .btn-secondary:hover {
            background-color: #2c4d30;
            border-color: #2c4d30;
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
        <a href="../rekap/rekap.php"><i class="fas fa-file-alt"></i> Rekap</a>
        <a href="user.php" class="active"><i class="fas fa-file-alt"></i>Data Pengguna</a>
    </div>
    <div class="content">
        <h3 class="mb-4">Daftar Pengguna</h3>

        <table class="table table-bordered table-striped bg-white shadow">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>No HP</th>
                    <th>Jumlah Transaksi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($users as $user):
                    $id_user = $user['id_user'];
                    $cekTransaksi = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pemasukan WHERE id_user='$id_user'");
                    $transaksi = mysqli_fetch_assoc($cekTransaksi)['total'];
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($user['nama']) ?></td>
                        <td><?= htmlspecialchars($user['no_hp']) ?></td>
                        <td><?= $transaksi ?> kali</td>
                        <td>
                            <a href="hapus_user.php?id=<?= $user['id_user'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus user ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <a href="index.php" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
    </div>
</body>

</html>