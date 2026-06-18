<?php
include "../../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_buku = trim($_POST['id_buku']);
    $judul_buku = trim($_POST['judul_buku']);
    $id_kategori = $_POST['id_kategori'];
    $id_penulis = $_POST['id_penulis'];
    $id_penerbit = $_POST['id_penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $stok = $_POST['stok'];
    $lokasi_rak = trim($_POST['lokasi_rak']);

    if ($id_buku !== '' && $judul_buku !== '') {
        $cek = mysqli_prepare($koneksi, "SELECT id_buku FROM buku WHERE id_buku = ?");
        mysqli_stmt_bind_param($cek, "s", $id_buku);
        mysqli_stmt_execute($cek);
        $result = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($result) > 0) {
            header("Location: index.php?status=duplikat");
            exit;
        }

        $query = "INSERT INTO buku 
                    (id_buku, judul_buku, id_kategori, id_penulis, id_penerbit, tahun_terbit, stok, lokasi_rak)
                  VALUES 
                    (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param(
            $stmt,
            "ssiiiiis",
            $id_buku,
            $judul_buku,
            $id_kategori,
            $id_penulis,
            $id_penerbit,
            $tahun_terbit,
            $stok,
            $lokasi_rak
        );

        mysqli_stmt_execute($stmt);
    }
}

header("Location: index.php?status=tambah");
exit;