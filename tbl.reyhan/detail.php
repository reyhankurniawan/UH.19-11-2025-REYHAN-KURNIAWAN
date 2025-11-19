<?php include 'koneksi.php'; 
$nidn = $_GET['nidn'];
$data = mysqli_query($koneksi, "SELECT * FROM tbl_reyhan WHERE nidn='$nidn'");
$d = mysqli_fetch_array($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Dosen</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h3>Detail Data Dosen</h3>

    <div class="card shadow" style="max-width:500px;">
        <div class="card-body text-center">

            <img src="upload/<?= $d['foto_dosen'] ?>" width="200" class="rounded mb-3">

            <h4><?= $d['nama_dosen'] ?></h4>
            <p>NIDN : <?= $d['nidn'] ?></p>
            <p>Tanggal Mulai : <?= $d['tgl_mulai_tugas'] ?></p>
            <p>Jenjang : <?= $d['jenjang_pendidikan'] ?></p>
            <p>Keilmuan : <?= $d['bidang_keilmuan'] ?></p>

            <a href="index.php" class="btn btn-secondary mt-3">Kembali</a>

        </div>
    </div>
</div>

</body>
</html>
