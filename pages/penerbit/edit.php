<?php
include "../../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_penerbit = $_POST['id_penerbit'];
    $nama_penerbit = trim($_POST['nama_penerbit']);

    if ($nama_penerbit !== '') {
        $query = "UPDATE penerbit SET nama_penerbit = ? WHERE id_penerbit = ?";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "si", $nama_penerbit, $id_penerbit);
        mysqli_stmt_execute($stmt);
    }
}

header("Location: index.php?status=edit");
exit;