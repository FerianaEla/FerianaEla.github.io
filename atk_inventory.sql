-- Buat database dan gunakan
CREATE DATABASE IF NOT EXISTS atk_inventory;
USE atk_inventory;

-- Tabel PEMASUKAN dengan stok_awal
CREATE TABLE pemasukan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100),
  stok_awal INT DEFAULT 0,        -- ✅ Ditambahkan
  jumlah_masuk INT,
  harga INT,
  total INT,
  tanggal DATE
);

-- Tabel PENGELUARAN tetap
CREATE TABLE pengeluaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100),
  jumlah INT,
  harga INT,
  total INT,
  tanggal DATE
);
