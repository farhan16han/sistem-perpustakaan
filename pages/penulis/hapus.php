<?php
include "../../config/koneksi.php";

if (isset($_GET['id'])) {
    $id_penulis = $_GET['id'];

    $query = "DELETE FROM penulis WHERE id_penulis = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_penulis);
    mysqli_stmt_execute($stmt);
}

header("Location: index.php?status=hapus");
exit;