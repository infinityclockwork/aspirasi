<?php
include 'koneksi.php';

function registerAdmin($conn, $username, $password) {
  $cek = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");
  if (mysqli_num_rows($cek) > 0) return "Username sudah terdaftar!";
  mysqli_query($conn, "INSERT INTO admin (username, password) VALUES ('$username','$password')");
  return "Registrasi admin berhasil!";
}

$pesan = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];
  $pesan = registerAdmin($conn, $username, $password);
}
?>
<h2>Register Admin</h2>
<p><?=$pesan?></p>

<form method="POST">
  Username: <input name="username" required><br>
  Password: <input type="password" name="password" required><br>
  <button type="submit">Daftar</button>
</form>
<a href="index.php">Kembali</a>
