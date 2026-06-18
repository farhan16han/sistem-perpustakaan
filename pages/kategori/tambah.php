<?php
include "../../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_kategori = trim($_POST['nama_kategori']);

    if ($nama_kategori !== '') {
        $query = "INSERT INTO kategori (nama_kategori) VALUES (?)";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "s", $nama_kategori);
        mysqli_stmt_execute($stmt);
    }
}

header("Location: index.php?status=tambah");
exit;