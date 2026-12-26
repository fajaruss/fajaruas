<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Lokomotif</title>
    <link rel="stylesheet" href="styletambah.css?v=2">
</head>
<body class="form-page">
    <!-- FORMNYAAA -->
     <h1 class="tengah"><img class="logo" src="images/logoperusahaan.png"> Tambah Data Lokomotif </h1>
     <p></p>
     <form action="proses_loko.php" method="post" enctype="multipart/form-data">
        <label for="id_loko">Nomor Lokomotif</label>
        <input type="text" name="id_loko" id="id_loko" 
        required maxlength="20">
        <br>

        <label for="keterangan">Keterangan</label>
            <textarea name="keterangan" id="keterangan" rows="4" cols="40" maxlength="500"></textarea>
        <br>

    <label for="depo_loko">Asal Depo Lokomotif</label>
        <select name="depo_loko" id="depo_loko" required>
            <option value="CPN (Cipinang)">CPN (Cipinang)</option>
            <option value="BD (Bandung)">BD (Bandung)</option>
            <option value="CN (Cirebon)">CN (Cirebon)</option>
            <option value="PWT (Purwokerto)">PWT (Purwokerto)</option>
            <option value="SMC (Semarang Poncol)">SMC (Semarang Poncol)</option>
            <option value="YK (Yogyakarta)">YK (Yogyakarta)</option>
            <option value="MN (Madiun)">MN (Madiun)</option>
            <option value="KTG (Ketapang)">KTG (Ketapang)</option>
            <option value="SDT (Sidotopo)">SDT (Sidotopo)</option>
            <option value="BL (Blitar)">BL (Blitar)</option>
            <option value="JR (Jember)">JR (Jember)</option>
            <option value="MDN (Medan)">MDN (Medan)</option>
            <option value="PD (Padang)">PD (Padang)</option>
            <option value="KPT (Kertapati)">KPT (Kertapati)</option>
            <option value="TNK (Tanjungkarang)">TNK (Tanjungkarang)</option>
            <option value="THN (Tarahan)">THN (Tarahan)</option>
        </select>
        <br>
    <Label for="penggerak">Tipe Penggerak</Label>
        <select name="penggerak" id="penggerak" required>
            <option value="">Pilih Tipe Penggerak</option>
            <option value="Diesel Hidrolik">Diesel Hidrolik</option>
            <option value="Diesel Electric">Diesel Electric</option>
            <option value="Uap">Uap</option>
        </select>
        <br>
    <label for="th_dinas">Tahun Mulai Dinas</label>
    <input type="number" name="th_dinas" id="th_dinas" required min="1900" max="2026">
    <br>
    <Label for="perawatan">Tanggal Perawatan Akhir</Label>
    <input type="date" name="perawatan" id="perawatan" required>
    <br>
    <label for="status">Status</label>
    <select name="status" id="status" required>
        <option value="">Pilih Status</option>
        <option value="Aktif">Aktif</option>
        <option value="Aktif (PLB)">Aktif (PLB)</option>
        <option value="Perawatan">Perawatan</option>
        <option value="Perawatan Pasca Kecelakaan">Perawatan Pasca Kecelakaan</option>
        <option value="Afkir">Afkir</option>
    </select>
    <br>
    <label for="gambar">Gambar</label>
    <input type="file" name="gambar" id="gambar" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
    <button type="submit" name="submit">Tambah Data Lokomotif</button>
    </form>
</body>
</html>