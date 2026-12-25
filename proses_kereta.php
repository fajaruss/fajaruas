<?php 
include 'koneksi.php';

if (!isset($_POST['submit'])) {
    header("Location: tambahdatakereta.php");
    exit ();
}

// upload gambarr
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

// nyimpeennn ke databasenyaaa
$stmt = mysqli_prepare($koneksi, "INSERT INTO kereta (id_kereta, keterangan, depo_kereta, penggerak, jenis, th_dinas, kapasitas, perawatan, status, 
gambar) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

mysqli_stmt_bind_param($stmt, "sssssissss", $_POST['id_kereta'], $_POST['keterangan'], $_POST['depo_kereta'], $_POST['penggerak'],
    $_POST['jenis'], $_POST['th_dinas'], $_POST['kapasitas'], $_POST['perawatan'], $_POST['status'], $gambar);

mysqli_stmt_execute($stmt);

header("Location: alldata.php?success=kereta");
exit();
?>