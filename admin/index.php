<?php
require '../koneksi.php';

$bulan = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
$dataMasuk = [];
$dataKeluar = [];

for ($i = 1; $i <= 12; $i++) {
  $resMasuk = mysqli_query($koneksi, "SELECT SUM(total_harga) as total FROM pemasukan WHERE MONTH(tanggal) = '$i'");
  $dataMasuk[] = (int)(mysqli_fetch_assoc($resMasuk)['total'] ?? 0);

  $resKeluar = mysqli_query($koneksi, "SELECT SUM(total_harga) as total FROM pengeluaran WHERE MONTH(tanggal) = '$i'");
  $dataKeluar[] = (int)(mysqli_fetch_assoc($resKeluar)['total'] ?? 0);
  
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Kang Lan - Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Dancing+Script&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background-color: #ffffff;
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

    .content {
      margin-left: 220px;
      padding: 20px;
      box-sizing: border-box;
      min-height: 100vh;
    }

    h1 {
      color: #6F4E37;
      margin-top: 0;
      text-align: center;
      font-size: 24px;
    }

    .chart-container {
      background-color: #f9f9f9;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      width: 100%;
      height: 320px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    canvas#grafikBulanan {
      width: 100% !important;
      height: 100% !important;
    }

    .footer {
      text-align: center;
      font-size: 14px;
      color: #355E3B;
      opacity: 0.85;
      margin-top: 80px;
      line-height: 1.4;
    }

    .footer p {
      margin: 4px 0;
    }

    .footer .mimpi {
      font-family: 'Dancing Script', cursive;
      font-size: 18px;
      font-weight: bold;
    }

    .footer .tim {
      font-family: 'Poppins', sans-serif;
      font-weight: bold;
    }
  </style>
</head>

<body>

  <div class="sidebar">
    <h2>Menu</h2>
    <a href="index.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
    <a href="kategori/kategori.php"><i class="fas fa-seedling"></i> Kategori</a>
    <a href="pemasukan/pemasukan.php"><i class="fas fa-plus-circle"></i> Pemasukan</a>
    <a href="pengeluaran/pengeluaran.php"><i class="fas fa-minus-circle"></i> Pengeluaran</a>
    <a href="perhitungan/perhitungan.php"><i class="fas fa-chart-line"></i> Perhitungan</a>
    <a href="rekap/rekap.php"><i class="fas fa-file-alt"></i> Rekap</a>
    <a href="user/user.php"><i class="fas fa-file-alt"></i>Data Pengguna</a>
  </div>

  <div class="content">
    <h1>Selamat datang, Kang Lan!</h1>

    <div class="chart-container">
      <canvas id="grafikBulanan"></canvas>
    </div>

    <div class="footer">
      <p class="mimpi">"Karena setiap lidi punya mimpi"</p>
      <p class="tim">Dibuat dengan penuh cinta oleh tim Lidi'Q</p>
    </div>
  </div>

  <script>
    const ctx = document.getElementById('grafikBulanan').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: <?= json_encode($bulan); ?>,
        datasets: [{
            label: 'Pemasukan',
            data: <?= json_encode($dataMasuk); ?>,
            backgroundColor: 'rgba(53, 94, 59, 0.6)',
            borderColor: '#355E3B',
            borderWidth: 1
          },
          {
            label: 'Pengeluaran',
            data: <?= json_encode($dataKeluar); ?>,
            backgroundColor: 'rgba(111, 78, 55, 0.6)',
            borderColor: '#6F4E37',
            borderWidth: 1
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'top',
          },
          title: {
            display: true,
            text: 'Grafik Pemasukan & Pengeluaran Bulanan'
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: function(value) {
                return 'Rp' + value.toLocaleString('id-ID');
              }
            }
          }
        }
      }
    });
  </script>

</body>

</html>