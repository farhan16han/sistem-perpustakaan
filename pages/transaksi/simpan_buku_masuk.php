<?php
include "../../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_buku_masuk = trim($_POST['id_buku_masuk']);
    $id_buku = trim($_POST['id_buku']);
    $tanggal_masuk = $_POST['tanggal_masuk'];
    $jumlah = $_POST['jumlah'];
    $keterangan = trim($_POST['keterangan']);

    if ($id_buku_masuk !== '' && $id_buku !== '' && $tanggal_masuk !== '' && $jumlah > 0) {
        $cek = mysqli_prepare($koneksi, "SELECT id_buku_masuk FROM buku_masuk WHERE id_buku_masuk = ?");
        mysqli_stmt_bind_param($cek, "s", $id_buku_masuk);
        mysqli_stmt_execute($cek);
        $result = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($result) > 0) {
            header("Location: buku_masuk.php?status=duplikat");
            exit;
        }

        mysqli_begin_transaction($koneksi);

        try {
            $query = "INSERT INTO buku_masuk 
                        (id_buku_masuk, id_buku, tanggal_masuk, jumlah, keterangan)
                      VALUES 
                        (?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($koneksi, $query);
            mysqli_stmt_bind_param($stmt, "sssis", $id_buku_masuk, $id_buku, $tanggal_masuk, $jumlah, $keterangan);
            mysqli_stmt_execute($stmt);

            $update_stok = "UPDATE buku SET stok = stok + ? WHERE id_buku = ?";
            $stmt_stok = mysqli_prepare($koneksi, $update_stok);
            mysqli_stmt_bind_param($stmt_stok, "is", $jumlah, $id_buku);
            mysqli_stmt_execute($stmt_stok);

            mysqli_commit($koneksi);

            header("Location: buku_masuk.php?status=tambah");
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