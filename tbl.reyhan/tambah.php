<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h3 class="mb-4">Tambah Data Dosen</h3>
    
    <div class="card shadow">
        <div class="card-body">

            <form action="" method="POST" enctype="multipart/form-data">

                <label>NIDN</label>
                <input type="text" name="nidn" class="form-control" required>

                <label>Nama Dosen</label>
                <input type="text" name="nama" class="form-control" required>

                <label>Tanggal Mulai Tugas</label>
                <input type="date" name="tanggal" class="form-control" required>

                <label>Jenjang Pendidikan</label>
                <select name="jenjang" class="form-control" required>
                    <option value="S2">S2</option>
                    <option value="S3">S3</option>
                </select>

                <label>Bidang Keilmuan</label>
                <input type="text" name="keilmuan" class="form-control" required>

                <label>Foto Dosen</label>
                <input type="file" name="foto" class="form-control" required>

                <button type="submit" name="simpan" class="btn btn-primary mt-3">Simpan</button>
                <a href="index.php" class="btn btn-secondary mt-3">Kembali</a>

            </form>

            <?php
            if (isset($_POST['simpan'])) {

                $nidn       = $_POST['nidn'];
                $nama       = $_POST['nama'];
                $tanggal    = $_POST['tanggal'];
                $jenjang    = $_POST['jenjang'];
                $keilmuan   = $_POST['keilmuan'];

                $foto       = $_FILES['foto']['name'];
                $tmp        = $_FILES['foto']['tmp_name'];

                move_uploaded_file($tmp, "upload/".$foto);

                mysqli_query($koneksi, "INSERT INTO tbl_reyhan VALUES(
                    '$nidn','$nama','$tanggal','$jenjang','$keilmuan','$foto'
                )");

                echo "<script>alert('Data berhasil ditambahkan');window.location='index.php';</script>";
            }
            ?>

        </div>
    </div>
</div>

</body>
</html>
