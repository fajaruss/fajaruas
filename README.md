Cara pemasangan file:
- 

First code 23/12/2026 Ver 1.1 {

file:
- tambahdataloko.php
- tambahdatakereta.php
- tambahdatagerbong.php
- koneksi.php
- proses_loko.php
- proses gerbong.php
- proses kereta.php

Kemajuan:
- Sudah membuat form pengisian sederhana pendataan gerbong, lokomotif, dan kereta. Belum ada style.css untuk mempermudah user menginputkan data
- Sudah membuat database 3 tabel dengan nama database "kai_armada" dengan 3 tabel "kereta", "gerbong", dan "lokomotif" dengan isi tabel sesuai dengan form.
- Mengintegrasikan formulir input dengan basis data MySQL menggunakan PHP, sehingga data lokomotif, kereta, dan gerbong yang diisikan oleh pengguna dapat tersimpan ke dalam tabel masing-masing. (proses.php)
Kendala: 
- Pada tabel gerbong terdapat kesalahan pada tipe data yang harusnya varchar (5) tetapi salah harusnya (25), beberapa tabel juga salah panjang tipe data dikarenakan mengubah konsep yang harusnya value hanya contoh: JAKK, SMC, YK menjadi JAKK (Jakarta Kota). fixed
- Pada saat menghubungkan form yang terintegrasi dengan database sempat error karena salah tipe data yang harusnya string malah int
- value keterangan double pada saat di mysqli_prepare
- Nilai yang disimpan pada database ternyata bukan option text melainkan value sehingga harus merombak database dan juga nama value pada form
- Gambar semua kategori tidak dapat tersimpan
}

Changelog 25/12/2026 Ver 2.1 {
file:
+alldata.php
script.js
+det_gerbong.php
+det_kereta.php
+det_loko.php
+del_loko.php
+del_gerbong.php
+del_kereta.php
+gambar

Kemajuan: 
- Sudah mengintegrasikan database ke alldata.php untuk CRD (Create, Read, Delete), dan menambahkan fitur detail agar foto dan informasi keterangan pada tiap kategori jelas.
- Membuat fitur search menggunakan java script (menggunakan bantuan AI karena masih belum terlalu paham) ketika user mencari data, data langsung ketemu di alldata.php.
- Membuat fitur CRD (U nya belum karena nanti ajalah).
- Fixed (Gambar semua kategori tidak dapat tersimpan). Sekarang sudah tersimpan karena sebelumnya lupa menambahkan folder gambar.
 
Kendala:
- Fitur delete tidak berhasil karena seharusnya kodenya berada di del_loko.php tetapi variabelnya malah kereta FIXEDDD
- script.js mencari parameter yang berbeda dengan yang dikirim PHP, sehingga notifikasi tidak muncul (fixed)
- Nama file tujuan redirect salah di proses_kereta.php (fixed)
- Tanda ! pada pengecekan submit terhapus, sehingga kembali ke form dan data tidak tersimpan (fixed)
- Titik koma salah posisi pada die() di det_kereta.php, menyebabkan parse error (fixed)
- Tampilan tombol aksi tidak berubah karena style.css belum dihubungkan (desain ditunda)

Pengerjaan selanjutnya:
- Membuat fitur update data (atau edit data).
- Mendesain dan merapikan website sesuai dengan UI/UX pengguna
- Menjadikan alldata.php => index.php agar saat web dibuka dapat langsung menuju landing page dan dapat langsung membuka data.
- Menambahkan navbar
}

Changelog 25/12/2026 Ver 2.2 {
file
+edit_loko.php
+edit_kereta.php
+edit_gerbong.php

kemajuan: Sudah dapat mengaplikasikan seluruhnya fitur CRUD
kendala:
- Pada daleman html yang form, seharusnya ditambahkan $data dan beberapa variabel, tetapi malah copy paste form yang ada di tambahdata.
- Beberapa kode salah logika dan membutuhkan bantuan AI pada edit karena isi dari isian edit harus sesuai dengan yang ada pada database.

pengerjaan selanjutnya: 
- Mendesain dan merapikan website sesuai dengan UI/UX pengguna
- Menjadikan alldata.php => index.php agar saat web dibuka dapat langsung menuju landing page dan dapat langsung membuka data.
- Menambahkan navbar
}

changelog 26/12/2026 ver 3.1 {
file:
+images
+videos
+index.html
+style.css
+styletambah.css
+styledet.css

Kemajuan:
- Membuat landing page index.html
- Menambahkan logo dan navbar yang tetap berada di atas saat halaman digulir
- Sudah mendesain halaman web alldata.php, tambahdatakategori, det_kategori, edit_kategori, index.html.
- Database dan sistem sudah terintegrasi dan siap digunakan.
- Merancang ulang alldata.php dengan foto latar tiap bagian dan penanda merah untuk perawatan yang terlambat.
Kendala:
- Kurangnya materi mengahruskan menggunakan AI pada saat mendesain.
- Banyaknya kode css mengharuskan membuat 3 file css berbeda.
- Halaman depan memiliki pinggiran putih karena margin bawaan browser
- Logo tampil terlalu besar, dan CSS ukurannya tidak berpengaruh karena <img> belum diberi class
}

