<?php
include "koneksi.php";

function tampilTabel($koneksi, $judul, $tabel, $id, $kolom, $file) {
    $hasil = mysqli_query($koneksi, "SELECT * FROM $tabel ORDER BY $id DESC");

    // class pada CSS
    echo "<section class='bagian bagian-$file' id='data-$file'>";
    echo "<div class='panel'>";
    echo "<div class='panel-atas'>";
    echo "<h2>Data $judul</h2>";
    echo "<a class='tambah' href='tambahdata$file.php'>+ Tambah Data $judul</a>";
    echo "</div>";
    echo "<div class='geser'><table>";

    // judul kolom
    echo "<tr><th>No</th>";
    foreach ($kolom as $label) {
        echo "<th>$label</th>";
    }
    echo "<th>Terakhir Perawatan</th><th>Perawatan Berikutnya</th><th>Status</th><th>Aksi</th></tr>";

    if (mysqli_num_rows($hasil) == 0) {
        $lebar = count($kolom) + 5;
        echo "<tr><td colspan='$lebar'>Belum ada data</td></tr>";
    }

    // isi data
    $no = 1;
    while ($row = mysqli_fetch_assoc($hasil)) {
        echo "<tr><td>" . $no++ . "</td>";
        foreach ($kolom as $nama => $label) {
            echo "<td>" . htmlspecialchars($row[$nama] ?? '') . "</td>";
        }

        $terakhir = strtotime($row['perawatan']);
        $berikutnya = strtotime($row['perawatan'] . ' +1 year');
        // kalo jadwalnya udah lewat, kasih class merah
        $kelas = ($berikutnya < strtotime('today')) ? "telat" : "";

        $link = urlencode($row[$id]);
        $nilai = htmlspecialchars($row[$id], ENT_QUOTES);

        echo "<td>" . date('d-m-Y', $terakhir) . "</td>";
        echo "<td class='$kelas'>" . date('d-m-Y', $berikutnya) . "</td>";
        echo "<td>" . htmlspecialchars($row['status'] ?? '') . "</td>";
        echo "<td class='aksi'>
                <a href='det_$file.php?id=$link'>Detail</a>
                <a href='edit_$file.php?id=$link'>Edit</a>
                <form action='del_$file.php' method='post'
                      onsubmit=\"return confirm('Hapus data $nilai?')\">
                    <input type='hidden' name='id' value='$nilai'>
                    <button type='submit'>Hapus</button>
                </form>
              </td></tr>";
    }

    echo "</table></div></div></section>";
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Armada</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="data">
    <header class="topbar">
        <h1>Data Armada</h1>
        <nav>
            <a href="index.html">Beranda</a>
            <a href="#data-loko">Lokomotif</a>
            <a href="#data-kereta">Kereta</a>
            <a href="#data-gerbong">Gerbong</a>
        </nav>
        <input type="text" id="cari" placeholder="🔍︎ Cari nomor, depo, status...">
    </header>

    <?php
    tampilTabel($koneksi, "Lokomotif", "lokomotif", "id_loko", [
        "id_loko" => "Nomor", "depo_loko" => "Depo", "penggerak" => "Penggerak",
        "th_dinas" => "Tahun Dinas"
    ], "loko");

    tampilTabel($koneksi, "Kereta", "kereta", "id_kereta", [
        "id_kereta" => "Nomor", "depo_kereta" => "Depo", "penggerak" => "Penggerak", "th_dinas" => "Tahun Dinas",
        "jenis" => "Tipe", "kapasitas" => "Kapasitas"
    ], "kereta");

    tampilTabel($koneksi, "Gerbong", "gerbong", "id_gerbong", [
        "id_gerbong" => "Nomor", "depo_gerbong" => "Depo", "jenis" => "Tipe", "th_dinas" => "Tahun Dinas",
        "muatan" => "Muatan (ton)"
    ], "gerbong");
    ?>

    <script src="script.js"></script>
</body>
</html>