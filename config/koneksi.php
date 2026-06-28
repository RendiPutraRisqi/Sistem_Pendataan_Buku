<?php
// config/koneksi.php
$host = 'localhost';
$user = 'root';
$pass = '';          // kosongkan jika pakai XAMPP default
$db   = 'db_pendataan_buku';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die('Koneksi gagal: ' . mysqli_connect_error());
}
?>
