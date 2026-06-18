<?php
include "../../config/koneksi.php";

if (isset($_GET['id'])) {
    $id_kategori = $_GET['id'];

    $query = "DELETE FROM kategori WHERE id_kategori = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_kategori);
    mysqli_stmt_execute($stmt);
}

header("Location: index.php?status=hapus");
exit;