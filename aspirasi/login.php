<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $user = $_POST['username'];
  $pass = $_POST['password'];
  $q = mysqli_query($conn, "SELECT * FROM admin WHERE username='$user' AND password='$pass'");
  if (mysqli_num_rows($q) > 0) {
    $_SESSION['admin'] = $user;
    header("Location: dashboard.php");
  } else {
    echo "Login gagal!";
  }
}
?>
<form method="POST">
  Username: <input name="username"><br>
  Password: <input type="password" name="password"><br>
  <button type="submit">Login</button>
</form>
