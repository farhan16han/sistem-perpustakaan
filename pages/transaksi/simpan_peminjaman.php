<?php
include "../../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_peminjaman = trim($_POST['id_peminjaman']);
    $id_anggota = trim($_POST['id_anggota']);
    $id_buku = trim($_POST['id_buku']);
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_jatuh_tempo = $_POST['tanggal_jatuh_tempo'];

    if ($id_peminjaman !== '' && $id_anggota !== '' && $id_buku !== '' && $tanggal_pinjam !== '' && $tanggal_jatuh_tempo !== '') {
        $cek = mysqli_prepare($koneksi, "SELECT id_peminjaman FROM peminjaman WHERE id_peminjaman = ?");
        mysqli_stmt_bind_param($cek, "s", $id_peminjaman);
        mysqli_stmt_execute($cek);
        $result = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($result) > 0) {
            header("Location: peminjaman.php?status=duplikat");
            exit;
        }

        mysqli_begin_transaction($koneksi);

        try {
            $cek_stok = "SELECT stok FROM buku WHERE id_buku = ?";
            $stmt_cek = mysqli_prepare($koneksi, $cek_stok);
            mysqli_stmt_bind_param($stmt_cek, "s", $id_buku);
            mysqli_stmt_execute($stmt_cek);

            $result_stok = mysqli_stmt_get_result($stmt_cek);
            $data_buku = mysqli_fetch_assoc($result_stok);

            if (!$data_buku || $data_buku['stok'] <= 0) {
                mysqli_rollback($koneksi);
                header("Location: peminjaman.php?status=stok_habis");
                exit;
            }

            $query = "INSERT INTO peminjaman 
                        (id_peminjaman, id_anggota, id_buku, tanggal_pinjam, tanggal_jatuh_tempo, status)
                      VALUES 
                        (?, ?, ?, ?, ?, 'dipinjam')";

            $stmt = mysqli_prepare($koneksi, $query);
            mysqli_stmt_bind_param(
                $stmt,
                "sssss",
                $id_peminjaman,
                $id_anggota,
                $id_buku,
                $tanggal_pinjam,
                $tanggal_jatuh_tempo
            );
            mysqli_stmt_execute($stmt);

            $update_stok = "UPDATE buku SET stok = stok - 1 WHERE id_buku = ?";
            $stmt_stok = mysqli_prepare($koneksi, $update_stok);
            mysqli_stmt_bind_param($stmt_stok, "s", $id_buku);
            mysqli_stmt_execute($stmt_stok);

            mysqli_commit($koneksi);

            header("Location: peminjaman.php?status=tambah");
            exit;
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            header("Location: peminjaman.php?status=gagal");
            exit;
        }
    }
}

header("Location: peminjaman.php?status=gagal");
exit;