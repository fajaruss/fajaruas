<?php
include "koneksi.php";

$id = $_GET['id'] ?? '';

$stmt = mysqli_prepare($koneksi, "SELECT * FROM gerbong WHERE id_gerbong = ?");
if (!$stmt) {
    die("Gagal menyiapkan query: " . mysqli_error($koneksi));
}
mysqli_stmt_bind_param($stmt, "s", $id);
if (!mysqli_stmt_execute($stmt)) {
    die("Gagal mengambil data gerbong: " . mysqli_stmt_error($stmt));
}
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    die("Data gerbong tidak ditemukan. <a href='alldata.php'>Kembali</a>");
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
    $depo_gerbong = $_POST['depo_gerbong'];
    $jenis = $_POST['jenis'];
    $muatan = (int) $_POST['muatan'];
    $perawatan = $_POST['perawatan'];
    $status = $_POST['status'];

    $stmt = mysqli_prepare($koneksi, "UPDATE gerbong SET
        depo_gerbong = ?, jenis = ?, muatan = ?, perawatan = ?,
        status = ?, keterangan = ?, gambar = ?
        WHERE id_gerbong = ?");
    if (!$stmt) {
        die("Gagal menyiapkan query: " . mysqli_error($koneksi));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ssisssss",
        $depo_gerbong,
        $jenis,
        $muatan,
        $perawatan,
        $status,
        $keterangan,
        $gambar,
        $id
    );
    if (!mysqli_stmt_execute($stmt)) {
        die("Gagal menyimpan perubahan gerbong: " . mysqli_stmt_error($stmt));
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
    <title>Edit Data Gerbong</title>
    <link rel="stylesheet" href="styletambah.css?v=2">
</head>
<body class="form-page">
    <img class="logo" src="images/logoperusahaan.png" alt="Logo SIARKA">
    <h1>Edit Data Gerbong</h1>
    <a href="alldata.php">⬅ Kembali</a>
    <form method="post" enctype="multipart/form-data">
        <label for="keterangan">Keterangan</label>
        <textarea name="keterangan" id="keterangan" rows="4" cols="40" maxlength="50"><?= htmlspecialchars($data['keterangan'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        <br>

        <label for="depo_gerbong">Asal Depo</label>
        <select name="depo_gerbong" id="depo_gerbong" required>
            <?php pilihan([
                "JAKG (Jakarta Gudang)", "BD (Bandung)", "CNP (Cirebon Prujakan)",
                "SMC (Semarang Poncol)", "CP (Cilacap)", "RWL (Rewulu)",
                "MN (Madiun)", "SDT (Sidotopo)", "JR (Jember)",
                "MDN (Medan)", "PD (Padang)", "KPT (Kertapati)",
                "TMB (Tanjung Enim Baru)", "THN (Tarahan)",
                "SBI (Surabaya Pasarturi)", "TNK (Tanjungkarang)"
            ], $data['depo_gerbong']); ?>
        </select>
        <br>

        <label for="jenis">Tipe Gerbong</label>
        <select name="jenis" id="jenis" required>
            <?php pilihan([
                "Gerbong Datar", "Gerbong Tertutup", "Gerbong Terbuka",
                "Gerbong Ketel (Tangki)", "Gerbong Kricak", "Lain-Lain"
            ], $data['jenis']); ?>
        </select>
        <br>

        <label for="muatan">Kapasitas Muatan (ton)</label>
        <input type="number" name="muatan" id="muatan" min="0" max="100"
               value="<?= htmlspecialchars($data['muatan'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
        <br>

        <label for="perawatan">Tanggal Perawatan Besar Akhir</label>
        <input type="date" name="perawatan" id="perawatan"
               value="<?= htmlspecialchars($data['perawatan'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
        <br>

        <label for="status">Status</label>
        <select name="status" id="status" required>
            <?php pilihan([
                "Aktif", "Perawatan", "Perawatan Pasca Kecelakaan", "Afkir"
            ], $data['status']); ?>
        </select>
        <br>

        <label for="gambar">Gambar (kosongkan jika tidak diubah)</label>
        <input type="file" name="gambar" id="gambar" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
        <button type="submit" name="submit">Simpan Perubahan</button>
    </form>
</body>
</html>
