<?php
$host = "localhost";
$user = "root";       // default XAMPP
$pass = "";           // kosongkan jika belum diubah
$db   = "web";   // nama database yang kamu buat

$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}
?>
