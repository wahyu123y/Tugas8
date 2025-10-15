<?php
require 'config.php';
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $guru = $_POST['guru'];
    $jam = $_POST['jam'];

    $stmt = $pdo->prepare("INSERT INTO mapel (nama_mapel, guru_pengampu, jumlah_jam) VALUES (?, ?, ?)");
    $stmt->execute([$nama, $guru, $jam]);

    header("Location: index.php");
    exit;
}
?>

<h2>Tambah Mata Pelajaran</h2>
<form method="POST">
  Nama Mapel: <input type="text" name="nama" required><br>
  Guru Pengampu: <input type="text" name="guru" required><br>
  Jumlah Jam: <input type="number" name="jam" required><br>
  <button type="submit">Simpan</button>
</form>
