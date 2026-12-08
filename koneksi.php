<?php
// =====================================================
// KONEKSI KE DATABASE
// Ganti isi di bawah kalau password MySQL kamu berbeda
// =====================================================
$koneksi = mysqli_connect("localhost", "root", "", "perpustakaan");

if (!$koneksi) {
  die("Gagal terhubung ke database: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");


// ---------- FUNGSI BANTUAN ----------

// Supaya teks aman ditampilkan di HTML
function aman($teks) {
  return htmlspecialchars($teks ?? '');
}

// Supaya input aman dimasukkan ke query SQL
function bersih($teks) {
  global $koneksi;
  return mysqli_real_escape_string($koneksi, trim($teks));
}

// Ubah 2026-10-22 menjadi 22 Okt 2026
function tgl($tanggal) {
  if (!$tanggal) return '—';
  $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
  $t = strtotime($tanggal);
  return date('d', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);
}

// Buat kode otomatis dari id, contoh: kode('AG', 5) = AG-005
function kode($awalan, $id) {
  return $awalan . '-' . str_pad($id, 3, '0', STR_PAD_LEFT);
}
?>
