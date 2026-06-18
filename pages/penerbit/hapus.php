<?php
include "../../config/koneksi.php";

if (isset($_GET['id'])) {
    $id_penerbit = $_GET['id'];

    $query = "DELETE FROM penerbit WHERE id_penerbit = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_penerbit);
    mysqli_stmt_execute($stmt);
}

header("Location: index.php?status=hapus");
exit;