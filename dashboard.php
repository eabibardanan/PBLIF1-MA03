<?php
require 'koleksi.php';
$laporan = false;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Perpustakaan Kelas IF–1C</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="layout">

    <aside class="sidebar">
      <a href="dashboard.php" class="logo">
        <span class="ikon">▤</span>
        <span><strong>Perpustakaan</strong><small>KELAS IF–1C</small></span>
      </a>

      <p class="judul-menu">Ruang petugas</p>
      <nav>
        <a href="dashboard.php" class="aktif">Dashboard</a>
        <a href="buku.php">Buku</a>
        <a href="anggota.php">Anggota</a>
        <a href="peminjaman.php">Peminjaman</a>
        <a href="pengembalian.php">Pengembalian</a>
        <a href="laporan.php">Laporan</a>
        <a href="login.php" class="tombol"><b>Keluar</b></a>
      </nav>

      <div class="kotak-peran">
        <strong>Petugas perpustakaan</strong>
        Kelola buku, anggota, transaksi, dan laporan kelas.
      </div>

      <p class="semester">Semester ganjil 2026/2027</p>
    </aside>

    <div class="utama">

      <div class="topbar">
        <span class="muted">Ruang petugas / Dashboard</span>
        <div class="kanan">
          <span class="muted"><?= tgl(date('Y-m-d')) ?></span>
          <span class="pengguna"><span class="avatar">AP</span> Abib · Petugas</span>
        </div>
      </div>

      <main class="konten">

        <div class="judul-halaman">
          <div>
            <h1>Dashboard petugas</h1>
            <p class="muted">Ringkasan koleksi dan aktivitas peminjaman perpustakaan kelas IF–1C.</p>
          </div>
          <a href="peminjaman.php" class="tombol tombol-gelap">+ Catat peminjaman</a>
        </div>
<?php require 'rekap.php'; ?>
</main></div></div></body></html>
