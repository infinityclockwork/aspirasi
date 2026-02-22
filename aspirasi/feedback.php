<?php
session_start();
if (!isset($_SESSION['admin'])) header("Location: login.php");
include 'koneksi.php';

$id = $_GET['id'];

// Update feedback & status
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $status   = $_POST['status'];
  $feedback = $_POST['feedback'];
  mysqli_query($conn,
    "UPDATE aspirasi SET status='$status', feedback='$feedback' WHERE id_aspirasi=$id"
  );
  echo "Berhasil diupdate! ";
}

$q = mysqli_query($conn, "SELECT * FROM aspirasi WHERE id_aspirasi=$id");
$r = mysqli_fetch_assoc($q);
?>
<h2>Feedback Aspirasi #<?=$id?></h2>
<p>Lokasi: <?=$r['lokasi']?> | Ket: <?=$r['ket']?></p>

<form method="POST">
  Status:
  <select name="status">
    <?php foreach(['Menunggu','Proses','Selesai'] as $s): ?>
    <option <?=$r['status']==$s?'selected':''?>><?=$s?></option>
    <?php endforeach; ?>
  </select><br>
  Feedback: <textarea name="feedback"><?=$r['feedback']?></textarea><br>
  <button type="submit">Simpan</button>
</form>
<a href="dashboard.php">Kembali</a>
