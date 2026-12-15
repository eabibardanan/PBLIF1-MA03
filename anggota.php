<?php
include 'koneksi.php';

$pesan = '';

if (isset($_GET['hapus'])) {
  $id = (int) $_GET['hapus'];

  $hasil_cek = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM peminjaman
                                       WHERE anggota_id = $id AND status = 'Dipinjam'");
  $data_cek = mysqli_fetch_assoc($hasil_cek);

  if ($data_cek['jumlah'] > 0) {
    $pesan = "Anggota tidak bisa dihapus karena masih punya pinjaman aktif.";
  } else {
    mysqli_query($koneksi, "DELETE FROM anggota WHERE id = $id");
    $pesan = "Anggota berhasil dihapus.";
  }
}

if (isset($_POST['simpan'])) {
  $id    = (int) $_POST['id'];
  $nama  = bersih($_POST['nama']);
  $nim   = bersih($_POST['nim']);
  $kelas = bersih($_POST['kelas']);
  $telp  = bersih($_POST['telp']);
  $email = bersih($_POST['email']);

  $cek_nim = mysqli_query($koneksi, "SELECT id FROM anggota WHERE nim = '$nim' AND id != $id");

  if ($nama == '' || $nim == '' || $telp == '') {
    $pesan = "Nama, NIM, dan nomor telepon wajib diisi.";

  } elseif (mysqli_num_rows($cek_nim) > 0) {
    $pesan = "NIM $nim sudah dipakai anggota lain.";

  } elseif ($id == 0) {
    mysqli_query($koneksi, "INSERT INTO anggota (nama, nim, kelas, telp, email)
                            VALUES ('$nama', '$nim', '$kelas', '$telp', '$email')");
    $pesan = "Anggota baru berhasil ditambahkan.";

  } else {
    mysqli_query($koneksi, "UPDATE anggota
                            SET nama='$nama', nim='$nim', kelas='$kelas', telp='$telp', email='$email'
                            WHERE id = $id");
    $pesan = "Data anggota berhasil diubah.";
  }
}

$form = [
  'id'    => 0,
  'nama'  => '',
  'nim'   => '',
  'kelas' => 'IF-1C',
  'telp'  => '',
  'email' => ''
];

if (isset($_GET['edit'])) {
  $id = (int) $_GET['edit'];
  $data_edit = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id = $id");

  if (mysqli_num_rows($data_edit) > 0) {
    $form = mysqli_fetch_assoc($data_edit);
  }
}

if ($form['id'] == 0) {
  $teks_tombol = 'Tambah anggota';
} else {
  $teks_tombol = 'Simpan perubahan';
}

$cari = '';
if (isset($_GET['cari'])) {
  $cari = bersih($_GET['cari']);
}

$daftar_anggota = mysqli_query($koneksi, "SELECT * FROM anggota
                                          WHERE nama LIKE '%$cari%' OR nim LIKE '%$cari%'
                                          ORDER BY id");
$total = mysqli_num_rows($daftar_anggota);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Anggota - Perpustakaan Kelas IF–1C</title>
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
        <a href="anggota.php" class="aktif">Anggota</a>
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
        <span class="muted">Ruang petugas / Anggota</span>
        <div class="kanan">
          <span class="muted"><?php echo tgl(date('Y-m-d')); ?></span>
          <span class="pengguna"><span class="avatar">AP</span> Abib · Petugas</span>
        </div>
      </div>

      <main class="konten">

        <div class="judul-halaman">
          <div>
            <h1>Anggota</h1>
            <p class="muted"><?php echo $total; ?> anggota terdaftar · Kelola identitas dan kontak peminjam kelas IF–1C.</p>
          </div>
          <a href="anggota.php" class="tombol tombol-gelap">+ Tambah anggota</a>
        </div>

        <?php if ($pesan != '') { ?>
          <div class="info"><span>ⓘ</span><div><strong><?php echo aman($pesan); ?></strong></div></div>
        <?php } ?>

        <div class="dua-kolom lebar-kanan-310">

          <div>
            <div class="kartu">
              <div class="kartu-kepala">
                <h3>Data anggota</h3>
                <p class="muted">Pilih Ubah pada baris untuk membuka form di samping.</p>
              </div>

              <div class="kartu-isi" style="padding-bottom: 8px;">
                <form class="pencarian" method="get">
                  <input type="text" name="cari" value="<?php echo aman($cari); ?>" placeholder="🔍 Cari nama atau NIM...">
                  <button type="submit" class="tombol">Cari</button>
                </form>
              </div>

              <table>
                <thead>
                  <tr><th>Kode</th><th>Nama anggota</th><th>NIM</th><th>Pinjaman</th><th>Aksi</th></tr>
                </thead>
                <tbody>

                <?php while ($baris = mysqli_fetch_assoc($daftar_anggota)) { ?>

                  <?php
                  $id_anggota = $baris['id'];

                  $hasil_hitung = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM peminjaman
                                                          WHERE anggota_id = $id_anggota AND status = 'Dipinjam'");
                  $data_hitung = mysqli_fetch_assoc($hasil_hitung);
                  $jumlah_pinjaman = $data_hitung['jumlah'];

                  $kelas_baris = '';
                  if ($baris['id'] == $form['id']) {
                    $kelas_baris = 'dipilih';
                  }
                  ?>

                  <tr class="<?php echo $kelas_baris; ?>">
                    <td><?php echo kode('AG', $baris['id']); ?></td>
                    <td><?php echo aman($baris['nama']); ?></td>
                    <td><?php echo aman($baris['nim']); ?></td>
                    <td><?php echo $jumlah_pinjaman; ?></td>
                    <td class="aksi">
                      <a href="anggota.php?edit=<?php echo $baris['id']; ?>"><b>Ubah</b></a>
                      <a href="anggota.php?hapus=<?php echo $baris['id']; ?>" class="hapus"
                         onclick="return confirm('Yakin hapus <?php echo aman($baris['nama']); ?>?')">Hapus</a>
                    </td>
                  </tr>

                <?php } ?>

                <?php if ($total == 0) { ?>
                  <tr><td colspan="5" class="muted">Belum ada anggota.</td></tr>
                <?php } ?>

                </tbody>
              </table>

              <div class="kartu-kaki">
                <span>Menampilkan <?php echo $total; ?> anggota</span>
              </div>
            </div>

            <div class="info" style="margin-top: 20px;">
              <span>ⓘ</span>
              <div>
                <strong>Aturan penghapusan anggota</strong>
                <span class="muted">Anggota yang masih punya pinjaman aktif tidak bisa dihapus. Kembalikan dulu semua bukunya.</span>
              </div>
            </div>
          </div>

          <div class="kartu">
            <div class="kartu-kepala">
              <?php if ($form['id'] == 0) { ?>
                <h3>Tambah anggota</h3>
                <p class="muted">Kode anggota dibuat otomatis.</p>
              <?php } else { ?>
                <h3>Edit anggota</h3>
                <p class="muted"><?php echo kode('AG', $form['id']); ?> · <?php echo aman($form['nama']); ?></p>
              <?php } ?>
            </div>

            <form action="anggota.php" method="post">
              <input type="hidden" name="id" value="<?php echo $form['id']; ?>">

              <div class="kartu-isi">
                <div class="grup">
                  <label for="kelas">Kelas *</label>
                  <input type="text" id="kelas" name="kelas" value="<?php echo aman($form['kelas']); ?>" readonly>
                </div>
                <div class="grup">
                  <label for="nama">Nama lengkap *</label>
                  <input type="text" id="nama" name="nama" value="<?php echo aman($form['nama']); ?>" required>
                </div>
                <div class="grup">
                  <label for="nim">NIM *</label>
                  <input type="text" id="nim" name="nim" value="<?php echo aman($form['nim']); ?>" required>
                  <p class="bantuan">NIM harus unik untuk setiap anggota.</p>
                </div>
                <div class="grup">
                  <label for="telp">Nomor telepon *</label>
                  <input type="tel" id="telp" name="telp" value="<?php echo aman($form['telp']); ?>" required>
                </div>
                <div class="grup">
                  <label for="email">Email</label>
                  <input type="email" id="email" name="email" value="<?php echo aman($form['email']); ?>">
                </div>
                <div class="baris-tombol" style="justify-content: flex-start;">
                  <a href="anggota.php" class="tombol">Batal</a>
                  <button type="submit" name="simpan" class="tombol tombol-gelap"><?php echo $teks_tombol; ?></button>
                </div>
                <p class="muted kecil" style="margin-top: 18px;">* Wajib diisi.</p>
              </div>
            </form>
          </div>

        </div>

      </main>

    </div>
  </div>

</body>
</html>