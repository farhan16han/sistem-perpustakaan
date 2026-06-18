<?php
include "../../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_penulis = $_POST['id_penulis'];
    $nama_penulis = trim($_POST['nama_penulis']);

    if ($nama_penulis !== '') {
        $query = "UPDATE penulis SET nama_penulis = ? WHERE id_penulis = ?";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "si", $nama_penulis, $id_penulis);
        mysqli_stmt_execute($stmt);
    }
}

header("Location: index.php?status=edit");
exit;