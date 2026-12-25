<?php
include "koneksi.php";

if (!isset($_POST['submit'])) {
    header("Location: tambahdatagerbong.php");
    exit();
}

// upload gambar
$gambar = null;
$error = $_FILES['gambar']['error'];

if ($error !== UPLOAD_ERR_NO_FILE) {
    if ($error !== UPLOAD_ERR_OK || $_FILES['gambar']['size'] > 2 * 1024 * 1024) {
        die("Upload gagal. Maksimal 2 MB.");
    }

    $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png']) || !getimagesize($_FILES['gambar']['tmp_name'])) {
        die("File harus gambar JPG atau PNG.");
    }

    $gambar = uniqid() . "." . $ext;
    if (!move_uploaded_file($_FILES['gambar']['tmp_name'], "gambar/" . $gambar)) {
        die("Gagal menyimpan gambar.");
    }
}

// simpan ke database
$stmt = mysqli_prepare($koneksi, "INSERT INTO gerbong (id_gerbong, depo_gerbong, jenis, muatan, th_dinas, perawatan, status, keterangan, gambar)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

if (!$stmt) {
    die("Gagal menyiapkan query: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($stmt, "sssiissss",
    $_POST['id_gerbong'], $_POST['depo_gerbong'], $_POST['jenis'], $_POST['muatan'],
    $_POST['th_dinas'], $_POST['perawatan'], $_POST['status'], $_POST['keterangan'], $gambar);

if (!mysqli_stmt_execute($stmt)) {
    die("Gagal menyimpan data gerbong: " . mysqli_stmt_error($stmt));
}

header("Location: alldata.php?success=gerbong");
exit();