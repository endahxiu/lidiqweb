<?php
include '../koneksi.php';
header('Content-Type: application/json');

// Ambil ID user dari parameter GET atau POST
$id_user = $_GET['id_user'] ?? $_POST['id_user'] ?? null;

if (!$id_user) {
    echo json_encode(['status' => false, 'message' => 'ID user tidak ditemukan']);
    exit;
}

// Ambil data pemasukan berdasarkan id_user
$query = mysqli_query($koneksi, "
    SELECT p.tanggal, k.nama_kategori, p.jumlah_kg, p.total_harga
    FROM pemasukan p
    JOIN kategori_lidi k ON p.id_kategori = k.id_kategori
    WHERE p.id_user = '$id_user'
    ORDER BY p.tanggal DESC
");

$riwayat = [];
while ($row = mysqli_fetch_assoc($query)) {
    $riwayat[] = [
        'tanggal' => $row['tanggal'],
        'kategori' => $row['nama_kategori'],
        'berat'    => $row['jumlah_kg'],
        'total'    => $row['total_harga']
    ];
}

echo json_encode([
    'status' => true,
    'data' => $riwayat
]);
?>
