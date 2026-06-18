<?php
include "../../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pengembalian = trim($_POST['id_pengembalian']);
    $id_peminjaman = trim($_POST['id_peminjaman']);
    $tanggal_kembali = $_POST['tanggal_kembali'];
    $denda_per_hari = 1000;

    if ($id_pengembalian !== '' && $id_peminjaman !== '' && $tanggal_kembali !== '') {
        $cek = mysqli_prepare($koneksi, "SELECT id_pengembalian FROM pengembalian WHERE id_pengembalian = ?");
        mysqli_stmt_bind_param($cek, "s", $id_pengembalian);
        mysqli_stmt_execute($cek);
        $result = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($result) > 0) {
            header("Location: pengembalian.php?status=duplikat");
            exit;
        }

        mysqli_begin_transaction($koneksi);

        try {
            $query_pinjam = "
                SELECT 
                    peminjaman.*
                FROM peminjaman
                WHERE peminjaman.id_peminjaman = ?
                AND peminjaman.status = 'dipinjam'
            ";

            $stmt_pinjam = mysqli_prepare($koneksi, $query_pinjam);
            mysqli_stmt_bind_param($stmt_pinjam, "s", $id_peminjaman);
            mysqli_stmt_execute($stmt_pinjam);

            $result_pinjam = mysqli_stmt_get_result($stmt_pinjam);

            if (mysqli_num_rows($result_pinjam) < 1) {
                mysqli_rollback($koneksi);
                header("Location: pengembalian.php?status=gagal");
                exit;
            }

            $data = mysqli_fetch_assoc($result_pinjam);

            $id_buku = $data['id_buku'];
            $tanggal_jatuh_tempo = $data['tanggal_jatuh_tempo'];

            $selisih_hari = (strtotime($tanggal_kembali) - strtotime($tanggal_jatuh_tempo)) / 86400;

            if ($selisih_hari > 0) {
                $status_keterlambatan = "terlambat";
                $denda = $selisih_hari * $denda_per_hari;
            } else {
                $status_keterlambatan = "tepat waktu";
                $denda = 0;
            }

            $query_pengembalian = "
                INSERT INTO pengembalian 
                    (id_pengembalian, id_peminjaman, tanggal_kembali, status_keterlambatan, denda)
                VALUES 
                    (?, ?, ?, ?, ?)
            ";

            $stmt_pengembalian = mysqli_prepare($koneksi, $query_pengembalian);
            mysqli_stmt_bind_param(
                $stmt_pengembalian,
                "ssssi",
                $id_pengembalian,
                $id_peminjaman,
                $tanggal_kembali,
                $status_keterlambatan,
                $denda
            );
            mysqli_stmt_execute($stmt_pengembalian);

            $update_peminjaman = "
                UPDATE peminjaman 
                SET status = 'dikembalikan'
                WHERE id_peminjaman = ?
            ";

            $stmt_update_pinjam = mysqli_prepare($koneksi, $update_peminjaman);
            mysqli_stmt_bind_param($stmt_update_pinjam, "s", $id_peminjaman);
            mysqli_stmt_execute($stmt_update_pinjam);

            $update_stok = "
                UPDATE buku 
                SET stok = stok + 1 
                WHERE id_buku = ?
            ";

            $stmt_stok = mysqli_prepare($koneksi, $update_stok);
            mysqli_stmt_bind_param($stmt_stok, "s", $id_buku);
            mysqli_stmt_execute($stmt_stok);

            mysqli_commit($koneksi);

            header("Location: pengembalian.php?status=tambah");
            exit;
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            header("Location: pengembalian.php?status=gagal");
            exit;
        }
    }
}

header("Location: pengembalian.php?status=gagal");
exit;