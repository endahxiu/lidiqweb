<?php
session_start();
require '../koneksi.php';

// Proses simpan data jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_foto = $_POST['nama_foto'];
    $file = $_FILES['file_foto']['name'];
    $tmp = $_FILES['file_foto']['tmp_name'];

    $upload_dir = 'uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $path = $upload_dir . basename($file);
    if (move_uploaded_file($tmp, $path)) {
        $query = "INSERT INTO galeri_foto (nama_foto, file_foto, uploaded_at) VALUES ('$nama_foto', '$file', NOW())";
        mysqli_query($koneksi, $query);
        $_SESSION['sukses'] = "Foto berhasil diunggah.";
        header("Location: galeri.php");
        exit;
    } else {
        $_SESSION['error'] = "Gagal mengunggah foto.";
    }
}

$galeri = mysqli_query($koneksi, "SELECT * FROM galeri_foto ORDER BY uploaded_at DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Galeri - Kang Lan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            padding: 20px;
            background-color: #f9f9f9;
        }

        h1 {
            color: #355E3B;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .alert {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
        }

        .btn {
            display: inline-block;
            padding: 8px 16px;
            background-color: #355E3B;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #6F4E37;
        }

        .top-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        form {
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        form input[type="text"],
        form input[type="file"] {
            padding: 8px;
            width: 100%;
            margin-bottom: 12px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 13px;
        }

        form button {
            padding: 8px 16px;
            font-size: 13px;
            background-color: #355E3B;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        form button:hover {
            background-color: #6F4E37;
        }

        .galeri-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 15px;
            justify-items: center;
            /* biar semua item di tengah */
        }



        .foto-item {
            background: white;
            border-radius: 6px;
            padding: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            text-align: center;
            width: 100px;
            /* supaya sesuai ukuran foto */
            margin: 0 auto;
            /* tengahin */
        }


        .foto-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
            margin-bottom: 8px;
        }


        .foto-item p {
            margin: 8px 0;
            font-size: 12px;
            color: #333;
        }

        .foto-item {
            padding: 6px;
        }


        .hapus-btn {
            display: inline-block;
            padding: 5px 8px;
            background-color: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 11px;
        }

        .hapus-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>

<body>

    <div class="top-actions">
        <a href="../kategori/kategori.php" class="btn">← Kembali ke Kategori</a>
        <h1>Galeri Foto</h1>
    </div>

    <?php if (isset($_SESSION['sukses'])) : ?>
        <div class="alert alert-success"><?= $_SESSION['sukses'];
                                            unset($_SESSION['sukses']); ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])) : ?>
        <div class="alert alert-error"><?= $_SESSION['error'];
                                        unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <input type="file" name="file_foto" required>
        <button type="submit">Unggah Foto</button>
    </form>

    <div class="galeri-grid">
        <?php while ($row = mysqli_fetch_assoc($galeri)) : ?>
            <div class="foto-item">
                <img src="uploads/<?= htmlspecialchars($row['file_foto']) ?>" alt="<?= htmlspecialchars($row['nama_foto']) ?>">
                <p><?= htmlspecialchars($row['nama_foto']) ?></p>
                <a href="hapus_galeri.php?id=<?= $row['id'] ?>" class="hapus-btn" onclick="return confirm('Yakin ingin menghapus foto ini?')">Hapus</a>
            </div>
        <?php endwhile; ?>
    </div>

</body>

</html>