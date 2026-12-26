<?php
include "koneksi.php";

// ambil nomor kereta dari parameter GET
$id = $_GET['id'] ?? '';

$stmt = mysqli_prepare($koneksi, "SELECT * FROM kereta WHERE id_kereta = ?"); //nyari data kereta yang dipencet di alldata.php
mysqli_stmt_bind_param($stmt, "s", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// jika nomornya gaada stopin aja bray
if (!$data) {
    die ("Data tidak ditemukan. <a href='alldata.php'>Kembali</a>");
}

$berikutnya = date('d-m-Y', strtotime($data['perawatan'] . ' +1 year'));

// daftar yang mau ditampilin: nama kolom database label di layar
$kolom = [
    "id_kereta" => "Nomor Kereta",
    "keterangan" => "Keterangan",
    "depo_kereta" => "Depo Induk",
    "penggerak" => "Tipe Penggerak",
    "jenis" => "Tipe Kereta",
    "th_dinas" => "Tahun Dinas",
    "kapasitas" => "Kapasitas Penumpang",
    "perawatan" => "Perawatan Terakhir",
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kereta</title>
    <link rel="stylesheet" href="styledet.css?v=2">
</head>
<body class="detail-page">
    <img class="logo" src="images/logoperusahaan.png" alt="Logo SIARKA">
    <H1>Detail Kereta</H1>
    <!-- kalo mau kembali ke alldata.php -->
    <a href="alldata.php">⬅ Kembali</a>

    <p>
        <?php if ($data['gambar']) { ?>
        <img src="gambar/<?= htmlspecialchars($data['gambar']) ?>" alt="Foto lokomotif" width="300">
    <?php } else { ?>
        Belum ada foto.
    <?php } ?>
    </p>

    <table border="1" cellpadding="6" cellspacing="0">
        <?php foreach ($kolom as $nama => $label) { ?>
        <tr>
            <th align="left"><?= $label ?></th>
            <td><?= htmlspecialchars($data[$nama] ?? '-') ?></td>
        </tr>
        <?php } ?>
        <tr>
            <th align="left">Perawatan Berikutnya</th>
            <td><?= $berikutnya ?></td>
        </tr>
        <tr>
            <th align="left">Status</th>
            <td><?= htmlspecialchars($data['status'] ?? '-') ?></td>
        </tr>
    </table>
</body>
</html>