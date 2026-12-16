<?php
if (!isset($petugas)) exit;
/** @var string $token */
$q = trim($_GET['q'] ?? '');
$kategori = $_GET['kategori'] ?? '';
$status = $_GET['stok'] ?? '';
$daftar = dataSQL("SELECT b.*, COUNT(p.id) AS dipinjam, b.stok-COUNT(p.id) AS tersedia
    FROM buku b LEFT JOIN peminjaman p ON p.buku_id=b.id AND p.status='Dipinjam'
    WHERE (LOCATE(?,b.judul) OR LOCATE(?,b.penulis) OR LOCATE(?,b.kategori)
        OR LOCATE(?,CONCAT('BK-',LPAD(b.id,GREATEST(3,CHAR_LENGTH(b.id)),'0'))))
    AND (?='' OR b.kategori=?)
    GROUP BY b.id
    HAVING ?='' OR (?='ada' AND tersedia>0) OR (?='habis' AND tersedia<=0)
    ORDER BY b.id", $q,$q,$q,$q,$kategori,$kategori,$status,$status,$status)->fetch_all(MYSQLI_ASSOC);
$total = array_sum(array_column($daftar,'stok'));
$aktif = array_sum(array_column($daftar,'dipinjam'));
?>
<div class="ringkas-baris"><b><?= count($daftar) ?> judul</b>
<span><?= $total ?> eksemplar</span><span><?= $total-$aktif ?> tersedia</span><span><?= $aktif ?> dipinjam</span></div>
<div class="kartu" style="overflow:auto">
<form class="pencarian kartu-isi" style="flex-wrap:wrap">
  <input type="text" name="q" aria-label="Cari buku" style="min-width:240px" value="<?= aman($q) ?>" placeholder="Judul, penulis, kategori, atau kode">
  <select name="kategori" aria-label="Kategori">
    <option value="">Semua kategori</option>
    <?php foreach(dataSQL("SELECT DISTINCT kategori FROM buku ORDER BY kategori") as $row): ?>
    <option <?= $kategori===$row['kategori']?'selected':'' ?>><?= aman($row['kategori']) ?></option>
    <?php endforeach ?>
  </select>
  <select name="stok" aria-label="Stok">
    <option value="">Semua stok</option>
    <option value="ada" <?= $status==='ada'?'selected':'' ?>>Tersedia</option>
    <option value="habis" <?= $status==='habis'?'selected':'' ?>>Stok habis</option>
  </select>
  <button class="tombol tombol-gelap">Cari</button>
  <a class="tombol" href="<?= $petugas?'buku':'katalog' ?>.php">Atur ulang</a>
</form>
<table><thead><tr><th>Kode</th><th>Judul / penulis</th><th>Kategori</th><th>Tahun</th>
<?php if ($petugas): ?><th>Stok</th><th>Dipinjam</th><?php endif ?>
<th>Tersedia</th><?php if ($petugas): ?><th>Aksi</th><?php endif ?></tr></thead>
<tbody>
<?php foreach ($daftar as $b): ?>
<tr><td><?= kode('BK',$b['id']) ?></td><td><b><?= aman($b['judul']) ?></b><small><?= aman($b['penulis']) ?></small></td>
<td><?= aman($b['kategori']) ?></td><td><?= $b['tahun'] ?></td>
<?php if ($petugas): ?><td><?= $b['stok'] ?></td><td><?= $b['dipinjam'] ?></td><?php endif ?>
<td><span class="badge"><?= $b['tersedia']>0?$b['tersedia']:'Habis' ?></span></td>
<?php if ($petugas): ?><td>
<form method="post" class="aksi" onsubmit="return confirm('Hapus buku ini?')">
<input type="hidden" name="token" value="<?= $token ?>">
<a href="buku-form.php?id=<?= $b['id'] ?>">Ubah</a>
<button class="hapus" style="background:none;border:none;cursor:pointer" name="hapus" value="<?= $b['id'] ?>">Hapus</button>
</form></td><?php endif ?></tr>
<?php endforeach ?>
<?php if (!$daftar): ?><tr><td colspan="8">Tidak ada buku yang cocok.</td></tr><?php endif ?>
</tbody></table></div>
