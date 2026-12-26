<?php
include "koneksi.php";

$id = $_GET['id'] ?? '';

$stmt = mysqli_prepare($koneksi, "SELECT * FROM kereta WHERE id_kereta = ?");
if (!$stmt) {
    die("Gagal menyiapkan query: " . mysqli_error($koneksi));
}
mysqli_stmt_bind_param($stmt, "s", $id);
if (!mysqli_stmt_execute($stmt)) {
    die("Gagal mengambil data kereta: " . mysqli_stmt_error($stmt));
}
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    die("Data kereta tidak ditemukan. <a href='alldata.php'>Kembali</a>");
}

if (isset($_POST['submit'])) {
    $gambar = $data['gambar'];

    if ($_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK || $_FILES['gambar']['size'] > 2 * 1024 * 1024) {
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

    $keterangan = $_POST['keterangan'];
    $depo_kereta = $_POST['depo_kereta'];
    $penggerak = $_POST['penggerak'];
    $jenis = $_POST['jenis'];
    $kapasitas = (int) $_POST['kapasitas'];
    $perawatan = $_POST['perawatan'];
    $status = $_POST['status'];

    $stmt = mysqli_prepare($koneksi, "UPDATE kereta SET
        keterangan = ?, depo_kereta = ?, penggerak = ?, jenis = ?,
        kapasitas = ?, perawatan = ?, status = ?, gambar = ?
        WHERE id_kereta = ?");
    if (!$stmt) {
        die("Gagal menyiapkan query: " . mysqli_error($koneksi));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ssssissss",
        $keterangan,
        $depo_kereta,
        $penggerak,
        $jenis,
        $kapasitas,
        $perawatan,
        $status,
        $gambar,
        $id
    );
    if (!mysqli_stmt_execute($stmt)) {
        die("Gagal menyimpan perubahan kereta: " . mysqli_stmt_error($stmt));
    }

    if ($data['gambar'] && $gambar !== $data['gambar'] && file_exists("gambar/" . $data['gambar'])) {
        unlink("gambar/" . $data['gambar']);
    }

    header("Location: alldata.php?success=edit");
    exit();
}

function pilihan($daftar, $terpilih) {
    foreach ($daftar as $item) {
        $nilai = htmlspecialchars($item, ENT_QUOTES, 'UTF-8');
        $selected = ($item === $terpilih) ? "selected" : "";
        echo "<option value='$nilai' $selected>$nilai</option>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Kereta</title>
    <link rel="stylesheet" href="styletambah.css?v=2">
</head>
<body class="form-page">
    <img class="logo" src="images/logoperusahaan.png" alt="Logo SIARKA">
    <h1>Edit Data Kereta</h1>
    <a href="alldata.php">⬅ Kembali</a>
    <form method="post" enctype="multipart/form-data">
        <label for="keterangan">Keterangan</label>
        <textarea name="keterangan" id="keterangan" rows="4" cols="40" maxlength="500"><?= htmlspecialchars($data['keterangan'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        <br>

        <label for="depo_kereta">Asal Depo</label>
        <select name="depo_kereta" id="depo_kereta" required>
            <?php pilihan([
                "JAKK (Jakarta Kota)", "CPN (Cipinang)", "BD (Bandung)", "CN (Cirebon)",
                "SMC (Semarang Poncol)", "PWT (Purwokerto)", "KTA (Kutoarjo)", "YK (Yogyakarta)",
                "SLO (Solo Balapan)", "MN (Madiun)", "BL (Blitar)",
                "SDT (Sidotopo)", "SBI (Surabaya Pasarturi)", "ML (Malang)",
                "JR (Jember)", "KTG (Ketapang)",
                "MDN (Medan)", "PD (Padang)", "KPT (Kertapati)", "TNK (Tanjungkarang)"
            ], $data['depo_kereta']); ?>
        </select>
        <br>

        <label for="penggerak">Tipe Penggerak</label>
        <select name="penggerak" id="penggerak" required>
            <?php pilihan(["Tidak Berpenggerak", "Diesel Hidrolik", "Diesel Electric"], $data['penggerak']); ?>
        </select>
        <br>

        <label for="jenis">Tipe Kereta</label>
        <select name="jenis" id="jenis" required>
            <?php pilihan([
                "Eksekutif Mild Steel", "Eksekutif Modifikasi", "Eksekutif Stainless Steel",
                "Eksekutif Stainless Steel New Generation", "Panoramic", "Bisnis Mild Steel",
                "Ekonomi Mild Steel", "Ekonomi Modifikasi", "Ekonomi Kerakyatan",
                "Ekonomi Stainless Steel", "Ekonomi Stainless Steel New Generation",
                "Petani dan Pedagang", "Sleeper", "Wisata", "Lain-Lain"
            ], $data['jenis']); ?>
        </select>
        <br>

        <label for="kapasitas">Kapasitas</label>
        <input type="number" name="kapasitas" id="kapasitas" min="0" max="325"
               value="<?= htmlspecialchars($data['kapasitas'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
        <i>Max kapasitas 325 penumpang</i>
        <br>

        <label for="perawatan">Tanggal Perawatan Besar Akhir</label>
        <input type="date" name="perawatan" id="perawatan"
               value="<?= htmlspecialchars($data['perawatan'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
        <br>

        <label for="status">Status</label>
        <select name="status" id="status" required>
            <?php pilihan([
                "Aktif", "Aktif (PLB)", "Perawatan",
                "Perawatan Pasca Kecelakaan", "Afkir"
            ], $data['status']); ?>
        </select>
        <br>

        <label for="gambar">Gambar (kosongkan jika tidak diubah)</label>
        <input type="file" name="gambar" id="gambar" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
        <button type="submit" name="submit">Simpan Perubahan</button>
    </form>
</body>
</html>
