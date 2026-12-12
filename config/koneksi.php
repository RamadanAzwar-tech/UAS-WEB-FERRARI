<?php
// koneksi ke database MySQL (XAMPP)
$servername = "localhost";
$database   = "db_ferrari";
$username   = "root";
$password   = "";

$conn = mysqli_connect($servername, $username, $password, $database);

// cek koneksi
if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
?>