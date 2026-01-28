<?php
header('Content-Type: application/json');
require '../koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM kategori_lidi");
$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode([
    'status' => 'success',
    'data' => $data
]);
