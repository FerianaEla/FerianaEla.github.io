<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Pengeluaran Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
  body {
    background-image: url('images/background.jpeg'); /* ganti sesuai path */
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
    background: rgba(3, 3, 3, 0.4); /* semi-transparan hitam agar teks terlihat */
    z-index: 0;
  }

  .container {
    position: relative;
    z-index: 1;
    background: rgba(255, 255, 255, 0.8);
    padding: 20px;
    border-radius: 12px;
    margin-top: 30px;
    box-shadow: 0 0 10px rgba(255, 255, 255, 0.2);
  }

  h3, label, th, td {
    color: #333;
  }

  h3 {
    margin-top: 20px; /* tambahkan jarak di sini */
  }

  .btn {
    font-weight: bold;
  }

  /* Animasi bounce */
  @keyframes bounce {
    0%   { transform: scale(1);}
    30%  { transform: scale(1.25);}
    50%  { transform: scale(0.9);}
    70%  { transform: scale(1.15);}
    100% { transform: scale(1);}
  }
  .input-group:focus-within .input-group-text i {
    animation: bounce 0.7s;
    color: #0dcaf0;
  }
  .input-group-text i {
    transition: color 0.2s;
  }
</style>
</head>
<body>

<?php
include 'koneksi.php';
if (isset($_GET['aksi']) && $_GET['aksi'] == 'tambah') {
?>
  <h3>Tambah Pengeluaran Barang</h3>
  <form action="proses/tambah_pengeluaran.php" method="post">
    <div class="mb-2">
      <label class="form-label">Nama Barang</label>
      <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="mb-2">
      <label class="form-label">Jumlah Keluar</label>
      <input type="number" name="jumlah" class="form-control" required>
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
      <a href="index.php?page=pengeluaran" class="btn btn-secondary shadow-sm rounded">
        <i class="bi bi-box-arrow-left me-1"></i> Kembali
      </a>
    </div>

  </form>
<?php
  return;
}

if (isset($_GET['aksi']) && $_GET['aksi'] == 'edit' && isset($_GET['id'])) {
  $id = $_GET['id'];
  $edit = mysqli_query($conn, "SELECT * FROM pengeluaran WHERE id='$id'");
  $data = mysqli_fetch_assoc($edit);
  ?>

  <h3>Edit Pengeluaran Barang</h3>
  <form action="proses/edit_pengeluaran.php" method="post">
  <input type="hidden" name="id" value="<?= $data['id'] ?>">
  <div class="mb-2">
    <label class="form-label">Nama Barang</label>
    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']) ?>" required>
  </div>
  <div class="mb-2">
    <label class="form-label">Jumlah Keluar</label>
    <input type="number" name="jumlah" class="form-control" value="<?= $data['jumlah'] ?>" required>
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
    <a href="index.php?page=pengeluaran" class="btn btn-secondary shadow-sm rounded">
      <i class="bi bi-box-arrow-left me-1"></i> Kembali
    </a>
  </div>

</form>
  <?php
  return;
}


$result = mysqli_query($conn, "SELECT * FROM pengeluaran");
$jumlah_data = mysqli_num_rows($result);
?>
<h3 class="underline-title">
  <i class="bi bi-arrow-up-circle-fill text-danger me-2 fs-3 bounce icon-title"></i>
  Data Pengeluaran Barang
</h3>
<a href="index.php?page=pengeluaran&aksi=tambah" class="btn btn-primary mb-3">
  <i class="bi bi-plus-circle-fill me-1"></i> Tambah
</a>
<div class="input-group mb-3">
  <span class="input-group-text"><i class="bi bi-search"></i></span>
  <input type="text" id="searchInput" class="form-control" placeholder="Cari nama barang atau tanggal...">
</div>
<span class="badge bg-primary mb-2">
  Total Data : <?= $jumlah_data ?>
</span>
<table class="table table-bordered">
  <thead class="text-center">
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>Jumlah</th>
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
      <td><?= $row['jumlah'] ?></td>
      <td>Rp. <?= number_format($row['harga'], 0, ',', '.') ?></td>
      <td>Rp. <?= number_format($row['total'], 0, ',', '.') ?></td>
      <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
      <td class="text-center">
        <div class="d-inline-flex gap-2">
        <a href="index.php?page=pengeluaran&aksi=edit&id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Edit</a>
        <a href="proses/hapus_pengeluaran.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</a>
      </div>
    </td>
    </tr>
    <?php endwhile; ?>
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
  </tbody>
</table>
