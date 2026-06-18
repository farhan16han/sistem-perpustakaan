<?php
include "../../config/koneksi.php";

if (isset($_GET['id'])) {
    $id_buku = $_GET['id'];

    $query = "DELETE FROM buku WHERE id_buku = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "s", $id_buku);
    mysqli_stmt_execute($stmt);
}

header("Location: index.php?status=hapus");
exit;