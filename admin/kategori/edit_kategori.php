<?php
require '../koneksi.php';
session_start();

// Ambil ID kategori dari URL
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM kategori_lidi WHERE id_kategori = $id");
$data = mysqli_fetch_assoc($query);

// Proses update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama_kategori'];
    $harga = $_POST['harga_perkilo'];

    if ($_FILES['gambar']['name']) {
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        $upload_path = 'images/' . $gambar;
        move_uploaded_file($tmp, $upload_path);
        $query = "UPDATE kategori_lidi SET nama_kategori='$nama', harga_perkilo='$harga', gambar='$gambar' WHERE id_kategori=$id";
    } else {
        $query = "UPDATE kategori_lidi SET nama_kategori='$nama', harga_perkilo='$harga' WHERE id_kategori=$id";
    }

    mysqli_query($koneksi, $query);
    $_SESSION['sukses'] = "Kategori berhasil diperbarui!";
    header("Location: kategori.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori - Kang Lan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Dancing+Script&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #ffffff;
        }
        .container {
            max-width: 600px;
            margin: 60px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background-color: #f4f4f4;
        }
        h1 {
            color: #6F4E37;
            text-align: center;
        }
        input[type="text"], input[type="number"], input[type="file"] {
            padding: 10px;
            width: 100%;
            margin-bottom: 12px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            background-color: #355E3B;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        button:hover {
            background-color: #6F4E37;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 10px;
            text-decoration: none;
            color: #355E3B;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Kategori</h1>
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="text" name="nama_kategori" value="<?= htmlspecialchars($data['nama_kategori']) ?>" required>
            <input type="number" name="harga_perkilo" value="<?= htmlspecialchars($data['harga_perkilo']) ?>" required>
            <label>Ganti Gambar (Opsional)</label>
            <input type="file" name="gambar">
            <button type="submit">Simpan Perubahan</button>
        </form>
        <a href="kategori.php">← Kembali</a>
    </div>
</body>
</html>
