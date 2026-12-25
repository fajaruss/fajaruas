const params = new URLSearchParams(window.location.search);
const pesan = params.get("success");

if (["lokomotif", "kereta", "gerbong"].includes(pesan)) {
    alert("Data " + pesan + " berhasil ditambahkan!");
    history.replaceState(null, "", "alldata.php");
}

// fitur search
// jalan tiap diketik
document.addEventListener("input", function (e) {

    if (e.target.id !== "cari") return;

    // biar kalo dicari tapi besar kecilnya ga konsisten tetep kebaca
    const kata = e.target.value.toLowerCase();

    // cek semua baris di ketiga tabel
    document.querySelectorAll("table tr").forEach(function (baris) {
        // baris judul (yang isinya th) dilewatin
        if (!baris.querySelector("td")) return;

        // gabungin isi kolom, tanpa kolom No dan Aksi
        const isi = Array.from(baris.cells)
            .slice(1, -1)
            .map(sel => sel.textContent)
            .join(" ")
            .toLowerCase();

        // cocok = tampil, engga cocok = sembunyi
        baris.style.display = isi.includes(kata) ? "" : "none";
    });
});