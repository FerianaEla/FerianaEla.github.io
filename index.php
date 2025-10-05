<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>ATK Inventory</title>
  <link rel="icon" href="images/logo.jpg" type="image/jpg">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    body, .container, .navbar, .nav-link, .navbar-brand, .btn, .form-control {
      font-family: 'Inter', Arial, sans-serif !important;
    }

    body {
      padding-top: 80px; /* Tambahkan padding agar konten tidak ketutup navbar */
    }

    .navbar {
      background-color: #222; /* ✅ Navbar hitam pekat */
      box-shadow: 0 2px 5px rgba(0,0,0,0.1); /* Opsional: beri bayangan */
    }

    .navbar .navbar-brand { 
      color: #222 !important; 
      font-size: 2rem !important;
    }

    .navbar .nav-link, .navbar .btn-outline-dark { 
      color: #222 !important; 
      font-size: 16px !important; 
    }

    .navbar .nav-link:hover, .navbar .nav-link:focus {
      color: rgb(13, 77, 253) !important;
      background-color: #e9ecef !important;
      border-radius: 4px;
    }

    .container {
      padding-top: 1px !important;
      padding-bottom: 1px !important;
    }

    .dashboard-box {
      border-radius: 10px;
      background: rgba(255, 255, 255, 0.6);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
      padding: 32px 24px;
      margin-bottom: 32px;
      backdrop-filter: blur(5px);
      -webkit-backdrop-filter: blur(5px);
    }

    .card-metric {
      border-radius: 10px;
      color: #fff;
      padding: 12px 24px 20px;
      margin-bottom: 16px;
      transition: 
        box-shadow 0.3s cubic-bezier(.4,2,.6,1), 
        transform 0.3s cubic-bezier(.4,2,.6,1);
    }

    .card-metric h5 {
      margin-top: 10px;
    }

    .card-metric:hover {
      box-shadow: 0 8px 32px rgba(0,0,0,0.25), 0 1.5px 6px rgba(0,0,0,0.12);
      transform: translateY(-8px) scale(1.04);
      z-index: 2;
    }

    .card-metric.green { background: #198754; }
    .card-metric.red { background: #dc3545; }
    .card-metric.blue { background: #0dcaf0; color: #222; 
    }

    .table tbody tr:hover {
      background: #f1f3f4;
      cursor: pointer;
    }
  </style>
</head>
<body>

<!-- ✅ Fixed-top Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="images/logo.jpg" alt="Logo" width="40" height="40"
        class="me-2 rounded-circle border border-dark"
        style="background: white; padding: 3px;">
      <span class="fw-semibold fs-4 text-dark">ATK Inventory</span>
    </a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="index.php?page=beranda">
            <i class="bi bi-house-door-fill me-1"></i> Beranda
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php?page=pemasukan">
            <i class="bi bi-cash-coin me-1"></i> Pemasukan
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php?page=pengeluaran">
            <i class="bi bi-cart-dash me-1"></i> Pengeluaran
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout.php" onclick="return confirm('Yakin ingin logout?')">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- ✅ Konten -->
<div class="container mt-4">
  <?php
    $page = $_GET['page'] ?? 'beranda';
    include "pages/$page.php";
  ?>
</div>

</body>
</html>
