<?php
session_start();
require '../koneksi.php';

// Proses simpan data jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama_kategori'];
    $harga = $_POST['harga_perkilo'];

    // Ganti nama file dengan timestamp untuk menghindari duplikat
    $gambar = time() . '_' . basename($_FILES['gambar']['name']);
    $tmp = $_FILES['gambar']['tmp_name'];

    // Pastikan folder images/ ada
    $upload_dir = __DIR__ . '/images/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $upload_path = $upload_dir . $gambar;

    if (move_uploaded_file($tmp, $upload_path)) {
        // Simpan ke database
        $query = "INSERT INTO kategori_lidi (nama_kategori, harga_perkilo, gambar) VALUES ('$nama', '$harga', '$gambar')";
        mysqli_query($koneksi, $query);

        $_SESSION['sukses'] = "Kategori berhasil ditambahkan!";
        header("Location: kategori.php");
        exit;
    } else {
        $_SESSION['sukses'] = "Gagal meng-upload gambar!";
        header("Location: kategori.php");
        exit;
    }
}

// Ambil semua data kategori
$result = mysqli_query($koneksi, "SELECT * FROM kategori_lidi");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kategori Lidi - Kang Lan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Dancing+Script&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #ffffff;
        }

        /* SIDEBAR */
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

        /* CONTENT */
        .content {
            margin-left: 220px;
            padding: 20px;
            box-sizing: border-box;
        }

        h1,
        .judul-kategori {
            color: #6F4E37;
            margin-top: 0;
        }

        .btn-galeri {
            background-color: #355E3B;
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }

        .btn-galeri:hover {
            background-color: #2c4e32;
        }

        /* FORM TAMBAH */
        form {
            margin-bottom: 30px;
            background: #f4f4f4;
            padding: 15px;
            border-radius: 8px;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"] {
            padding: 8px;
            width: 100%;
            margin-bottom: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-family: 'Poppins', sans-serif;
        }

        button {
            background-color: #355E3B;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #6F4E37;
        }

        /* KARTU KATEGORI */
        .card {
            background: white;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .card img {
            width: 120px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
        }

        .info {
            flex: 1;
        }

        .harga {
            color: #6F4E37;
            font-weight: bold;
        }

        .aksi {
            display: flex;
            gap: 10px;
        }

        .aksi a {
            text-decoration: none;
            font-size: 18px;
            color: #355E3B;
        }

        .aksi a:hover {
            color: #6F4E37;
        }

        /* PESAN SUKSES */
        .alert {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>Menu</h2>
        <a href="../index.php"><i class="fas fa-home"></i> Dashboard</a>
        <a href="kategori.php" class="active"><i class="fas fa-seedling"></i> Kategori</a>
        <a href="../pemasukan/pemasukan.php"><i class="fas fa-plus-circle"></i> Pemasukan</a>
        <a href="../pengeluaran/pengeluaran.php"><i class="fas fa-minus-circle"></i> Pengeluaran</a>
        <a href="../perhitungan/perhitungan.php"><i class="fas fa-chart-line"></i> Perhitungan</a>
        <a href="../rekap/rekap.php"><i class="fas fa-file-alt"></i> Rekap</a>
        <a href="../user/user.php"><i class="fas fa-file-alt"></i>Data Pengguna</a>
    </div>

    <!-- CONTENT -->
    <div class="content">
        <?php if (isset($_SESSION['sukses'])) : ?>
            <div class="alert"><?= $_SESSION['sukses']; ?></div>
            <?php unset($_SESSION['sukses']); ?>
        <?php endif; ?>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1 style="margin: 0;">Tambah Kategori Lidi</h1>
            <a href="../galeri/galeri.php" class="btn-galeri"><i class="fas fa-image"></i> Lihat Galeri</a>
        </div>

        <form action="" method="POST" enctype="multipart/form-data">
            <input type="text" name="nama_kategori" placeholder="Nama kategori lidi" required>
            <input type="number" name="harga_perkilo" placeholder="Harga per kilo" required>
            <input type="file" name="gambar" required>
            <button type="submit">Simpan</button>
        </form>

        <h2 class="judul-kategori">Daftar Kategori</h2>

        <?php while ($row = mysqli_fetch_assoc($result)) : ?>
            <div class="card">
                <img src="images/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama_kategori']) ?>">
                <div class="info">
                    <p><strong><?= htmlspecialchars($row['nama_kategori']) ?></strong></p>
                    <p class="harga">Rp<?= number_format($row['harga_perkilo'], 0, ',', '.') ?>/kg</p>
                </div>
                <div class="aksi">
                    <a href="edit_kategori.php?id=<?= $row['id_kategori'] ?>" title="Edit">✏️</a>
                    <a href="hapus_kategori.php?id=<?= $row['id_kategori'] ?>" onclick="return confirm('Hapus kategori ini?')" title="Hapus">🗑️</a>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

</body>

</html>