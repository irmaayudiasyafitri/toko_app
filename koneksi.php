<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_toko";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database db_toko gagal: " . mysqli_connect_error());
}
?>