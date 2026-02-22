<?php
include 'koneksi.php';

$data = [];
$nis  = $_POST['nis'] ?? '';

// Fungsi ambil histori
function getHistori($conn, $nis) {
  $arr = [];
  $q = mysqli_query($conn,
    "SELECT a.*, k.ket_kategori
     FROM aspirasi a
     JOIN kategori k ON a.id_kategori=k.id_kategori
     WHERE a.nis='$nis'
     ORDER BY a.tgl DESC"
  );
  while ($r = mysqli_fetch_assoc($q)) $arr[] = $r;
  return $arr;
}

if ($nis != '') $data = getHistori($conn, $nis);
?>
<h2>Histori Aspirasi Siswa</h2>

<form method="POST">
  NIS: <input name="nis" value="<?=$nis?>">
  <button type="submit">Cari</button>
</form>

<?php if (!empty($data)): ?>
<table border="1">
<tr><th>ID</th><th>Kategori</th><th>Lokasi</th><th>Ket</th><th>Status</th><th>Feedback</th><th>Tgl</th></tr>
<?php foreach($data as $r): ?>
<tr>
  <td><?=$r['id_aspirasi']?></td>
  <td><?=$r['ket_kategori']?></td>
  <td><?=$r['lokasi']?></td>
  <td><?=$r['ket']?></td>
  <td><?=$r['status']?></td>
  <td><?=$r['feedback']?></td>
  <td><?=$r['tgl']?></td>
</tr>
<?php endforeach; ?>
</table>
<?php elseif($nis != ''): ?>
<p>Tidak ada data untuk NIS <?=$nis?></p>
<?php endif; ?>

<br><a href="form_aspirasi.php">Kembali</a>
