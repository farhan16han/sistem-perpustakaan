<?php
include "../../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_penulis = trim($_POST['nama_penulis']);

    if ($nama_penulis !== '') {
        $query = "INSERT INTO penulis (nama_penulis) VALUES (?)";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "s", $nama_penulis);
        mysqli_stmt_execute($stmt);
    }
}

header("Location: index.php?status=tambah");
exit;