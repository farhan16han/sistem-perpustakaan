<?php
include "../../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_kategori = $_POST['id_kategori'];
    $nama_kategori = trim($_POST['nama_kategori']);

    if ($nama_kategori !== '') {
        $query = "UPDATE kategori SET nama_kategori = ? WHERE id_kategori = ?";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "si", $nama_kategori, $id_kategori);
        mysqli_stmt_execute($stmt);
    }
}

header("Location: index.php?status=edit");
exit;