<?php
include 'koneksi.php';

$pesan = '';

if (isset($_GET['pesan'])) {
  if ($_GET['pesan'] == 'tambah') {
    $pesan = "Peminjaman baru berhasil dicatat.";
  }
  if ($_GET['pesan'] == 'ubah') {
    $pesan = "Data peminjaman berhasil diubah.";
  }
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

$tab = 'aktif';
if (isset($_GET['tab'])) {
  $tab = $_GET['tab'];
}

$cari = '';
if (isset($_GET['cari'])) {
  $cari = bersih($_GET['cari']);
}

$syarat = "(anggota.nama LIKE '%$cari%' OR buku.judul LIKE '%$cari%')";

if ($tab == 'aktif') {
  $syarat = $syarat . " AND peminjaman.status = 'Dipinjam'";
}
if ($tab == 'kembali') {
  $syarat = $syarat . " AND peminjaman.status = 'Dikembalikan'";
}

$daftar_transaksi = mysqli_query($koneksi, "
  SELECT peminjaman.*, anggota.nama, buku.judul
  FROM peminjaman
  LEFT JOIN anggota ON anggota.id = peminjaman.anggota_id
  LEFT JOIN buku    ON buku.id    = peminjaman.buku_id
  WHERE $syarat
  ORDER BY peminjaman.id DESC
");
$total = mysqli_num_rows($daftar_transaksi);

$hasil_aktif = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM peminjaman WHERE status = 'Dipinjam'");
$data_aktif = mysqli_fetch_assoc($hasil_aktif);
$jml_aktif = $data_aktif['jumlah'];

$hasil_kembali = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM peminjaman WHERE status = 'Dikembalikan'");
$data_kembali = mysqli_fetch_assoc($hasil_kembali);
$jml_kembali = $data_kembali['jumlah'];

$jml_semua = $jml_aktif + $jml_kembali;

$hari_ini = date('Y-m-d');

$kelas_tab_aktif   = '';
$kelas_tab_kembali = '';
$kelas_tab_semua   = '';
if ($tab == 'aktif') {
  $kelas_tab_aktif = 'aktif';
}
if ($tab == 'kembali') {
  $kelas_tab_kembali = 'aktif';
}
if ($tab == 'semua') {
  $kelas_tab_semua = 'aktif';
}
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
          <span class="muted"><?php echo tgl($hari_ini); ?></span>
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
          <div class="info"><span>✓</span><div><strong><?php echo aman($pesan); ?></strong></div></div>
        <?php } ?>

        <div class="kartu">
          <div class="kartu-isi" style="padding-bottom: 8px;">

            <form class="pencarian" method="get">
              <input type="hidden" name="tab" value="<?php echo aman($tab); ?>">
              <input type="text" name="cari" value="<?php echo aman($cari); ?>" placeholder="🔍 Cari nama peminjam atau judul buku...">
              <button type="submit" class="tombol">Cari</button>
            </form>

            <div class="tab">
              <a href="?tab=aktif" class="<?php echo $kelas_tab_aktif; ?>">Aktif (<?php echo $jml_aktif; ?>)</a>
              <a href="?tab=kembali" class="<?php echo $kelas_tab_kembali; ?>">Dikembalikan (<?php echo $jml_kembali; ?>)</a>
              <a href="?tab=semua" class="<?php echo $kelas_tab_semua; ?>">Semua transaksi (<?php echo $jml_semua; ?>)</a>
            </div>
          </div>

          <table>
            <thead>
              <tr><th>Transaksi</th><th>Peminjam</th><th>Buku</th><th>Tgl pinjam</th><th>Jatuh tempo</th><th>Tgl kembali</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>

            <?php while ($baris = mysqli_fetch_assoc($daftar_transaksi)) { ?>

              <?php
              $nama_peminjam = $baris['nama'];
              if ($nama_peminjam === null) {
                $nama_peminjam = '(anggota dihapus)';
              }

              $judul_buku = $baris['judul'];
              if ($judul_buku === null) {
                $judul_buku = '(buku dihapus)';
              }

              $terlambat = false;
              if ($baris['status'] == 'Dipinjam' && $baris['jatuh_tempo'] < $hari_ini) {
                $terlambat = true;
              }

              $lama_terlambat = (strtotime($hari_ini) - strtotime($baris['jatuh_tempo'])) / 86400;
              ?>

              <tr>
                <td><?php echo kode('PJ', $baris['id']); ?></td>
                <td><?php echo aman($nama_peminjam); ?></td>
                <td><?php echo aman($judul_buku); ?><small><?php echo kode('BK', $baris['buku_id']); ?> · 1 eksemplar</small></td>
                <td><?php echo tgl($baris['tgl_pinjam']); ?></td>
                <td><?php echo tgl($baris['jatuh_tempo']); ?></td>
                <td><?php echo tgl($baris['tgl_kembali']); ?></td>
                <td>
                  <?php if ($terlambat) { ?>
                    <span class="badge penting">Terlambat</span><small><?php echo $lama_terlambat; ?> hari terlambat</small>
                  <?php } else { ?>
                    <span class="badge"><?php echo aman($baris['status']); ?></span>
                  <?php } ?>
                </td>
                <td class="aksi">
                  <?php if ($baris['status'] == 'Dipinjam') { ?>
                    <a href="?kembalikan=<?php echo $baris['id']; ?>" class="tombol"
                       onclick="return confirm('Catat pengembalian <?php echo kode('PJ', $baris['id']); ?>?')">Kembalikan</a>
                    <div style="margin-top: 8px;">
                      <a href="peminjaman.php?edit=<?php echo $baris['id']; ?>"><b>Ubah</b></a>
                      <a href="?hapus=<?php echo $baris['id']; ?>" class="hapus"
                         onclick="return confirm('Yakin hapus transaksi <?php echo kode('PJ', $baris['id']); ?>?')">Hapus</a>
                    </div>
                  <?php } else { ?>
                    <div>
                      <a href="?hapus=<?php echo $baris['id']; ?>" class="hapus"
                         onclick="return confirm('Yakin hapus transaksi <?php echo kode('PJ', $baris['id']); ?>?')">Hapus</a>
                    </div>
                  <?php } ?>
                </td>
              </tr>

            <?php } ?>

            <?php if ($total == 0) { ?>
              <tr><td colspan="8" class="muted">Tidak ada transaksi.</td></tr>
            <?php } ?>

            </tbody>
          </table>

          <div class="kartu-kaki">
            <span>Menampilkan <?php echo $total; ?> transaksi</span>
          </div>
        </div>

        <p class="muted" style="margin-top: 20px;">Ubah hanya untuk transaksi yang masih aktif. Tanggal kembali dicatat otomatis saat tombol Kembalikan diklik.</p>

      </main>

    </div>
  </div>

</body>
</html>