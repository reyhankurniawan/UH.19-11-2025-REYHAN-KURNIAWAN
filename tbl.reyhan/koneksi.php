<?php
$koneksi = mysqli_connect("localhost", "root", "", "urs_kelas_reyhan");

if (!$koneksi) {
    die("Koneksi database gagal : " . mysqli_connect_error());
}
?>
