<?php

$koneksi = mysqli_connect("localhost", "root", "", "perpustakaan");

if (!$koneksi) {
  die("Gagal terhubung ke database: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");

function aman($teks) {
  return htmlspecialchars($teks ?? '');
}


function bersih($teks) {
  global $koneksi;
  return mysqli_real_escape_string($koneksi, trim($teks));
}


function tgl($tanggal) {
  if (!$tanggal) return '—';
  $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
  $t = strtotime($tanggal);
  return date('d', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);
}


function kode($awalan, $id) {
  return $awalan . '-' . str_pad($id, 3, '0', STR_PAD_LEFT);
}
?>
