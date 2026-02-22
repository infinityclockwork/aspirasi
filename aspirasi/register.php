<?php
include 'koneksi.php';

function registerSiswa($conn, $nis, $kelas) {
  $cek = mysqli_query($conn, "SELECT * FROM siswa WHERE nis='$nis'");
  if (mysqli_num_rows($cek) > 0) return "NIS sudah terdaftar!";
  mysqli_query($conn, "INSERT INTO siswa VALUES ('$nis','$kelas')");
  return "Registrasi berhasil!";
}

$pesan = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nis   = $_POST['nis'];
  $kelas = $_POST['kelas'];
  $pesan = registerSiswa($conn, $nis, $kelas);
}
?>
<h2>Register Siswa</h2>
<p><?=$pesan?></p>

<form method="POST">
  NIS: <input name="nis" required><br>
  Kelas: <input name="kelas" required><br>
  <button type="submit">Daftar</button>
</form>
<a href="index.php">Kembali</a>
