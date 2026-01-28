<?php
require '../koneksi.php';
require_once '../vendor/autoload.php'; // jika pakai Composer
use Dompdf\Dompdf;

// Ambil data pemasukan dan pengeluaran
$pemasukan = mysqli_query($koneksi, "SELECT tanggal, jumlah_kg, total_harga FROM pemasukan ORDER BY tanggal DESC");
$pengeluaran = mysqli_query($koneksi, "SELECT tanggal, keterangan, jumlah_pengeluaran FROM pengeluaran ORDER BY tanggal DESC");

// Mulai HTML
$html = '<h2 style="text-align:center;">Rekap Keuangan Kang Lan</h2>';

$html .= '<h3>Pemasukan</h3>';
$html .= '<table border="1" cellpadding="6" cellspacing="0" width="100%">
<thead>
<tr>
    <th>Tanggal</th>
    <th>Berat (kg)</th>
    <th>Total Harga (Rp)</th>
</tr>
</thead><tbody>';

while ($row = mysqli_fetch_assoc($pemasukan)) {
    $html .= '<tr>
        <td>' . $row['tanggal'] . '</td>
        <td>' . $row['jumlah_kg'] . '</td>
        <td>Rp' . number_format($row['total_harga'], 0, ',', '.') . '</td>
    </tr>';
}
$html .= '</tbody></table>';

$html .= '<h3 style="margin-top:30px;">Pengeluaran</h3>';
$html .= '<table border="1" cellpadding="6" cellspacing="0" width="100%">
<thead>
<tr>
    <th>Tanggal</th>
    <th>Keterangan</th>
    <th>Jumlah Pengeluaran (Rp)</th>
</tr>
</thead><tbody>';

while ($row = mysqli_fetch_assoc($pengeluaran)) {
    $html .= '<tr>
        <td>' . $row['tanggal'] . '</td>
        <td>' . htmlspecialchars($row['keterangan']) . '</td>
        <td>Rp' . number_format($row['jumlah_pengeluaran'], 0, ',', '.') . '</td>
    </tr>';
}
$html .= '</tbody></table>';

// Render PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('rekap_keuangan.pdf', ['Attachment' => false]);
exit;
