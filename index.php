<?php
require 'config.php';
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM mapel");
$data = $stmt->fetchAll();
?>

<h2>Data Mata Pelajaran</h2>
<a href="tambah.php">Tambah Mapel</a> | 
<a href="logout.php">Logout</a>

<table border="1" cellpadding="5">
  <tr>
    <th>Nama Mata Pelajaran</th>
    <th>Guru Pengampu</th>
    <th>Jumlah Jam</th>
    <th>Aksi</th>
  </tr>
  <?php foreach ($data as $row): ?>
  <tr>
    <td><?= $row['nama_mapel'] ?></td>
    <td><?= $row['guru_pengampu'] ?></td>
    <td><?= $row['jumlah_jam'] ?></td>
    <td>
      <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
      <a href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
