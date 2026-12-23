<?php
$koneksi = mysqli_connect("localhost", "root", "", "kai_armada");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}