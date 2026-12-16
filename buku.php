<?php
require 'koleksi.php';
/** @var mysqli $koneksi */
$token = tokenBuku();
if (isset($_POST['hapus'])) {
    dataSQL("DELETE FROM buku WHERE id=? AND NOT EXISTS
        (SELECT 1 FROM peminjaman WHERE buku_id=buku.id)", (int)$_POST['hapus']);
    $_SESSION['pesan_buku'] = $koneksi->affected_rows
        ? 'Buku dihapus.' : 'Buku tidak ditemukan atau memiliki riwayat peminjaman.';
    header('Location: buku.php');
    exit;
}
$pesan = $_SESSION['pesan_buku'] ?? '';
unset($_SESSION['pesan_buku']);
$petugas = true;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buku - Perpustakaan Kelas IF–1C</title>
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
        <a href="dashboard.php">Dashboard</a>
        <a href="buku.php" class="aktif">Buku</a>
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
        <span class="muted">Ruang petugas / Buku</span>
        <div class="kanan">
          <span class="muted"><?= tgl(date('Y-m-d')) ?></span>
          <span class="pengguna"><span class="avatar">AP</span> Abib · Petugas</span>
        </div>
      </div>

      <main class="konten">

        <div class="judul-halaman">
          <div>
            <h1>Buku</h1>
            <p class="muted">Kelola informasi, kategori, dan jumlah stok koleksi perpustakaan.</p>
          </div>
          <a href="buku-form.php" class="tombol tombol-gelap">+ Tambah buku</a>
        </div>
<?php if ($pesan): ?><p class="info"><?= aman($pesan) ?></p><?php endif ?>
<?php require 'daftar-buku.php'; ?>
</main></div></div></body></html>
