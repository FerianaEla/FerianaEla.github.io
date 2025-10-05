<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-image: url('images/background.jpeg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      position: relative;
      min-height: 100vh;
      margin: 0;
    }
    body::before {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(3, 3, 3, 0.4);
      z-index: 0;
    }
    .container {
      position: relative;
      z-index: 1;
      background: rgba(255, 255, 255, 0.6);
      padding: 20px;
      border-radius: 12px;
      margin-top: 30px;
      box-shadow: 0 0 10px rgba(255, 255, 255, 0.2);
    }
    h3, th, td {
      color: #333;
    }
    .card-metric {
      border-radius: 12px;
      padding: 15px;
    }
  </style>
</head>
<body>

<?php
include 'koneksi.php';

// Data barang keluar terbanyak
$qMax = mysqli_query($conn, "SELECT nama, SUM(jumlah) AS total FROM pengeluaran GROUP BY nama ORDER BY total DESC LIMIT 1");
$terbanyak = mysqli_fetch_assoc($qMax);

// Data barang keluar tersedikit
$qMin = mysqli_query($conn, "SELECT nama, SUM(jumlah) AS total FROM pengeluaran GROUP BY nama HAVING total > 0 ORDER BY total ASC LIMIT 1");
$terendah = mysqli_fetch_assoc($qMin);

// Data untuk grafik
$grafikLabels = [
  $terbanyak['nama'] ?? 'Tertinggi',
  $terendah['nama'] ?? 'Terendah'
];
$grafikData = [
  $terbanyak['total'] ?? 0,
  $terendah['total'] ?? 0
];

// Ambil filter bulan dari GET, default ke bulan ini jika kosong
$filterBulan = isset($_GET['bulan']) ? $_GET['bulan'] : '';

$whereBulan = '';
if ($filterBulan) {
  list($tahun, $bulan) = explode('-', $filterBulan);
  $whereBulan = "WHERE MONTH(p.tanggal) = $bulan AND YEAR(p.tanggal) = $tahun";
}

// Data stok barang
$queryStok = "
  SELECT 
    p.nama,
    MAX(p.stok_awal) AS stok_awal,
    SUM(p.jumlah_masuk) AS total_masuk,
    IFNULL((
      SELECT SUM(k.jumlah)
      FROM pengeluaran k
      WHERE k.nama = p.nama
      " . ($filterBulan ? "AND MONTH(k.tanggal) = $bulan AND YEAR(k.tanggal) = $tahun" : "") . "
    ), 0) AS total_keluar,
    MAX(p.stok_awal) + SUM(p.jumlah_masuk) - IFNULL((
      SELECT SUM(k.jumlah)
      FROM pengeluaran k
      WHERE k.nama = p.nama
      " . ($filterBulan ? "AND MONTH(k.tanggal) = $bulan AND YEAR(k.tanggal) = $tahun" : "") . "
    ), 0) AS stok_sisa,
    ROUND((MAX(p.stok_awal) + SUM(p.jumlah_masuk) - IFNULL((
      SELECT SUM(k.jumlah)
      FROM pengeluaran k
      WHERE k.nama = p.nama
      " . ($filterBulan ? "AND MONTH(k.tanggal) = $bulan AND YEAR(k.tanggal) = $tahun" : "") . "
    ), 0)) / (MAX(p.stok_awal) + SUM(p.jumlah_masuk)) * 100, 2) AS persentase_sisa
  FROM pemasukan p
  " . $whereBulan . "
  GROUP BY p.nama
  HAVING stok_sisa >= 0
  ORDER BY stok_sisa ASC
";

$stokResult = mysqli_query($conn, $queryStok);

// Ambil daftar bulan unik dari pemasukan
$bulanResult = mysqli_query($conn, "
  SELECT DISTINCT DATE_FORMAT(tanggal, '%Y-%m') AS ym, DATE_FORMAT(tanggal, '%M %Y') AS label
  FROM pemasukan
  ORDER BY ym DESC
");
?>

<div class="container">
<h3><i class="bi bi-layout-text-window-reverse me-2 text-primary"></i>Dashboard</h3>
  <div class="row mt-4">
    <div class="col-md-6">
      <div class="card-metric text-bg-danger mb-3">
        <div class="card-header">
          <i class="bi bi-bar-chart-line-fill me-2"></i><strong style="font-size: 1.25rem;">Pengeluaran Barang Tertinggi</strong>
        </div>
        <div class="card-body">
          <h5><?= htmlspecialchars($terbanyak['nama'] ?? '-') ?></h5>
          <p><?= number_format($terbanyak['total'] ?? 0) ?> buah</p>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card-metric text-bg-warning mb-3">
        <div class="card-header">
          <i class="bi bi-graph-down-arrow me-2"></i><strong style="font-size: 1.25rem;">Pengeluaran Barang Terendah</strong>
        </div>
        <div class="card-body">
          <h5><?= htmlspecialchars($terendah['nama'] ?? '-') ?></h5>
          <p><?= number_format($terendah['total'] ?? 0) ?> buah</p>
        </div>
      </div>
    </div>
  </div>

  <div class="card mt-4">
    <div class="card-body">
      <h5 class="card-title">Grafik Perbandingan</h5>
      <canvas id="grafikBarang" height="100"></canvas>
    </div>
  </div>

  <h3 class="mt-5">
    <i class="bi bi-clipboard-data me-2 text-success"></i>Data Stok Barang Terkini
  </h3>
  <div class="row mb-3">
    <div class="col-md-3 ms-auto">
      <label class="form-label fw-bold mb-1" style="font-size:0.95rem;">
        <i class="bi bi-calendar3 me-1"></i>Filter Bulan
      </label>
      <select id="filterBulan" class="form-select form-select-sm">
        <option value="">Semua Bulan</option>
        <?php mysqli_data_seek($bulanResult, 0); while($b = mysqli_fetch_assoc($bulanResult)): ?>
          <option value="<?= $b['ym'] ?>" <?= ($filterBulan == $b['ym'] ? 'selected' : '') ?>>
            <?= $b['label'] ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>
  </div>

  <div class="input-group mb-3">
    <span class="input-group-text"><i class="bi bi-search"></i></span>
    <input type="text" id="searchInput" class="form-control" placeholder="Cari nama barang...">
  </div>
  <table class="table table-bordered table-striped mt-3 text-center">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Nama Barang</th>
        <th>Stok Awal</th>
        <th>Total Masuk</th>
        <th>Total Keluar</th>
        <th>Sisa Stok</th>
        <th>Keterangan</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      $no = 1;
      while ($row = mysqli_fetch_assoc($stokResult)) :
        $persen = $row['persentase_sisa'];
        if ($persen < 20) {
          $warna = 'text-danger';
        } elseif ($persen <= 50) {
          $warna = 'text-warning';
        } else {
          $warna = 'text-success';
        }
      ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= $row['stok_awal'] ?></td>
        <td><?= $row['total_masuk'] ?></td>
        <td><?= $row['total_keluar'] ?></td>
        <td><?= $row['stok_sisa'] ?></td>
        <td class="fw-bold <?= $warna ?>"><?= $persen ?>%</td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('grafikBarang').getContext('2d');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: <?= json_encode($grafikLabels) ?>,
    datasets: [{
      label: 'Jumlah Barang Keluar',
      data: <?= json_encode($grafikData) ?>,
      backgroundColor: ['#dc3545', '#ffc107'],
      borderColor: ['#b02a37', '#d39e00'],
      borderWidth: 1
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { display: false },
      tooltip: {
        callbacks: {
          label: function(context) {
            return context.parsed.y + ' buah';
          }
        }
      }
    },
    scales: {
      y: {
        beginAtZero: true,
        stepSize: 1
      }
    }
  }
});
</script>

<script>
document.getElementById('searchInput').addEventListener('keyup', function () {
  let keyword = this.value.toLowerCase();
  let rows = document.querySelectorAll('table tbody tr');
  rows.forEach(function (row) {
    let text = row.innerText.toLowerCase();
    row.style.display = text.includes(keyword) ? '' : 'none';
  });
});

document.getElementById('filterBulan').addEventListener('change', function() {
  const bulan = this.value;
  let url = "?page=beranda";
  if(bulan) url += "&bulan=" + bulan;
  window.location.href = url;
});
</script>
</body>
</html>
