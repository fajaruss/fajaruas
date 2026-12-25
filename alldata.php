<?php
include "koneksi.php";

function tampilTabel($koneksi, $judul, $tabel, $id, $kolom, $file) {
    $hasil = mysqli_query($koneksi, "SELECT * FROM $tabel ORDER BY $id DESC ");

    // otomatis nyesuain judul atau yang pertama misal Lokomotif ya nanti bakal keluar judul nya sama + Tambah Data Lokomotif
    echo "<h2>Data $judul</h2>";
    echo "<a href='tambahdata$file.php'>+ Tambah Data $judul</a>";
    echo "<table border='1' cellpadding='6' cellspacing='0'>";

    // judul kolom
    echo "<tr><th>No</th>";
    foreach ($kolom as $label) {
        echo "<th>$label</th>";
    }
    echo "<th>Perawatan Berikutnya</th><th>Status</th><th>Aksi</th></tr>";

    if (mysqli_num_rows($hasil) == 0) {
        $lebar = count($kolom) + 4;
        echo "<tr><td colspan='$lebar'>No Train Data</td></tr>";
    }

    // isi data
    $no = 1;
    while ($row = mysqli_fetch_assoc($hasil)) {
        echo "<tr><td>" . $no++ . "</td>";

        foreach ($kolom as $nama => $label) {
            echo "<td>" . htmlspecialchars($row[$nama] ?? '') . "</td>";
        }

        // otomatis muncul setelah setahun dari perawatan besar
        $berikutnya = date('d-m-Y', strtotime($row['perawatan'] . ' +1 year'));
        $link = urlencode($row[$id]);
        $nilai = htmlspecialchars($row[$id], ENT_QUOTES);

        echo "<td>$berikutnya</td>";
        echo "<td>" . htmlspecialchars($row['status'] ?? '') . "</td>";
        echo "<td class='aksi'>
                <a href='det_$file.php?id=$link'>Detail</a>
                <a href='edit_$file.php?id=$link'>Edit</a>
                <form action='del_$file.php' method='post' style='display:inline' 
                      onsubmit=\"return confirm('Hapus data $nilai?')\">
                    <input type='hidden' name='id' value='$nilai'>
                    <button type='submit'>Hapus</button>
                </form>
              </td></tr>";
    }

    echo "</table>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Armada</title>
</head>
<script src="script.js"></script>
<body>
    <h1 class="text-center">Data Armada Kereta Api</h1> <hr>
    <input type="text" id="cari" size="60" placeholder="🔍︎ Cari nomor, depo, tipe, status...">

    <?php
    tampilTabel($koneksi, "Lokomotif", "lokomotif", "id_loko", [
        "id_loko" => "Nomor Lokomotif", "depo_loko" => "Depo", "penggerak" => "Tipe Penggerak",
        "th_dinas" => "Tahun Dinas", "perawatan" => "Terakhir Perawatan"
    ], "loko");

    tampilTabel($koneksi, "Kereta", "kereta", "id_kereta", [
        "id_kereta" => "Nomor Kereta", "depo_kereta" => "Depo", "penggerak" => " Tipe Penggerak", "jenis" => "Tipe",
        "kapasitas" => "Kapasitas PNP", "perawatan" => "Terakhir Perawatan"
    ], "kereta");

    tampilTabel($koneksi, "Gerbong", "gerbong", "id_gerbong", [
        "id_gerbong" => "Nomor Gerbong", "depo_gerbong" => "Depo", "jenis" => "Tipe",
        "muatan" => "Muatan (ton)", "perawatan" => "Terakhir Perawatan"
    ], "gerbong");
    ?>
</body>
</html>