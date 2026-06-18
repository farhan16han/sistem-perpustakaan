<?php
include "../../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_penerbit = trim($_POST['nama_penerbit']);

    if ($nama_penerbit !== '') {
        $query = "INSERT INTO penerbit (nama_penerbit) VALUES (?)";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "s", $nama_penerbit);
        mysqli_stmt_execute($stmt);
    }
}

header("Location: index.php?status=tambah");
exit;