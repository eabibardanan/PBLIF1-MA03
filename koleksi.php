<?php
require 'koneksi.php';
date_default_timezone_set('Asia/Jakarta');

function dataSQL($sql, ...$nilai) {
    global $koneksi;
    $stmt = $koneksi->prepare($sql);
    $stmt->execute($nilai);
    return $stmt->get_result();
}

function tokenBuku() {
    session_start();
    $_SESSION['token_buku'] ??= bin2hex(random_bytes(32));
    if ($_POST && !hash_equals($_SESSION['token_buku'], $_POST['token'] ?? '')) {
        exit('Sesi berakhir. Muat ulang halaman.');
    }
    return $_SESSION['token_buku'];
}

