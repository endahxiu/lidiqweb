<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require '../koneksi.php';

$halamanAktif = 'pengeluaran';

// Ambil data user dan kategori
$users = mysqli_query($koneksi, "SELECT * FROM user");
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori_lidi");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_user = isset($_POST['id_user']) ? (int)$_POST['id_user'] : 0;
    $id_kategori = isset($_POST['id_kategori']) ? (int)$_POST['id_kategori'] : 0;
    $jumlah_kg = isset($_POST['jumlah_kg']) ? floatval($_POST['jumlah_kg']) : 0;
    $jenis_pengeluaran = 'Pembayaran ke User';
    $tanggal = date('Y-m-d');

    $query = "SELECT harga_perkilo FROM kategori_lidi WHERE id_kategori = $id_kategori";
    $result = mysqli_query($koneksi, $query);
    $row = mysqli_fetch_assoc($result);
    $harga_perkilo = isset($row['harga_perkilo']) ? $row['harga_perkilo'] : 0;

    $total_harga = $jumlah_kg * $harga_perkilo;
    $id_user_sql = $id_user > 0 ? $id_user : "NULL";

    $query_insert = "INSERT INTO pengeluaran 
        (id_user, id_kategori, jumlah_kg, jenis_pengeluaran, tanggal, total_harga)
        VALUES ($id_user_sql, '$id_kategori', '$jumlah_kg', '$jenis_pengeluaran', '$tanggal', '$total_harga')";

    if (mysqli_query($koneksi, $query_insert)) {
        $last_id = mysqli_insert_id($koneksi);
        $_SESSION['sukses'] = "Pengeluaran user berhasil disimpan.";
        header("Location: lihat_bayaruser.php?id=$last_id");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pembayaran ke User - Kang Lan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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

        .container {
            margin-left: 220px;
            padding: 30px;
            max-width: 600px;
        }

        h2 {
            text-align: center;
            color: #355E3B;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        select,
        input[type="number"] {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .total-box {
            margin-top: 15px;
            font-weight: bold;
            color: #6F4E37;
        }

        button,
        .btn-lihat {
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #355E3B;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.2s ease-in-out;
        }

        .btn-lihat i {
            margin-right: 6px;
        }

        .btn-lihat:hover {
            background-color: #6F4E37;
        }


        .alert {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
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

    <div class="container">
        <h2>Bayar ke User</h2>

        <a href="lihat_bayaruser.php" class="btn-lihat">
            <i class="fas fa-eye"></i> Lihat Riwayat Bayar User
        </a>


        <?php if (isset($_SESSION['sukses'])): ?>
            <div class="alert"><?= $_SESSION['sukses'];
                                unset($_SESSION['sukses']); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="id_user">Pilih User</label>
            <select name="id_user" id="id_user" required>
                <option value="">-- Pilih User --</option>
                <option value="0">Anonim</option>
                <?php while ($u = mysqli_fetch_assoc($users)): ?>
                    <?php if (!empty($u['nama'])): ?>
                        <option value="<?= $u['id_user'] ?>"><?= htmlspecialchars($u['nama']) ?></option>
                    <?php endif; ?>
                <?php endwhile; ?>
            </select>

            <label for="id_kategori">Kategori Lidi</label>
            <select name="id_kategori" id="id_kategori" required onchange="updateHarga()">
                <option value="">-- Pilih Kategori --</option>
                <?php
                mysqli_data_seek($kategori, 0);
                while ($k = mysqli_fetch_assoc($kategori)):
                    $harga = is_numeric($k['harga_perkilo']) ? $k['harga_perkilo'] : 0;
                ?>
                    <option value="<?= $k['id_kategori'] ?>" data-harga="<?= $harga ?>">
                        <?= htmlspecialchars($k['nama_kategori']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="jumlah_kg">Jumlah (kg)</label>
            <input type="number" name="jumlah_kg" id="jumlah_kg" required oninput="updateHarga()">

            <div class="total-box">Total Harga: <span id="total_display">Rp0</span></div>

            <button type="submit">Simpan</button>
            <button type="button" onclick="window.location.href='pengeluaran.php'">Kembali</button>
        </form>
    </div>

    <script>
        function updateHarga() {
            const kategori = document.getElementById("id_kategori");
            const selected = kategori.options[kategori.selectedIndex];
            const harga = parseFloat(selected.getAttribute("data-harga")) || 0;
            const jumlah = parseFloat(document.getElementById("jumlah_kg").value) || 0;
            const total = harga * jumlah;
            document.getElementById("total_display").innerText = "Rp" + total.toLocaleString("id-ID");
        }
    </script>

</body>

</html>