<?php
require 'koleksi.php';
$token = tokenBuku();
$id = (int)($_GET['id'] ?? 0);
$b = $id ? dataSQL("SELECT * FROM buku WHERE id=?", $id)->fetch_assoc() : ['stok'=>1];
if (!$b) exit('Buku tidak ditemukan.');
$error = '';
$kolom = ['judul'=>150,'penulis'=>100,'kategori'=>50,'tahun'=>4,'stok'=>10];
if ($_POST) {
    foreach ($kolom as $nama=>$batas) {
        $b[$nama] = trim($_POST[$nama] ?? '');
        if ($b[$nama]==='' || preg_match_all('/./us',$b[$nama]) > $batas)
            $error = 'Lengkapi semua kolom sesuai batas panjangnya.';
    }
    if (!preg_match('/^[1-9][0-9]{3}$/D',$b['tahun']) || !ctype_digit($b['stok']) || $b['stok']>2147483647)
        $error = 'Masukkan tahun empat digit dan stok berupa bilangan bulat nonnegatif.';
    if (!$error) {
        $args = [$b['judul'],$b['penulis'],$b['kategori'],$b['tahun'],$b['stok']];
        if ($id) {
            $aktif = dataSQL("SELECT COUNT(*) FROM peminjaman WHERE buku_id=? AND status='Dipinjam'", $id)->fetch_row()[0];
            if ($b['stok'] < $aktif) {
                $error = "Stok minimal $aktif karena masih ada buku yang dipinjam.";
            } else {
                $args[] = $id;
                dataSQL("UPDATE buku SET judul=?,penulis=?,kategori=?,tahun=?,stok=? WHERE id=?", ...$args);
            }
        } else {
            dataSQL("INSERT INTO buku(judul,penulis,kategori,tahun,stok) VALUES(?,?,?,?,?)", ...$args);
        }
        if (!$error) {
            $_SESSION['pesan_buku'] = 'Buku '.kode('BK',$id ?: $koneksi->insert_id).' berhasil disimpan.';
            header('Location: buku.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Buku - Perpustakaan Kelas IF–1C</title>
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
          <span class="pengguna"><span class="avatar">RP</span> Rani · Petugas</span>
        </div>
      </div>

      <main class="konten">
<div class="judul-halaman"><h1><?= $id?'Ubah buku '.kode('BK',$id):'Tambah buku' ?></h1>
<a href="buku.php" class="tombol">Kembali ke buku</a></div>
<form method="post" class="kartu" style="max-width:720px">
<div class="kartu-isi">
<input type="hidden" name="token" value="<?= $token ?>">
<p class="muted"><?= $id?'Kode buku tetap sama setelah diedit.':'Kode buku dibuat otomatis saat disimpan.' ?> Stok mencakup eksemplar yang sedang dipinjam.</p>
<?php if ($error): ?><p role="alert" class="info"><?= aman($error) ?></p><?php endif ?>
<?php foreach ($kolom as $nama=>$batas): ?>
<div style="margin-top:16px"><label for="<?= $nama ?>"><?= ucfirst($nama) ?></label>
<input required name="<?= $nama ?>" id="<?= $nama ?>" value="<?= aman($b[$nama]??'') ?>"
<?= $nama==='stok'?'type="number" min="0" max="2147483647"':($nama==='tahun'?'type="number" min="1000" max="9999"':'type="text" maxlength="'.$batas.'"') ?>></div>
<?php endforeach ?>
</div><div class="kartu-kaki"><a href="buku.php" class="tombol">Batal</a>
<button class="tombol tombol-gelap">Simpan buku</button></div></form>
</main></div></div></body></html>
