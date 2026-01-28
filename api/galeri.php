<?php
include '../koneksi.php';

$query = "SELECT * FROM galeri_foto ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $row['file_gambar'] = 'http://127.0.0.1/lidiq/images/' . $row['file_gambar']; // Ganti IP jika perlu
    $data[] = $row;
}

echo json_encode([
    'status' => true,
    'message' => 'Data galeri berhasil diambil',
    'data' => $data
]);
?>
