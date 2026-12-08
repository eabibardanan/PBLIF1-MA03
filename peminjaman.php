<?php
include 'koneksi.php';

$pesan = '';

// =====================================================
// 1. SIMPAN PEMINJAMAN  (tambah baru atau ubah)
//    id = 0  -> transaksi baru
//    id > 0  -> ubah transaksi lama
// =====================================================
if (isset($_POST['simpan'])) {
  $id          = (int) $_POST['id'];
  $anggota_id  = (int) $_POST['anggota_id'];
  $buku_id     = (int) $_POST['buku_id'];
  $tgl_pinjam  = bersih($_POST['tgl_pinjam']);
  $jatuh_tempo = bersih($_POST['jatuh_tempo']);

  // Hitung stok tersedia buku yang dipilih
  // (transaksi yang sedang diedit tidak ikut dihitung)
  $cek = mysqli_query($koneksi, "
    SELECT stok - (SELECT COUNT(*) FROM peminjaman
                   WHERE buku_id = $buku_id AND status = 'Dipinjam' AND id != $id) AS tersedia
    FROM buku WHERE id = $buku_id
  ");
  $buku = mysqli_fetch_assoc($cek);

  if ($anggota_id == 0 || $buku_id == 0) {
    $pesan = "Pilih anggota dan buku terlebih dahulu.";
  } elseif ($jatuh_tempo < $tgl_pinjam) {
    $pesan = "Tanggal jatuh tempo tidak boleh sebelum tanggal pinjam.";
  } elseif (!$buku || $buku['tersedia'] <= 0) {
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

// =====================================================
// 2. ISI FORM  (kosong untuk baru, terisi kalau ?edit=ID)
// =====================================================
$form = [
  'id'          => 0,
  'anggota_id'  => 0,
  'buku_id'     => 0,
  'tgl_pinjam'  => date('Y-m-d'),
  'jatuh_tempo' => date('Y-m-d', strtotime('+7 days')),
];

if (isset($_GET['edit'])) {
  $id = (int) $_GET['edit'];
  $data = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id = $id AND status = 'Dipinjam'");
  if (mysqli_num_rows($data) > 0) {
    $form = mysqli_fetch_assoc($data);
  }
}

// Kalau form gagal disimpan, isi lagi dengan data yang tadi diketik
if (isset($_POST['simpan'])) {
  $form = $_POST;
}

// =====================================================
// 3. AMBIL DATA UNTUK PILIHAN (dropdown)
// =====================================================
$anggota = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY nama");

$buku = mysqli_query($koneksi, "
  SELECT buku.*,
         stok - (SELECT COUNT(*) FROM peminjaman
                 WHERE peminjaman.buku_id = buku.id AND status = 'Dipinjam') AS tersedia
  FROM buku ORDER BY id
");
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
          <span class="muted"><?= tgl(date('Y-m-d')) ?></span>
          <span class="pengguna"><span class="avatar">RP</span> Rani · Petugas</span>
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
          <div class="info"><span>⚠</span><div><strong><?= aman($pesan) ?></strong></div></div>
        <?php } ?>

        <div class="dua-kolom" style="grid-template-columns: 1fr 330px;">

          <!-- ========== KIRI: FORM ========== -->
          <div class="kartu">
            <div class="kartu-kepala">
              <?php if ($form['id'] == 0) { ?>
                <h3>Transaksi baru</h3>
                <p class="muted kecil">Kode transaksi dibuat otomatis · * Isian wajib</p>
              <?php } else { ?>
                <h3>Ubah transaksi <?= kode('PJ', $form['id']) ?></h3>
                <p class="muted kecil">Koreksi data peminjaman · * Isian wajib</p>
              <?php } ?>
            </div>

            <form action="peminjaman.php" method="post">
              <input type="hidden" name="id" value="<?= (int) $form['id'] ?>">

              <div class="kartu-isi">

                <div class="grup">
                  <label for="anggota">Anggota / peminjam *</label>
                  <select id="anggota" name="anggota_id" required>
                    <option value="">-- Pilih anggota --</option>
                    <?php while ($a = mysqli_fetch_assoc($anggota)) { ?>
                      <option value="<?= $a['id'] ?>" <?= $a['id'] == $form['anggota_id'] ? 'selected' : '' ?>>
                        <?= kode('AG', $a['id']) ?> · <?= aman($a['nama']) ?> · <?= aman($a['nim']) ?>
                      </option>
                    <?php } ?>
                  </select>
                </div>

                <div class="grup">
                  <label for="buku">Buku *</label>
                  <select id="buku" name="buku_id" required>
                    <option value="">-- Pilih buku --</option>
                    <?php while ($b = mysqli_fetch_assoc($buku)) {
                      // Buku yang sedang dipinjam di transaksi ini tetap boleh dipilih
                      $dipilih = $b['id'] == $form['buku_id'];
                      $habis   = $b['tersedia'] <= 0 && !$dipilih;
                    ?>
                      <option value="<?= $b['id'] ?>" <?= $dipilih ? 'selected' : '' ?> <?= $habis ? 'disabled' : '' ?>>
                        <?= kode('BK', $b['id']) ?> · <?= aman($b['judul']) ?>
                        (<?= $habis ? 'stok habis' : $b['tersedia'] . ' tersedia' ?>)
                      </option>
                    <?php } ?>
                  </select>
                  <p class="bantuan">Buku dengan stok habis tidak bisa dipilih.</p>
                </div>

                <div class="baris-2 grup">
                  <div>
                    <label for="pinjam">Tanggal pinjam *</label>
                    <input type="date" id="pinjam" name="tgl_pinjam" value="<?= aman($form['tgl_pinjam']) ?>" required>
                  </div>
                  <div>
                    <label for="tempo">Tanggal jatuh tempo *</label>
                    <input type="date" id="tempo" name="jatuh_tempo" value="<?= aman($form['jatuh_tempo']) ?>" required>
                  </div>
                </div>

              </div>
              <div class="kartu-kaki" style="color: inherit;">
                <a href="pengembalian.php" class="tombol">Batal</a>
                <button type="submit" name="simpan" class="tombol tombol-gelap">
                  ✓ <?= $form['id'] == 0 ? 'Simpan peminjaman' : 'Simpan perubahan' ?>
                </button>
              </div>
            </form>
          </div>

          <!-- ========== KANAN: KETERANGAN ========== -->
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
