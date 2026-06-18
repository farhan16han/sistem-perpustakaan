<?php
include "../../config/koneksi.php";

if (isset($_GET['id'])) {
    $id_buku_masuk = $_GET['id'];

    $query_data = "SELECT * FROM buku_masuk WHERE id_buku_masuk = ?";
    $stmt_data = mysqli_prepare($koneksi, $query_data);
    mysqli_stmt_bind_param($stmt_data, "s", $id_buku_masuk);
    mysqli_stmt_execute($stmt_data);

    $result_data = mysqli_stmt_get_result($stmt_data);

    if (mysqli_num_rows($result_data) > 0) {
        $row = mysqli_fetch_assoc($result_data);

        $id_buku = $row['id_buku'];
        $jumlah = $row['jumlah'];

        mysqli_begin_transaction($koneksi);

        try {
            $update_stok = "UPDATE buku SET stok = stok - ? WHERE id_buku = ?";
            $stmt_stok = mysqli_prepare($koneksi, $update_stok);
            mysqli_stmt_bind_param($stmt_stok, "is", $jumlah, $id_buku);
            mysqli_stmt_execute($stmt_stok);

            $hapus = "DELETE FROM buku_masuk WHERE id_buku_masuk = ?";
            $stmt_hapus = mysqli_prepare($koneksi, $hapus);
            mysqli_stmt_bind_param($stmt_hapus, "s", $id_buku_masuk);
            mysqli_stmt_execute($stmt_hapus);

            mysqli_commit($koneksi);

            header("Location: buku_masuk.php?status=hapus");
            exit;
        } catch (Exception $e) {
            mysqli_rollback($koneksi);

            header("Location: buku_masuk.php?status=gagal");
            exit;
        }
    }
}

header("Location: buku_masuk.php?status=gagal");
exit;