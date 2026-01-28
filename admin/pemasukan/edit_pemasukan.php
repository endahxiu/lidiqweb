<?php
session_start();
require '../koneksi.php';

$id = $_GET['id'];

// Ambil data pemasukan yang akan diedit
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pemasukan WHERE id_pemasukan = $id"));
$kategoriList = mysqli_query($koneksi, "SELECT * FROM kategori_lidi");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = $_POST['tanggal'];
    $id_kategori = $_POST['id_kategori'];
    $jumlah_kg = $_POST['jumlah_kg'];

    // Ambil harga per kilo dari kategori
    $kategori = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT harga_perkilo FROM kategori_lidi WHERE id_kategori = $id_kategori"));
    $harga_perkilo = $kategori['harga_perkilo'];
    $total_harga = $harga_perkilo * $jumlah_kg;

    // Update data
    mysqli_query($koneksi, "UPDATE pemasukan SET id_kategori = $id_kategori, tanggal = '$tanggal', jumlah_kg = $jumlah_kg, total_harga = $total_harga WHERE id_pemasukan = $id");

    $_SESSION['sukses'] = "Data pemasukan berhasil diperbarui.";
    header("Location: pemasukan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pemasukan</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f9f9f9; }
        .form-box { background: #fff; padding: 20px; border-radius: 8px; width: 400px; margin: auto; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        input, select { width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #ccc; }
        button, a { background-color: #355E3B; color: white; padding: 10px 15px; text-decoration: none; border: none; border-radius: 5px; font-size: 14px; cursor: pointer; }
        button:hover, a:hover { background-color: #6F4E37; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Edit Data Pemasukan</h2>

<div class="form-box">
    <form method="POST">
        <label>Tanggal Masuk</label>
        <input type="date" name="tanggal" value="<?= $data['tanggal'] ?>" required>

        <label>Kategori Lidi</label>
        <select name="id_kategori" required>
            <?php while ($row = mysqli_fetch_assoc($kategoriList)) : ?>
                <option value="<?= $row['id_kategori'] ?>" <?= $row['id_kategori'] == $data['id_kategori'] ? 'selected' : '' ?>>
                    <?= $row['nama_kategori'] ?> (Rp<?= number_format($row['harga_perkilo']) ?>/kg)
                </option>
            <?php endwhile; ?>
        </select>

        <label>Berat (kg)</label>
        <input type="number" name="jumlah_kg" step="0.1" value="<?= $data['jumlah_kg'] ?>" required>

        <button type="submit">Simpan Perubahan</button>
        <a href="pemasukan.php" style="margin-left:10px;">← Kembali</a>
    </form>
</div>

</body>
</html>
