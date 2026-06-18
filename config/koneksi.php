<?php
define("BASE_URL", "/perpustakaan");

$host = "localhost";
$user = "root";
$pass = "";
$db   = "dbperpustakaan";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>