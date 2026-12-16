<?php
require 'koleksi.php';
$petugas = false;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Katalog Buku - Perpustakaan Kelas IF–1C</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="layout">

    <aside class="sidebar">
      <a href="katalog.php" class="logo">
        <span class="ikon">▤</span>
        <span><strong>Perpustakaan</strong><small>KELAS IF–1C</small></span>
      </a>

      <p class="judul-menu">Akses anggota</p>
      <nav>
        <a href="katalog.php" class="aktif">Katalog buku</a>
      </nav>

      <div class="kotak-peran">
        <strong>Anggota / Mahasiswa</strong>
        Lihat informasi dan ketersediaan buku. Pengajuan pinjam melalui petugas.
      </div>

      <p class="semester">Semester ganjil 2026/2027</p>
    </aside>

    <div class="utama">

      <div class="topbar">
        <span class="muted">Perpustakaan kelas / Katalog buku</span>
        <div class="kanan">
          <span class="muted"><?= tgl(date('Y-m-d')) ?></span>
          <span class="pengguna"><span class="avatar">DS</span> Daniel Siagian</span>
          <a href="daftar.php" class="tombol"><b>Keluar</b></a>
        </div>
      </div>

      <main class="konten">

        <div class="judul-halaman">
          <div>
            <h1>Katalog buku</h1>
            <p class="muted">Temukan bacaan dan periksa ketersediaan buku perpustakaan kelas.</p>
          </div>
        </div>

        <div class="info">
          <span>▤</span>
          <div>
            <strong>Akses anggota · Informasi dan ketersediaan buku</strong>
            <span class="muted">Katalog bersifat hanya-baca. Untuk meminjam atau mengembalikan buku, silakan hubungi petugas perpustakaan kelas.</span>
          </div>
        </div>
<?php require 'daftar-buku.php'; ?>
</main></div></div></body></html>
