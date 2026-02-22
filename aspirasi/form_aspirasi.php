<?php
include 'koneksi.php';

// Fungsi simpan aspirasi
function simpanAspirasi($conn, $nis, $id_kat, $lokasi, $ket) {
  return mysqli_query($conn,
    "INSERT INTO aspirasi (nis, id_kategori, lokasi, ket)
     VALUES ('$nis','$id_kat','$lokasi','$ket')"
  );
}

$pesan = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nis    = $_POST['nis'];
  $id_kat = $_POST['id_kategori'];
  $lokasi = $_POST['lokasi'];
  $ket    = $_POST['ket'];

  // Cek siswa ada
  $cek = mysqli_query($conn, "SELECT * FROM siswa WHERE nis='$nis'");
  if (mysqli_num_rows($cek) == 0) {
    $pesan = "NIS tidak ditemukan!";
  } else {
    simpanAspirasi($conn, $nis, $id_kat, $lokasi, $ket);
    $pesan = "Aspirasi berhasil dikirim!";
  }
}

$kats = mysqli_query($conn, "SELECT * FROM kategori");
$arrKat = [];
while ($k = mysqli_fetch_assoc($kats)) $arrKat[] = $k;
?>
<h2>Form Aspirasi Siswa</h2>
<p><?=$pesan?></p>

<form method="POST">
  NIS: <input name="nis" required><br>
  Kategori:
  <select name="id_kategori">
    <?php foreach($arrKat as $k): ?>
    <option value="<?=$k['id_kategori']?>"><?=$k['ket_kategori']?></option>
    <?php endforeach; ?>
  </select><br>
  Lokasi: <input name="lokasi" required><br>
  Keterangan: <input name="ket" required><br>
  <button type="submit">Kirim</button>
</form>

<br><a href="histori.php">Lihat Histori Saya</a>
