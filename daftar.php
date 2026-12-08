<?php
include 'koneksi.php';

$pesan = '';

// Kode di bawah hanya jalan kalau tombol "Daftar anggota" diklik
if (isset($_POST['daftar'])) {

  // 1. Ambil isi form
  $nama   = bersih($_POST['nama']);
  $nim    = bersih($_POST['nim']);
  $kelas  = bersih($_POST['kelas']);
  $email  = bersih($_POST['email']);
  $telp   = bersih($_POST['telp']);
  $sandi  = $_POST['sandi'];
  $ulang  = $_POST['ulang'];

  // 2. Cek apakah NIM sudah pernah dipakai
  $cek = mysqli_query($koneksi, "SELECT id FROM anggota WHERE nim = '$nim'");

  // 3. Periksa isian satu per satu
  if ($nama == '' || $nim == '' || $telp == '' || $sandi == '') {
    $pesan = "Nama, NIM, nomor telepon, dan kata sandi wajib diisi.";
  } elseif (strlen($sandi) < 8) {
    $pesan = "Kata sandi minimal 8 karakter.";
  } elseif ($sandi != $ulang) {
    $pesan = "Konfirmasi kata sandi tidak sama.";
  } elseif (!isset($_POST['benar'])) {
    $pesan = "Centang dulu kotak konfirmasi data.";
  } elseif (mysqli_num_rows($cek) > 0) {
    $pesan = "NIM $nim sudah terdaftar.";
  } else {

    // 4. Acak kata sandi supaya tidak tersimpan apa adanya di database
    $sandi_acak = password_hash($sandi, PASSWORD_DEFAULT);

    // 5. Simpan ke database
    mysqli_query($koneksi, "INSERT INTO anggota (nama, nim, kelas, telp, email, password)
                            VALUES ('$nama', '$nim', '$kelas', '$telp', '$email', '$sandi_acak')");

    // 6. Berhasil -> pindah ke halaman login
    header("Location: login.php?daftar=berhasil");
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Anggota - Perpustakaan Kelas IF–1C</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="header-publik">
    <a href="login.php" class="logo">
      <span class="ikon">▤</span>
      <span><strong>Perpustakaan</strong><small>KELAS IF–1C</small></span>
    </a>
    <div class="nav-publik">
      <a href="katalog.php">Tampilan Anggota</a>
      <span>|</span> <span>Sudah punya akun?</span> <a href="login.php" class="tombol"><b>Masuk</b></a>
    </div>
  </header>

  <main class="isi-publik">
    <p class="label-kecil">Perpustakaan Kelas IF–1C</p>
    <h1 class="judul-besar">Mulai akses koleksi<br>perpustakaan kelas.</h1>
    <p class="muted" style="margin-bottom: 30px;">Daftarkan diri sebagai anggota untuk melihat katalog dan ketersediaan buku di Perpustakaan Kelas IF–1C.</p>

    <div class="kartu" style="max-width: 534px;">
      <div class="kartu-isi" style="padding: 26px;">
        <h2>Daftar anggota</h2>
        <p class="muted" style="margin: 8px 0 24px;">Lengkapi data diri untuk membuat akun perpustakaan.</p>

        <?php if ($pesan != '') { ?>
          <div class="info"><span>⚠</span><div><strong><?= aman($pesan) ?></strong></div></div>
        <?php } ?>

        <!-- method="post" supaya kata sandi tidak muncul di alamat browser -->
        <form action="daftar.php" method="post">
          <div class="grup">
            <label for="nama">Nama lengkap</label>
            <input type="text" id="nama" name="nama" value="<?= aman($_POST['nama'] ?? '') ?>" placeholder="Masukkan nama lengkap" required>
          </div>

          <div class="baris-2 grup">
            <div>
              <label for="nim">NIM</label>
              <input type="text" id="nim" name="nim" value="<?= aman($_POST['nim'] ?? '') ?>" placeholder="Masukkan NIM" required>
            </div>
            <div>
              <label for="kelas">Kelas</label>
              <input type="text" id="kelas" name="kelas" value="IF-1C" readonly>
            </div>
          </div>

          <div class="baris-2 grup">
            <div>
              <label for="email">Alamat email</label>
              <input type="email" id="email" name="email" value="<?= aman($_POST['email'] ?? '') ?>" placeholder="nama@email.com">
            </div>
            <div>
              <label for="telp">Nomor telepon</label>
              <input type="tel" id="telp" name="telp" value="<?= aman($_POST['telp'] ?? '') ?>" placeholder="08xxxxxxxxxx" required>
            </div>
          </div>

          <div class="baris-2">
            <div class="grup">
              <label for="sandi">Kata sandi</label>
              <input type="password" id="sandi" name="sandi" placeholder="Buat kata sandi" minlength="8" required>
            </div>
            <div class="grup">
              <label for="ulang">Konfirmasi kata sandi</label>
              <input type="password" id="ulang" name="ulang" placeholder="Ulangi kata sandi" minlength="8" required>
            </div>
          </div>
          <p class="muted kecil" style="margin: -8px 0 16px;">Gunakan minimal 8 karakter untuk kata sandi Anda.</p>

          <label class="centang" for="benar" style="margin-bottom: 20px;">
            <input type="checkbox" id="benar" name="benar"> Saya memastikan data yang diisi sudah benar.
          </label>

          <button type="submit" name="daftar" class="tombol tombol-gelap tombol-penuh">Daftar anggota</button>
        </form>

        <p class="muted" style="text-align: center; margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--garis);">
          Sudah punya akun? <a href="login.php"><b>Masuk di sini</b></a>
        </p>
      </div>
    </div>
  </main>

  <footer class="footer-publik">
    <span>© 2026 Perpustakaan Kelas IF–1C</span>
    <span>Butuh bantuan? Hubungi petugas perpustakaan.</span>
  </footer>

</body>
</html>
