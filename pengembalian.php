<?php
include 'koneksi.php';

$pesan = '';


if (isset($_GET['pesan'])) {
  if ($_GET['pesan'] == 'tambah') $pesan = "Peminjaman baru berhasil dicatat.";
  if ($_GET['pesan'] == 'ubah')   $pesan = "Data peminjaman berhasil diubah.";
}

if (isset($_GET['kembalikan'])) {
  $id = (int) $_GET['kembalikan'];
  mysqli_query($koneksi, "UPDATE peminjaman
                          SET status = 'Dikembalikan', tgl_kembali = CURDATE()
                          WHERE id = $id AND status = 'Dipinjam'");
  $pesan = "Pengembalian " . kode('PJ', $id) . " berhasil dicatat. Stok buku bertambah 1.";
}


if (isset($_GET['hapus'])) {
  $id = (int) $_GET['hapus'];
  mysqli_query($koneksi, "DELETE FROM peminjaman WHERE id = $id");
  $pesan = "Transaksi " . kode('PJ', $id) . " berhasil dihapus.";
}

$tab  = $_GET['tab'] ?? 'aktif';
$cari = bersih($_GET['cari'] ?? '');

$syarat = "(anggota.nama LIKE '%$cari%' OR buku.judul LIKE '%$cari%')";
if ($tab == 'aktif')   $syarat .= " AND peminjaman.status = 'Dipinjam'";
if ($tab == 'kembali') $syarat .= " AND peminjaman.status = 'Dikembalikan'";


$daftar = mysqli_query($koneksi, "
  SELECT peminjaman.*, anggota.nama, buku.judul
  FROM peminjaman
  LEFT JOIN anggota ON anggota.id = peminjaman.anggota_id
  LEFT JOIN buku    ON buku.id    = peminjaman.buku_id
  WHERE $syarat
  ORDER BY peminjaman.id DESC
");
$total = mysqli_num_rows($daftar);

function hitung($sql) {
  global $koneksi;
  return mysqli_fetch_row(mysqli_query($koneksi, $sql))[0];
}
$jml_aktif   = hitung("SELECT COUNT(*) FROM peminjaman WHERE status = 'Dipinjam'");
$jml_kembali = hitung("SELECT COUNT(*) FROM peminjaman WHERE status = 'Dikembalikan'");
$jml_semua   = $jml_aktif + $jml_kembali;

$hari_ini = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pengembalian - Perpustakaan Kelas IF–1C</title>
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
        <a href="buku.php">Buku</a>
        <a href="anggota.php">Anggota</a>
        <a href="peminjaman.php">Peminjaman</a>
        <a href="pengembalian.php" class="aktif">Pengembalian</a>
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
        <span class="muted">Ruang petugas / Pengembalian</span>
        <div class="kanan">
          <span class="muted"><?= tgl($hari_ini) ?></span>
          <span class="pengguna"><span class="avatar">AP</span> Abib · Petugas</span>
        </div>
      </div>

      <main class="konten">

        <div class="judul-halaman">
          <div>
            <h1>Pengembalian</h1>
            <p class="muted">Temukan transaksi, periksa buku yang diterima, lalu catat pengembalian.</p>
          </div>
          <a href="peminjaman.php" class="tombol tombol-gelap">+ Catat peminjaman</a>
        </div>

        <?php if ($pesan != '') { ?>
          <div class="info"><span>✓</span><div><strong><?= aman($pesan) ?></strong></div></div>
        <?php } ?>

        <div class="kartu">
          <div class="kartu-isi" style="padding-bottom: 8px;">
            <form class="pencarian" method="get">
              <input type="hidden" name="tab" value="<?= aman($tab) ?>">
              <input type="text" name="cari" value="<?= aman($cari) ?>" placeholder="🔍 Cari nama peminjam atau judul buku...">
              <button type="submit" class="tombol">Cari</button>
            </form>
            <div class="tab">
              <a href="?tab=aktif"   class="<?= $tab == 'aktif'   ? 'aktif' : '' ?>">Aktif (<?= $jml_aktif ?>)</a>
              <a href="?tab=kembali" class="<?= $tab == 'kembali' ? 'aktif' : '' ?>">Dikembalikan (<?= $jml_kembali ?>)</a>
              <a href="?tab=semua"   class="<?= $tab == 'semua'   ? 'aktif' : '' ?>">Semua transaksi (<?= $jml_semua ?>)</a>
            </div>
          </div>
          <table>
            <thead><tr><th>Transaksi</th><th>Peminjam</th><th>Buku</th><th>Tgl pinjam</th><th>Jatuh tempo</th><th>Tgl kembali</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php while ($p = mysqli_fetch_assoc($daftar)) {
              // Hitung terlambat: masih dipinjam dan sudah lewat jatuh tempo
              $terlambat = $p['status'] == 'Dipinjam' && $p['jatuh_tempo'] < $hari_ini;
              $lama = (strtotime($hari_ini) - strtotime($p['jatuh_tempo'])) / 86400;
            ?>
              <tr>
                <td><?= kode('PJ', $p['id']) ?></td>
                <td><?= aman($p['nama'] ?? '(anggota dihapus)') ?></td>
                <td><?= aman($p['judul'] ?? '(buku dihapus)') ?><small><?= kode('BK', $p['buku_id']) ?> · 1 eksemplar</small></td>
                <td><?= tgl($p['tgl_pinjam']) ?></td>
                <td><?= tgl($p['jatuh_tempo']) ?></td>
                <td><?= tgl($p['tgl_kembali']) ?></td>
                <td>
                  <?php if ($terlambat) { ?>
                    <span class="badge penting">Terlambat</span><small><?= $lama ?> hari terlambat</small>
                  <?php } else { ?>
                    <span class="badge"><?= aman($p['status']) ?></span>
                  <?php } ?>
                </td>
                <td class="aksi">
                  <?php if ($p['status'] == 'Dipinjam') { ?>
                    <a href="?kembalikan=<?= $p['id'] ?>" class="tombol"
                       onclick="return confirm('Catat pengembalian <?= kode('PJ', $p['id']) ?>?')">Kembalikan</a>
                    <div style="margin-top: 8px;">
                      <a href="peminjaman.php?edit=<?= $p['id'] ?>"><b>Ubah</b></a>
                  <?php } else { ?>
                    <div>
                  <?php } ?>
                      <a href="?hapus=<?= $p['id'] ?>" class="hapus"
                         onclick="return confirm('Yakin hapus transaksi <?= kode('PJ', $p['id']) ?>?')">Hapus</a>
                    </div>
                </td>
              </tr>
            <?php } ?>

            <?php if ($total == 0) { ?>
              <tr><td colspan="8" class="muted">Tidak ada transaksi.</td></tr>
            <?php } ?>
            </tbody>
          </table>
          <div class="kartu-kaki">
            <span>Menampilkan <?= $total ?> transaksi</span>
          </div>
        </div>

        <p class="muted" style="margin-top: 20px;">Ubah hanya untuk transaksi yang masih aktif. Tanggal kembali dicatat otomatis saat tombol Kembalikan diklik.</p>

      </main>

    </div>
  </div>

</body>
</html>
