<?php
$host = "localhost";
$user = "xiirpl3-37";
$pass = "0071964007";
$db   = "db_xiirpl3-37_1";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

session_start();
?>
