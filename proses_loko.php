<?php
include "koneksi.php";

if (!isset($_POST['submit'])) {
    header("Location: tambahdataloko.php");
    exit();
}

// upload gambar (jadiin template aja wwkwkw)
$gambar = null;
$error = $_FILES['gambar']['error'];

if ($error !== UPLOAD_ERR_NO_FILE) {
    if ($error !== UPLOAD_ERR_OK || $_FILES['gambar']['size'] > 2 * 1024 * 1024) {
        die("Upload gagal. Maksimal Upload 2 MB.");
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
$stmt = mysqli_prepare($koneksi, "INSERT INTO lokomotif (id_loko, depo_loko, penggerak, th_dinas, perawatan, status, keterangan, gambar)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

if (!$stmt) {
    die("Gagal menyiapkan query: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($stmt, "sssissss", $_POST['id_loko'], $_POST['depo_loko'], $_POST['penggerak'],
    $_POST['th_dinas'], $_POST['perawatan'], $_POST['status'], $_POST['keterangan'], $gambar);

if (!mysqli_stmt_execute($stmt)) {
    die("Gagal menyimpan data lokomotif: " . mysqli_stmt_error($stmt));
}

header("Location: alldata.php?success=lokomotif");
exit();
?>