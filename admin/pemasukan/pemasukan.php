<?php
session_start();
require '../koneksi.php';

// Tandai halaman aktif
$halamanAktif = 'pemasukan';

// Ambil data kategori
$kategoriList = mysqli_query($koneksi, "SELECT * FROM kategori_lidi");

// Filter pencarian
$filterTanggal = $_GET['tanggal'] ?? '';

if ($filterTanggal) {
    $pemasukan = mysqli_query($koneksi, "SELECT p.*, k.nama_kategori, k.harga_perkilo 
        FROM pemasukan p 
        JOIN kategori_lidi k ON p.id_kategori = k.id_kategori 
        WHERE p.tanggal = '$filterTanggal' 
        ORDER BY p.tanggal DESC");
} else {
    $pemasukan = mysqli_query($koneksi, "SELECT p.*, k.nama_kategori, k.harga_perkilo 
        FROM pemasukan p 
        JOIN kategori_lidi k ON p.id_kategori = k.id_kategori 
        ORDER BY p.tanggal DESC");
}

// Simpan data baru
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = $_POST['tanggal'];
    $id_kategori = $_POST['id_kategori'];
    $jumlah_kg = $_POST['jumlah_kg'];

    $kategori = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT harga_perkilo FROM kategori_lidi WHERE id_kategori = $id_kategori"));
    $harga_perkilo = $kategori['harga_perkilo'];
    $total_harga = $harga_perkilo * $jumlah_kg;

    mysqli_query($koneksi, "INSERT INTO pemasukan (id_kategori, tanggal, jumlah_kg, total_harga) 
        VALUES ($id_kategori, '$tanggal', $jumlah_kg, $total_harga)");

    $_SESSION['sukses'] = "Data pemasukan berhasil ditambahkan.";
    header("Location: pemasukan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pemasukan Lidi - Kang Lan</title>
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
            min-height: 100vh;
        }

        h1 {
            color: #6F4E37;
            margin-top: 0;
        }

        .alert {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        form,
        .form-box {
            background: #f4f4f4;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
        }

        input[type="date"],
        input[type="number"],
        select {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
        }

        button {
            background-color: #355E3B;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        button:hover {
            background-color: #6F4E37;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            border-radius: 6px;
            font-size: 14px;
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        th {
            background-color: #355E3B;
            color: white;
        }

        .aksi a {
            margin: 0 5px;
            font-size: 16px;
            text-decoration: none;
            color: #355E3B;
        }

        .aksi a:hover {
            color: #6F4E37;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>Menu</h2>
        <a href="../index.php"><i class="fas fa-home"></i> Dashboard</a>
        <a href="../kategori/kategori.php" class="<?= $halamanAktif == 'kategori' ? 'active' : '' ?>"><i class="fas fa-seedling"></i> Kategori</a>
        <a href="pemasukan.php" class="<?= $halamanAktif == 'pemasukan' ? 'active' : '' ?>"><i class="fas fa-plus-circle"></i> Pemasukan</a>
        <a href="../pengeluaran/pengeluaran.php"><i class="fas fa-minus-circle"></i> Pengeluaran</a>
        <a href="../perhitungan/perhitungan.php"><i class="fas fa-chart-line"></i> Perhitungan</a>
        <a href="../rekap/rekap.php"><i class="fas fa-file-alt"></i> Rekap</a>
        <a href="../user/user.php"><i class="fas fa-file-alt"></i>Data Pengguna</a>
    </div>

    <div class="content">
        <h1>Pemasukan Lidi</h1>

        <?php if (isset($_SESSION['sukses'])) : ?>
            <div class="alert"><?= $_SESSION['sukses'];
                                unset($_SESSION['sukses']); ?></div>
        <?php endif; ?>

        <div class="form-box">
            <form action="" method="POST">
                <label for="tanggal">Tanggal Masuk</label>
                <input type="date" name="tanggal" required>

                <label for="id_kategori">Kategori Lidi</label>
                <select name="id_kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php mysqli_data_seek($kategoriList, 0); ?>
                    <?php while ($row = mysqli_fetch_assoc($kategoriList)) : ?>
                        <option value="<?= $row['id_kategori'] ?>">
                            <?= $row['nama_kategori'] ?> (Rp<?= number_format($row['harga_perkilo'], 0, ',', '.') ?>/kg)
                        </option>
                    <?php endwhile; ?>
                </select>

                <label for="jumlah_kg">Berat (kg)</label>
                <input type="number" step="0.1" name="jumlah_kg" required>

                <button type="submit">Simpan</button>
            </form>
        </div>

        <form method="GET" class="form-box">
            <label for="tanggal">Cari berdasarkan tanggal:</label>
            <input type="date" name="tanggal" value="<?= htmlspecialchars($filterTanggal) ?>">
            <button type="submit">Cari</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Berat (kg)</th>
                    <th>Harga/kg</th>
                    <th>Total Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($pemasukan) > 0) : ?>
                    <?php while ($row = mysqli_fetch_assoc($pemasukan)) : ?>
                        <tr>
                            <td><?= $row['tanggal'] ?></td>
                            <td><?= $row['nama_kategori'] ?></td>
                            <td><?= $row['jumlah_kg'] ?></td>
                            <td>Rp<?= number_format($row['harga_perkilo'], 0, ',', '.') ?></td>
                            <td>Rp<?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                            <td class="aksi">
                                <a href="edit_pemasukan.php?id=<?= $row['id_pemasukan'] ?>">✏️</a>
                                <a href="hapus_pemasukan.php?id=<?= $row['id_pemasukan'] ?>" onclick="return confirm('Yakin ingin menghapus?')">🗑️</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="6">Tidak ada data pemasukan untuk tanggal ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>

</html>