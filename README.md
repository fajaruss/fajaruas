First code 23/12/2026 {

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

}
