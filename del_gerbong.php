<?php
include "koneksi.php";

// kalo dibuka del_kategori tapi tanpa pencet tombol hapus, balikin
if (!isset($_POST['id'])) {
    header("Location: alldata.php");
    exit();
}

// nomor yang akan dihapus semuanya dari tombol hapus
$id = $_POST['id'];

// cari nama file gambar sebelum datanya ilang
$stmt = mysqli_prepare($koneksi, "SELECT gambar FROM gerbong WHERE id_gerbong = ?");
mysqli_stmt_bind_param($stmt, "s", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// hapus data dari database
$stmt = mysqli_prepare($koneksi, "DELETE FROM gerbong WHERE id_gerbong = ?");
mysqli_stmt_bind_param($stmt, "s", $id);
mysqli_stmt_execute($stmt);;

// delete file gambarnya kalo ada

if ($data && $data['gambar'] && file_exists("gambar/" . $data['gambar'])) {
    unlink("gambar/" . $data['gambar']);
}

header("Location: alldata.php?success=hapus");
exit();