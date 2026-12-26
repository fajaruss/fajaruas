<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Kereta</title>
    <link rel="stylesheet" href="styletambah.css?v=2">
</head>
<body class="form-page">
    <!-- FORMNYAAA -->
    <h1 class="tengah"><img class="logo" src="images/logoperusahaan.png"> Tambah Data Kereta </h1>
     <p></p>
     <form action="proses_kereta.php" method="post" enctype="multipart/form-data">
        <label for="id_kereta">Nomor Kereta</label>
        <input type="text" name="id_kereta" id="id_kereta" 
        required required maxlength="25">

        <label for="keterangan">Keterangan</label>
            <textarea name="keterangan" id="keterangan" rows="4" cols="40" maxlength="500"></textarea>
        <br>

        <br>
    <label for="depo_kereta">Asal Depo</label>
        <select name="depo_kereta" id="depo_kereta" required>
            <option value="">Pilih Depo Induk</option>
            <option value="JAKK (Jakarta Kota)">JAKK (Jakarta Kota)</option>
            <option value="CPN (Cipinang)">CPN (Cipinang)</option>
            <option value="BD (Bandung)">BD (Bandung)</option>
            <option value="CN (Cirebon)">CN (Cirebon)</option>
            <option value="SMC (Semarang Poncol)">SMC (Semarang Poncol)</option>
            <option value="PWT (Purwokerto)">PWT (Purwokerto)</option>
            <option value="KTA (Kutoarjo)">KTA (Kutoarjo)</option>
            <option value="YK (Yogyakarta)">YK (Yogyakarta)</option>
            <option value="SLO (Solo Balapan)">SLO (Solo Balapan)</option>
            <option value="MN (Madiun)">MN (Madiun)</option>
            <option value="BL (Blitar)">BL (Blitar)</option>
            <option value="SDT (Sidotopo)">SDT (Sidotopo)</option>
            <option value="SBI (Surabaya Pasarturi)">SBI (Surabaya Pasarturi)</option>
            <option value="ML (Malang)">ML (Malang)</option>
            <option value="JR (Jember)">JR (Jember)</option>
            <option value="KTG (Ketapang)">KTG (Ketapang)</option>
            <option value="MDN (Medan)">MDN (Medan)</option>
            <option value="PD (Padang)">PD (Padang)</option>
            <option value="KPT (Kertapati)">KPT (Kertapati)</option>
            <option value="TNK (Tanjungkarang)">TNK (Tanjungkarang)</option>
        </select>
        <br>
    <Label for="penggerak">Tipe Penggerak</Label>
        <select name="penggerak" id="penggerak" required>
            <option value="">Pilih Tipe Penggerak</option>
            <option value="Tidak Berpenggerak">Tidak Berpenggerak</option>
            <option value="Diesel Hidrolik">Diesel Hidrolik</option>
            <option value="Diesel Electric">Diesel Electric</option>
        </select>
        <br>
    <Label for="jenis">Tipe Kereta</Label>
        <select name="jenis" id="jenis" required>
            <option value="">Pilih Tipe Kereta</option>
            <option value="Eksekutif Mild Steel">Eksekutif Mild Steel</option>
            <option value="Eksekutif Modifikasi">Eksekutif Modifikasi</option>
            <option value="Eksekutif Stainless Steel">Eksekutif Stainless Steel</option>
            <option value="Eksekutif Stainless Steel New Generation">Eksekutif Stainless Steel New Generation</option>
            <option value="Panoramic">Panoramic</option>
            <option value="Bisnis Mild Steel">Bisnis Mild Steel</option>
            <option value="Ekonomi Mild Steel">Ekonomi Mild Steel</option>
            <option value="Ekonomi Modifikasi">Ekonomi Modifikasi</option>
            <option value="Ekonomi Kerakyatan">Ekonomi Kerakyatan</option>
            <option value="Ekonomi Stainless Steel">Ekonomi Stainless Steel</option>
            <option value="Ekonomi Stainless Steel New Generation">Ekonomi Stainless Steel New Generation</option>
            <option value="Petani dan Pedagang">Petani dan Pedagang</option>
            <option value="Sleeper">Sleeper</option>
            <option value="Wisata">Wisata</option>
            <option value="Lain-Lain">Lain-Lain</option>
        </select>
        <br>
    <label for="th_dinas">Tahun Mulai Dinas</label>
    <input type="number" name="th_dinas" id="th_dinas" required maxlength="4" min="1900" max="2026">
    <br>
    <label for="kapasitas">Kapasitas</label>
    <input type="number" name="kapasitas" id="kapasitas" required maxlength="4" min="0" max="325">
    <i>Max kapasitas 325 penumpang</i>
    <br>
    <Label for="perawatan">Tanggal Perawatan Besar Akhir</Label>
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
    <input type="file" name="gambar" id="gambar" accept="image/*">
    <button type="submit" name="submit">Tambah Data Kereta</button>
    </form>
</body>
</html>