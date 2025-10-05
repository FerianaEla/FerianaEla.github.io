<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Pemasukan Barang</title>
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
      background: rgba(255, 255, 255, 0.7); /* lebih transparan & satu blok */
      padding: 24px 18px;
      border-radius: 18px;
      margin-top: 30px;
      box-shadow: 0 0 18px rgba(0,0,0,0.08);
    }

    /* Tabel dan cell transparan, hanya container yang putih */
    .table, .table th, .table td {
      background: transparent !important;
    }

    h3, label, th, td {
      color: #333;
    }

    .btn {
      font-weight: bold;
    }
  </style>
</head>
<body>
<div class="container">
  <?php
  include 'koneksi.php';

  if (isset($_GET['aksi']) && $_GET['aksi'] == 'tambah') {
  ?>
    <h3>Tambah Pemasukan Barang</h3>
    <form action="proses/tambah_pemasukan.php" method="post">
      <div class="mb-2">
        <label class="form-label">Nama Barang</label>
        <input type="text" name="nama" class="form-control" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Stok Awal</label>
        <input type="number" name="stok_awal" class="form-control" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Jumlah Masuk</label>
        <input type="number" name="jumlah_masuk" class="form-control" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Harga per Barang</label>
        <input type="number" name="harga" class="form-control" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" required>
      </div>
      <div class="d-flex gap-2 mt-3">
        <button type="submit" class="btn btn-success shadow-sm rounded">
          <i class="bi bi-file-earmark-plus-fill me-1"></i> Simpan
        </button>
        <a href="index.php?page=pemasukan" class="btn btn-secondary shadow-sm rounded">
          <i class="bi bi-box-arrow-left me-1"></i> Kembali
        </a>
      </div>


    </form>
  <?php 
  return; }

  if (isset($_GET['aksi']) && $_GET['aksi'] == 'edit' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $edit = mysqli_query($conn, "SELECT * FROM pemasukan WHERE id='$id'");
    $data = mysqli_fetch_assoc($edit);
  ?>
    <h3>Edit Pemasukan Barang</h3>
    <form action="proses/edit_pemasukan.php" method="post">
      <input type="hidden" name="id" value="<?= $data['id'] ?>">
      <div class="mb-2">
        <label class="form-label">Nama Barang</label>
        <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Stok Awal</label>
        <input type="number" name="stok_awal" class="form-control" value="<?= $data['stok_awal'] ?>" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Jumlah Masuk</label>
        <input type="number" name="jumlah_masuk" class="form-control" value="<?= $data['jumlah_masuk'] ?>" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Harga per Barang</label>
        <input type="number" name="harga" class="form-control" value="<?= $data['harga'] ?>" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal'] ?>" required>
      </div>
      <div class="d-flex gap-2 mt-3">
        <button type="submit" class="btn btn-warning text-white shadow-sm rounded">
          <i class="bi bi-arrow-clockwise me-1"></i> Update
        </button>
        <a href="index.php?page=pemasukan" class="btn btn-secondary shadow-sm rounded">
          <i class="bi bi-box-arrow-left me-1"></i> Kembali
        </a>
</div>


    </form>
  <?php return; }

  $result = mysqli_query($conn, "SELECT * FROM pemasukan");
  $jumlah_data = mysqli_num_rows($result);
  ?>

  <h3>
    <i class="bi bi-arrow-down-circle-fill text-success me-2 fs-3"></i>
    Data Pemasukan Barang
  </h3>
  <a href="index.php?page=pemasukan&aksi=tambah" class="btn btn-primary mb-3">
    <i class="bi bi-plus-circle-fill me-1"></i> Tambah
  </a>

  <div class="input-group mb-3">
    <span class="input-group-text"><i class="bi bi-search"></i></span>
    <input type="text" id="searchInput" class="form-control" placeholder="Cari nama barang atau tanggal...">
  </div>
  <span class="badge bg-primary mb-2">Total Data : <?= $jumlah_data ?></span>

  <table class="table table-bordered">
    <thead class="text-center">
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Stok Awal</th>
        <th>Jumlah Masuk</th>
        <th>Harga</th>
        <th>Total</th>
        <th>Tanggal</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no=1; while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td class="text-center"><?= $no++ ?></td>
          <td><?= $row['nama'] ?></td>
          <td><?= $row['stok_awal'] ?></td>
          <td><?= $row['jumlah_masuk'] ?></td>
          <td>Rp. <?= number_format($row['harga'], 0, ',', '.') ?></td>
          <td>Rp. <?= number_format($row['total'], 0, ',', '.') ?></td>
          <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
          <td class="text-center">
            <div class="d-inline-flex gap-2">
              <a href="index.php?page=pemasukan&aksi=edit&id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Edit</a>
              <a href="proses/hapus_pemasukan.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</a>
            </div>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<script>
  document.getElementById('searchInput').addEventListener('keyup', function () {
    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll('table tbody tr');
    rows.forEach(function (row) {
      let text = row.innerText.toLowerCase();
      row.style.display = text.includes(keyword) ? '' : 'none';
    });
  });
</script>
</body>
</html>
