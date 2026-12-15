<?php
include 'koneksi.php';

$pesan = '';

if (isset($_POST['simpan'])) {
  $id          = (int) $_POST['id'];
  $anggota_id  = (int) $_POST['anggota_id'];
  $buku_id     = (int) $_POST['buku_id'];
  $tgl_pinjam  = bersih($_POST['tgl_pinjam']);
  $jatuh_tempo = bersih($_POST['jatuh_tempo']);

  $hasil_stok = mysqli_query($koneksi, "SELECT stok FROM buku WHERE id = $buku_id");
  $data_stok = mysqli_fetch_assoc($hasil_stok);

  $hasil_pinjam = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM peminjaman
                                          WHERE buku_id = $buku_id AND status = 'Dipinjam' AND id != $id");
  $data_pinjam = mysqli_fetch_assoc($hasil_pinjam);

  $tersedia = 0;
  if ($data_stok) {
    $tersedia = $data_stok['stok'] - $data_pinjam['jumlah'];
  }

  if ($anggota_id == 0 || $buku_id == 0) {
    $pesan = "Pilih anggota dan buku terlebih dahulu.";

  } elseif ($jatuh_tempo < $tgl_pinjam) {
    $pesan = "Tanggal jatuh tempo tidak boleh sebelum tanggal pinjam.";

  } elseif ($tersedia <= 0) {
    $pesan = "Stok buku habis, peminjaman tidak bisa disimpan.";

  } elseif ($id == 0) {
    mysqli_query($koneksi, "INSERT INTO peminjaman (anggota_id, buku_id, tgl_pinjam, jatuh_tempo, status)
                            VALUES ($anggota_id, $buku_id, '$tgl_pinjam', '$jatuh_tempo', 'Dipinjam')");
    header("Location: pengembalian.php?pesan=tambah");
    exit;

  } else {
    mysqli_query($koneksi, "UPDATE peminjaman
                            SET anggota_id = $anggota_id, buku_id = $buku_id,
                                tgl_pinjam = '$tgl_pinjam', jatuh_tempo = '$jatuh_tempo'
                            WHERE id = $id");
    header("Location: pengembalian.php?pesan=ubah");
    exit;
  }
}

$form = [
  'id'          => 0,
  'anggota_id'  => 0,
  'buku_id'     => 0,
  'tgl_pinjam'  => date('Y-m-d'),
  'jatuh_tempo' => date('Y-m-d', strtotime('+7 days'))
];

if (isset($_GET['edit'])) {
  $id = (int) $_GET['edit'];
  $data_edit = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id = $id AND status = 'Dipinjam'");

  if (mysqli_num_rows($data_edit) > 0) {
    $form = mysqli_fetch_assoc($data_edit);
  }
}

if (isset($_POST['simpan'])) {
  $form = $_POST;
}

if ($form['id'] == 0) {
  $teks_tombol = '✓ Simpan peminjaman';
} else {
  $teks_tombol = '✓ Simpan perubahan';
}

$daftar_anggota = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY nama");
$daftar_buku    = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Peminjaman - Perpustakaan Kelas IF–1C</title>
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
        <a href="peminjaman.php" class="aktif">Peminjaman</a>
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
        <span class="muted">Ruang petugas / Peminjaman</span>
        <div class="kanan">
          <span class="muted"><?php echo tgl(date('Y-m-d')); ?></span>
          <span class="pengguna"><span class="avatar">AP</span> Abib · Petugas</span>
        </div>
      </div>

      <main class="konten">

        <div class="judul-halaman">
          <div>
            <h1>Peminjaman</h1>
            <p class="muted">Catat peminjaman baru. Satu transaksi mencatat satu eksemplar buku.</p>
          </div>
          <a href="pengembalian.php" class="tombol">→ Lihat transaksi aktif</a>
        </div>

        <?php if ($pesan != '') { ?>
          <div class="info"><span>⚠</span><div><strong><?php echo aman($pesan); ?></strong></div></div>
        <?php } ?>

        <div class="dua-kolom" style="grid-template-columns: 1fr 330px;">

          <div class="kartu">
            <div class="kartu-kepala">
              <?php if ($form['id'] == 0) { ?>
                <h3>Transaksi baru</h3>
                <p class="muted kecil">Kode transaksi dibuat otomatis · * Isian wajib</p>
              <?php } else { ?>
                <h3>Ubah transaksi <?php echo kode('PJ', $form['id']); ?></h3>
                <p class="muted kecil">Koreksi data peminjaman · * Isian wajib</p>
              <?php } ?>
            </div>

            <form action="peminjaman.php" method="post">
              <input type="hidden" name="id" value="<?php echo (int) $form['id']; ?>">

              <div class="kartu-isi">

                <div class="grup">
                  <label for="anggota">Anggota / peminjam *</label>
                  <select id="anggota" name="anggota_id" required>
                    <option value="">-- Pilih anggota --</option>

                    <?php while ($baris_anggota = mysqli_fetch_assoc($daftar_anggota)) { ?>
                      <?php
                      $tanda_pilih = '';
                      if ($baris_anggota['id'] == $form['anggota_id']) {
                        $tanda_pilih = 'selected';
                      }
                      ?>
                      <option value="<?php echo $baris_anggota['id']; ?>" <?php echo $tanda_pilih; ?>>
                        <?php echo kode('AG', $baris_anggota['id']); ?> · <?php echo aman($baris_anggota['nama']); ?> · <?php echo aman($baris_anggota['nim']); ?>
                      </option>
                    <?php } ?>

                  </select>
                </div>

                <div class="grup">
                  <label for="buku">Buku *</label>
                  <select id="buku" name="buku_id" required>
                    <option value="">-- Pilih buku --</option>

                    <?php while ($baris_buku = mysqli_fetch_assoc($daftar_buku)) { ?>
                      <?php
                      $id_buku = $baris_buku['id'];

                      $hasil_hitung = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM peminjaman
                                                              WHERE buku_id = $id_buku AND status = 'Dipinjam'");
                      $data_hitung = mysqli_fetch_assoc($hasil_hitung);
                      $stok_tersedia = $baris_buku['stok'] - $data_hitung['jumlah'];

                      $dipilih = false;
                      if ($baris_buku['id'] == $form['buku_id']) {
                        $dipilih = true;
                      }

                      $habis = false;
                      if ($stok_tersedia <= 0 && $dipilih == false) {
                        $habis = true;
                      }

                      $tanda_pilih = '';
                      if ($dipilih) {
                        $tanda_pilih = 'selected';
                      }

                      $tanda_mati = '';
                      if ($habis) {
                        $tanda_mati = 'disabled';
                      }

                      if ($habis) {
                        $keterangan = 'stok habis';
                      } else {
                        $keterangan = $stok_tersedia . ' tersedia';
                      }
                      ?>
                      <option value="<?php echo $baris_buku['id']; ?>" <?php echo $tanda_pilih; ?> <?php echo $tanda_mati; ?>>
                        <?php echo kode('BK', $baris_buku['id']); ?> · <?php echo aman($baris_buku['judul']); ?> (<?php echo $keterangan; ?>)
                      </option>
                    <?php } ?>

                  </select>
                  <p class="bantuan">Buku dengan stok habis tidak bisa dipilih.</p>
                </div>

                <div class="baris-2 grup">
                  <div>
                    <label for="pinjam">Tanggal pinjam *</label>
                    <input type="date" id="pinjam" name="tgl_pinjam" value="<?php echo aman($form['tgl_pinjam']); ?>" required>
                  </div>
                  <div>
                    <label for="tempo">Tanggal jatuh tempo *</label>
                    <input type="date" id="tempo" name="jatuh_tempo" value="<?php echo aman($form['jatuh_tempo']); ?>" required>
                  </div>
                </div>

              </div>
              <div class="kartu-kaki" style="color: inherit;">
                <a href="pengembalian.php" class="tombol">Batal</a>
                <button type="submit" name="simpan" class="tombol tombol-gelap"><?php echo $teks_tombol; ?></button>
              </div>
            </form>
          </div>

          <div>
            <div class="kartu" style="margin-bottom: 20px;">
              <div class="kartu-kepala"><h3>Aturan peminjaman</h3></div>
              <div class="kartu-isi muted kecil" style="line-height: 1.6;">
                <p style="margin-bottom: 10px;">• Satu transaksi = satu buku.</p>
                <p style="margin-bottom: 10px;">• Buku dengan stok 0 tidak bisa dipinjam.</p>
                <p style="margin-bottom: 10px;">• Jatuh tempo harus sama atau setelah tanggal pinjam.</p>
                <p>• Setelah disimpan, status menjadi <b>Dipinjam</b> dan stok tersedia berkurang 1.</p>
              </div>
            </div>
          </div>

        </div>

      </main>

    </div>
  </div>

</body>
</html>