<?php
include '../koneksi.php';
header('Content-Type: application/json');

$query = mysqli_query($koneksi, "SELECT id_user, nama, no_hp FROM user ORDER BY id_user DESC");

$data = [];
while ($row = mysqli_fetch_assoc($query)) {
    $data[] = [
        'id_user' => $row['id_user'],
        'nama'    => $row['nama'],
        'no_hp'   => $row['no_hp']
    ];
}

echo json_encode([
    'status' => true,
    'data'   => $data
]);
?>
