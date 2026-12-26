<?php 
include "koneksi.php";

// nomor loko dari alldata.php yang dikirim lewat edit
$id = $_GET['id'] ?? '';

// get old data
$stmt =  mysqli_prepare($koneksi, "SELECT * FROM lokomotif WHERE id_loko = ?");
mysqli_stmt_bind_param($stmt, "s", $id); //btw fungsi param nya buat ngehindarin sql injection
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// simpan e dipejet
if (isset($_POST['submit'])) {
    $gambar = $data["gambar"];

    // if ada gambar baru, simpan aj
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

    // simpan perubahan kalo ada yang mau diubah
    $stmt = mysqli_prepare($koneksi, "UPDATE lokomotif SET keterangan = ?,
    depo_loko = ?,
    penggerak = ?,
    perawatan = ?,
    status = ?,
    gambar = ? WHERE id_loko = ?");
    mysqli_stmt_bind_param($stmt, "sssssss",
    $_POST['keterangan'],
    $_POST['depo_loko'],
    $_POST['penggerak'],
    $_POST['perawatan'], 
    $_POST['status'],
    $gambar, $id);
    mysqli_stmt_execute($stmt);

    // delete gambar lama misal kalo ditimpa yahhahahahyukkk
    if ($data && $data['gambar'] && $gambar !== $data['gambar'] && file_exists("gambar/" . $data ['gambar'])) {
        unlink("gambar/" . $data['gambar']);
    }

    header("Location: alldata.php?success=edit");
    exit();
}

// dropdown tanpa harus ngisi pilihan a.k.a otomatos
function pilihan($daftar, $terpilih) {
    echo "<option value=''>-- Pilih --</option>";
    foreach ($daftar as $item) {
        $selected = ($item == $terpilih) ? "selected" : "";
        echo "<option value='$item' $selected>$item</option>";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Lokomotif</title>
    <link rel="stylesheet" href="styletambah.css?v=2">
</head>
<body class= "form-page">
    <img class="logo" src="images/logoperusahaan.png" alt="Logo SIARKA">
    <h1>Edit Data Lokomotif</h1>
    <a href="alldata.php">⬅ Kembali</a>
    <form method="post" enctype="multipart/form-data">
        <label for="keterangan">Keterangan</label>
            <textarea name="keterangan" id="keterangan" rows="4" cols="40" maxlength="500"><?= htmlspecialchars ($data['keterangan'] ?? '')?></textarea>
        <br>

    <label for="depo_loko">Asal Depo Lokomotif</label>
        <select name="depo_loko" id="depo_loko" required>
        <?php pilihan(["CPN (Cipinang)", "BD (Bandung)", "CN (Cirebon)", "PWT (Purwokerto)",
                "SMC (Semarang Poncol)", "YK (Yogyakarta)", "MN (Madiun)", "KTG (Ketapang)",
                "SDT (Sidotopo)", "BL (Blitar)", "JR (Jember)", "MDN (Medan)", "PD (Padang)",
                "KPT (Kertapati)", "TNK (Tanjungkarang)", "THN (Tarahan)"], $data['depo_loko']); ?>
        </select>
        <br>
    <label for="penggerak">Tipe Penggerak</label>
        <select name="penggerak" id="penggerak" required>
            <?php pilihan(["Diesel Hidrolik", "Diesel Electric", "Uap"], $data['penggerak']); ?>
        </select>
    <br>
    <Label for="perawatan">Tanggal Perawatan Akhir</Label>
    <input type="date" name="perawatan" value="<?= htmlspecialchars($data['perawatan']) ?>" required>
    <br>
    <label for="status">Status</label>
        <select name="status" id="status" required>
            <?php pilihan(["Aktif",
            "Aktif (PLB)",
            "Perawatan",
            "Perawatan Pasca Kecelakaan",
            "Afkir"], $data['status']); ?>
        </select>
    <br>
    <label for="gambar">Gambar (Boleh dikosongkan jika tak ada perubahan)</label>
    <input type="file" name="gambar" id="gambar" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
    <button type="submit" name="submit">Simpan Data Perubahan</button>
    </form>
</body>
</html>

