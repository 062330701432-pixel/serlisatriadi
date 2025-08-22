<?php
$host = "localhost";
$user = "root";      // default XAMPP
$pass = "";          // default password kosong
$db   = "db_buket";  // nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("❌ Koneksi gagal: " . mysqli_connect_error());
}
?>
