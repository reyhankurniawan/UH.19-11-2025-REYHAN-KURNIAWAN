<?php include 'koneksi.php'; 
$nidn = $_GET['nidn'];
$data = mysqli_query($koneksi, "SELECT * FROM tbl_reyhan WHERE nidn='$nidn'");
$d = mysqli_fetch_array($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h3>Edit Data Dosen</h3>

    <div class="card shadow">
        <div class="card-body">

            <form method="POST" enctype="multipart/form-data">

                <label>NIDN</label>
                <input type="text" name="nidn" class="form-control" value="<?= $d['nidn'] ?>" readonly>

                <label>Nama Dosen</label>
                <input type="text" name="nama" class="form-control" value="<?= $d['nama_dosen'] ?>">

                <label>Tanggal Mulai</label>
                <input type="date" name="tanggal" class="form-control" value="<?= $d['tgl_mulai_tugas'] ?>">

                <label>Jenjang Pendidikan</label>
                <select name="jenjang" class="form-control">
                    <option <?= ($d['jenjang_pendidikan']=="S2") ? "selected":"" ?>>S2</option>
                    <option <?= ($d['jenjang_pendidikan']=="S3") ? "selected":"" ?>>S3</option>
                </select>

                <label>Bidang Keilmuan</label>
                <input type="text" name="keilmuan" class="form-control" value="<?= $d['bidang_keilmuan'] ?>">

                <label>Foto Dosen</label>
                <input type="file" name="foto" class="form-control">

                <button type="submit" name="update" class="btn btn-warning mt-3">Update</button>
                <a href="index.php" class="btn btn-secondary mt-3">Kembali</a>

            </form>

            <?php
            if(isset($_POST['update'])){

                $nama     = $_POST['nama'];
                $tanggal  = $_POST['tanggal'];
                $jenjang  = $_POST['jenjang'];
                $keilmuan = $_POST['keilmuan'];

                if ($_FILES['foto']['name'] != "") {
                    $foto = $_FILES['foto']['name'];
                    move_uploaded_file($_FILES['foto']['tmp_name'], "upload/".$foto);
                } else {
                    $foto = $d['foto_dosen'];
                }

                mysqli_query($koneksi, "UPDATE tbl_reyhan SET
                    nama_dosen='$nama',
                    tgl_mulai_tugas='$tanggal',
                    jenjang_pendidikan='$jenjang',
                    bidang_keilmuan='$keilmuan',
                    foto_dosen='$foto'
                    WHERE nidn='$nidn'
                ");

                echo "<script>alert('Data berhasil diupdate');window.location='index.php';</script>";
            }
            ?>

        </div>
    </div>
</div>

</body>
</html>
