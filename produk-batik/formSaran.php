<?php
// Aktifkan error reporting biar gampang debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';  

// Koneksi ke database
$host = "localhost";
$user = "root"; // default di XAMPP
$pass = "";     // kosongkan jika default
$db = "web";

$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data dari form
$nama = $_POST['nama'];
$email = $_POST['email'];
$pesan = $_POST['pesan'];

// Simpan ke database
$sql = "INSERT INTO formsaran (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";

if ($conn->query($sql) === TRUE) {
  echo "<h3>Terima kasih, $nama! Saran Anda telah dikirim.</h3>";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
