<?php
include "../../config/koneksi.php";

if (isset($_GET['id'])) {
    $id_anggota = $_GET['id'];

    $query = "DELETE FROM anggota WHERE id_anggota = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "s", $id_anggota);
    mysqli_stmt_execute($stmt);
}

header("Location: index.php?status=hapus");
exit;