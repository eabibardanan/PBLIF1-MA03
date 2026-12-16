<?php
if (!isset($laporan)) exit;
$mulai = $laporan ? ($_GET['mulai'] ?? '') : '';
$akhir = $laporan ? ($_GET['akhir'] ?? '') : '';
switch ($laporan ? ($_GET['cepat'] ?? '') : '') {
    case 'bulan': $mulai=date('Y-m-01'); $akhir=date('Y-m-d'); break;
    case 'minggu': $mulai=date('Y-m-d',strtotime('-6 days')); $akhir=date('Y-m-d'); break;
    case 'lalu': $mulai=date('Y-m-01',strtotime('first day of last month')); $akhir=date('Y-m-d',strtotime('last day of last month')); break;
}
if ($laporan): ?>
<form class="kartu kartu-isi" style="display:flex;align-items:end;gap:12px;flex-wrap:wrap;margin-bottom:20px">
<label>Mulai<input type="date" name="mulai" value="<?= aman($mulai) ?>"></label>
<label>Akhir<input type="date" name="akhir" value="<?= aman($akhir) ?>"></label>
<label>Periode cepat<select name="cepat"><option value="">Gunakan tanggal</option><option value="bulan">Bulan ini</option>
<option value="minggu">7 hari terakhir</option><option value="lalu">Bulan lalu</option></select></label>
<button class="tombol tombol-gelap">Tampilkan</button><a class="tombol" href="laporan.php">Semua waktu</a>
</form>
<?php endif;
foreach ([$mulai,$akhir] as $tanggal) {
    if ($tanggal && date('Y-m-d',strtotime($tanggal))!==$tanggal) {
        echo '<p>Tanggal tidak valid.</p>'; return;
    }
}
if ($akhir && $mulai>$akhir) {
    echo '<p>Tanggal akhir harus sama dengan atau setelah tanggal mulai.</p>'; return;
}
$periode = [$mulai ?: '1000-01-01',$akhir ?: '9999-12-31'];
$pinjam = 'p.tgl_pinjam BETWEEN ? AND ?';
$kembali = 'p.tgl_kembali BETWEEN ? AND ?';
$angka = dataSQL("SELECT COUNT(CASE WHEN $pinjam THEN 1 END) total,
    COUNT(CASE WHEN p.status='Dipinjam' THEN 1 END) aktif,
    COUNT(CASE WHEN p.status='Dikembalikan' AND $kembali THEN 1 END) kembali,
    COUNT(CASE WHEN p.status='Dipinjam' AND p.jatuh_tempo<CURDATE() THEN 1 END) telat
    FROM peminjaman p", ...$periode,...$periode)->fetch_assoc();
if ($laporan) {
    $stat = ['Peminjaman dalam periode'=>$angka['total'],'Pengembalian dalam periode'=>$angka['kembali'],
        'Masih dipinjam saat ini'=>$angka['aktif'],'Terlambat saat ini'=>$angka['telat']];
    $filter = "WHERE ($pinjam OR $kembali) ORDER BY p.id DESC";
    $args = array_merge($periode,$periode);
} else {
    $buku = dataSQL("SELECT COALESCE(SUM(stok),0) FROM buku")->fetch_row()[0];
    $anggota = dataSQL("SELECT COUNT(*) FROM anggota")->fetch_row()[0];
    $stat = ['Total eksemplar'=>$buku,'Tersedia'=>$buku-$angka['aktif'],'Anggota'=>$anggota,'Dipinjam'=>$angka['aktif']];
    $filter = 'ORDER BY p.id DESC LIMIT 8';
    $args = [];
}
$rows = dataSQL("SELECT p.*,a.nama,b.judul FROM peminjaman p
    LEFT JOIN anggota a ON a.id=p.anggota_id LEFT JOIN buku b ON b.id=p.buku_id $filter", ...$args);
?>
<div class="statistik">
<?php foreach ($stat as $label=>$jumlah): ?>
<div class="kotak"><p class="muted"><?= $label ?></p><p class="angka"><?= $jumlah ?></p></div>
<?php endforeach ?>
</div>
<?php if ($laporan):
$top = dataSQL("SELECT p.buku_id,b.judul,COUNT(*) jumlah FROM peminjaman p
    LEFT JOIN buku b ON b.id=p.buku_id WHERE $pinjam GROUP BY p.buku_id,b.judul
    ORDER BY jumlah DESC,b.judul LIMIT 10", ...$periode); ?>
<div class="kartu" style="margin:20px 0">
<div class="kartu-kepala"><h3>Buku paling sering dipinjam</h3></div>
<table><thead><tr><th>Kode</th><th>Judul</th><th>Jumlah peminjaman</th></tr></thead><tbody>
<?php foreach ($top as $b): ?>
<tr><td><?= kode('BK',$b['buku_id']) ?></td><td><?= aman($b['judul']??'Buku dihapus') ?></td><td><?= $b['jumlah'] ?> kali</td></tr>
<?php endforeach ?>
<?php if (!$top->num_rows): ?><tr><td colspan="3">Belum ada peminjaman dalam periode ini.</td></tr><?php endif ?>
</tbody></table></div>
<?php endif ?>
<div class="kartu" style="overflow:auto;margin-top:20px">
<div class="kartu-kepala"><h3><?= $laporan?'Transaksi dengan tanggal pinjam atau kembali dalam periode':'Transaksi terbaru' ?></h3>
<?php if (!$laporan): ?><a href="laporan.php"><?= $angka['telat'] ?> terlambat · Lihat laporan</a><?php endif ?></div>
<table><thead><tr><th>Kode</th><th>Anggota / buku</th><th>Pinjam</th><th>Jatuh tempo</th><th>Kembali</th><th>Status</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr><td><?= kode('PJ',$r['id']) ?></td><td><?= aman($r['nama']??'Anggota dihapus') ?><small><?= aman($r['judul']??'Buku dihapus') ?></small></td>
<td><?= tgl($r['tgl_pinjam']) ?></td><td><?= tgl($r['jatuh_tempo']) ?></td><td><?= tgl($r['tgl_kembali']) ?></td>
<td><?= $r['status']==='Dipinjam' && $r['jatuh_tempo']<date('Y-m-d')?'Dipinjam · Terlambat':aman($r['status']) ?></td></tr>
<?php endforeach ?>
<?php if (!$rows->num_rows): ?><tr><td colspan="6">Belum ada transaksi.</td></tr><?php endif ?>
</tbody></table></div>
