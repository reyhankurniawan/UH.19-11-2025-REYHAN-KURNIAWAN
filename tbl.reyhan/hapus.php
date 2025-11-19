<?php
include 'koneksi.php';

$nidn = $_GET['nidn'];
mysqli_query($koneksi, "DELETE FROM tbl_reyhan WHERE nidn='$nidn'");

echo "<script>alert('Data dihapus');window.location='index.php';</script>";
?>
