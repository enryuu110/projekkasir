<?php
$host = "localhost";   // server
$user = "root";        // user default XAMPP
$pass = "";            // password default kosong
$db   = "projekkasir";     // nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

// cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
