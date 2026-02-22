<?php
session_start();
if (!isset($_SESSION['admin'])) header("Location: login.php");
include 'koneksi.php';

// Filter
$where = "WHERE 1";
if (!empty($_GET['tgl']))      $where .= " AND a.tgl='{$_GET['tgl']}'";
if (!empty($_GET['bulan']))    $where .= " AND MONTH(a.tgl)='{$_GET['bulan']}'";
if (!empty($_GET['nis']))      $where .= " AND a.nis='{$_GET['nis']}'";
if (!empty($_GET['kategori'])) $where .= " AND a.id_kategori='{$_GET['kategori']}'";

$q = mysqli_query($conn,
  "SELECT a.*, s.kelas, k.ket_kategori
   FROM aspirasi a
   JOIN siswa s ON a.nis=s.nis
   JOIN kategori k ON a.id_kategori=k.id_kategori
   $where ORDER BY a.tgl DESC"
);

// Ambil data kategori untuk filter
$kats = mysqli_query($conn, "SELECT * FROM kategori");
$arrKat = [];
while ($r = mysqli_fetch_assoc($kats)) $arrKat[] = $r;
?>
<h2>Dashboard Admin</h2>
<a href="logout.php">Logout</a>

<form method="GET">
  Tgl: <input type="date" name="tgl" value="<?= $_GET['tgl']??'' ?>">
  Bulan: <input type="number" name="bulan" min="1" max="12" value="<?= $_GET['bulan']??'' ?>">
  NIS: <input name="nis" value="<?= $_GET['nis']??'' ?>">
  Kategori:
  <select name="kategori">
    <option value="">Semua</option>
    <?php foreach($arrKat as $k): ?>
    <option value="<?=$k['id_kategori']?>" <?= ($_GET['kategori']??'')==$k['id_kategori']?'selected':'' ?>>
      <?=$k['ket_kategori']?>
    </option>
    <?php endforeach; ?>
  </select>
  <button type="submit">Filter</button>
</form>

<table border="1">
<tr><th>ID</th><th>NIS</th><th>Kelas</th><th>Kategori</th><th>Lokasi</th><th>Ket</th><th>Status</th><th>Tgl</th><th>Aksi</th></tr>
<?php while($r = mysqli_fetch_assoc($q)): ?>
<tr>
  <td><?=$r['id_aspirasi']?></td>
  <td><?=$r['nis']?></td>
  <td><?=$r['kelas']?></td>
  <td><?=$r['ket_kategori']?></td>
  <td><?=$r['lokasi']?></td>
  <td><?=$r['ket']?></td>
  <td><?=$r['status']?></td>
  <td><?=$r['tgl']?></td>
  <td><a href="feedback.php?id=<?=$r['id_aspirasi']?>">Feedback</a></td>
</tr>
<?php endwhile; ?>
</table>
