<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Gerbong</title>
    <link rel="stylesheet" href="styletambah.css?v=2">
</head>
<body class="form-page">
    <!-- FORMNYAAA -->
    <h1 class="tengah"><img class="logo" src="images/logoperusahaan.png"> Tambah Data Gerbong</h1>
    <form action="proses_gerbong.php" method="post" enctype="multipart/form-data">
        <label for="id_gerbong">Nomor Gerbong</label>
        <input type="text" name="id_gerbong" id="id_gerbong" maxlength="25" required>
        <br>

         <label for="keterangan">Keterangan</label>
            <textarea name="keterangan" id="keterangan" rows="4" cols="40" maxlength="500"></textarea>
        <br>

        <label for="depo_gerbong">Asal Depo</label>
        <select name="depo_gerbong" id="depo_gerbong" required>
            <option value="">Pilih Depo Induk</option>
            <option value="JAKG (Jakarta Gudang)">JAKG (Jakarta Gudang)</option>
            <option value="BD (Bandung)">BD (Bandung)</option>
            <option value="CNP (Cirebon Prujakan)">CNP (Cirebon Prujakan)</option>
            <option value="SMC (Semarang Poncol)">SMC (Semarang Poncol)</option>
            <option value="CP (Cilacap)">CP (Cilacap)</option>
            <option value="RWL (Rewulu)">RWL (Rewulu)</option>
            <option value="MN (Madiun)">MN (Madiun)</option>
            <option value="SDT (Sidotopo)">SDT (Sidotopo)</option>
            <option value="JR (Jember)">JR (Jember)</option>
            <option value="MDN (Medan)">MDN (Medan)</option>
            <option value="PD (Padang)">PD (Padang)</option>
            <option value="KPT (Kertapati)">KPT (Kertapati)</option>
            <option value="TMB (Tanjung Enim Baru)">TMB (Tanjung Enim Baru)</option>
            <option value="THN (Tarahan)">THN (Tarahan)</option>
            <option value="SBI (Surabaya Pasarturi)">SBI (Surabaya Pasarturi)</option>
            <option value="TNK (Tanjungkarang)">TNK (Tanjungkarang)</option>
        </select>
        <br>

        <label for="jenis">Tipe Gerbong</label>
        <select name="jenis" id="jenis" required>
            <option value="">Pilih Tipe Gerbong</option>
            <option value="Gerbong Datar">Gerbong Datar</option>
            <option value="Gerbong Tertutup">Gerbong Tertutup</option>
            <option value="Gerbong Terbuka">Gerbong Terbuka</option>
            <option value="Gerbong Ketel (Tangki)">Gerbong Ketel (Tangki)</option>
            <option value="Gerbong Kricak">Gerbong Kricak</option>
            <option value="Lain-Lain">Lain-Lain</option>
        </select>
        <br>

        <label for="muatan">Kapasitas Muatan (ton)</label>
        <input type="number" name="muatan" id="muatan" min="0" max="100" required>
        <br>

        <label for="th_dinas">Tahun Mulai Dinas</label>
        <input type="number" name="th_dinas" id="th_dinas" min="1900" max="2026" required>
        <br>

        <label for="perawatan">Tanggal Perawatan Besar Akhir</label>
        <input type="date" name="perawatan" id="perawatan" required>
        <br>

        <label for="status">Status</label>
        <select name="status" id="status" required>
            <option value="">Pilih Status</option>
            <option value="Aktif">Aktif</option>
            <option value="Perawatan">Perawatan</option>
            <option value="Perawatan Pasca Kecelakaan">Perawatan Pasca Kecelakaan</option>
            <option value="Afkir">Afkir</option>
        </select>
        <br>

        <label for="gambar">Gambar</label>
        <input type="file" name="gambar" id="gambar" accept="image/*">
        <br>

        <button type="submit" name="submit">Tambah Data Gerbong</button>
    </form>
</body>
</html>