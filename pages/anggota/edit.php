<?php
include "../../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_anggota_lama = trim($_POST['id_anggota_lama']);
    $id_anggota = trim($_POST['id_anggota']);
    $nama_anggota = trim($_POST['nama_anggota']);
    $jenis_kelamin = trim($_POST['jenis_kelamin']);
    $tempat_lahir = trim($_POST['tempat_lahir']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jurusan = trim($_POST['jurusan']);
    $no_hp = trim($_POST['no_hp']);
    $email = trim($_POST['email']);
    $tanggal_daftar = $_POST['tanggal_daftar'];
    $status = trim($_POST['status']);
    $alamat = trim($_POST['alamat']);

    if ($id_anggota !== '' && $nama_anggota !== '') {
        if ($id_anggota !== $id_anggota_lama) {
            $cek = mysqli_prepare($koneksi, "SELECT id_anggota FROM anggota WHERE id_anggota = ?");
            mysqli_stmt_bind_param($cek, "s", $id_anggota);
            mysqli_stmt_execute($cek);
            $result = mysqli_stmt_get_result($cek);

            if (mysqli_num_rows($result) > 0) {
                header("Location: index.php?status=duplikat");
                exit;
            }
        }

        $query = "UPDATE anggota 
                  SET 
                    id_anggota = ?,
                    nama_anggota = ?,
                    jenis_kelamin = ?,
                    tempat_lahir = ?,
                    tanggal_lahir = ?,
                    jurusan = ?,
                    no_hp = ?,
                    email = ?,
                    tanggal_daftar = ?,
                    status = ?,
                    alamat = ?
                  WHERE id_anggota = ?";

        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param(
            $stmt,
            "ssssssssssss",
            $id_anggota,
            $nama_anggota,
            $jenis_kelamin,
            $tempat_lahir,
            $tanggal_lahir,
            $jurusan,
            $no_hp,
            $email,
            $tanggal_daftar,
            $status,
            $alamat,
            $id_anggota_lama
        );

        mysqli_stmt_execute($stmt);
    }
}

header("Location: index.php?status=edit");
exit;