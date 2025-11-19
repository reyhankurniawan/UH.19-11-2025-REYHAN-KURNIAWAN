<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Dosen Reyhan</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h3 class="text-center mb-4">📘 DATA DOSEN - REYHAN</h3>

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <a href="tambah.php" class="btn btn-light btn-sm">+ Tambah Data</a>

            <form method="GET" class="float-end" style="width: 250px;">
                <input type="text" name="cari" class="form-control" placeholder="Cari nama / NIDN">
            </form>
        </div>

        <div class="card-body">
            <table class="table table-bordered table-striped">
                <tr class="table-primary text-center">
                    <th>NIDN</th>
                    <th>Nama Dosen</th>
                    <th>Tanggal Mulai</th>
                    <th>Jenjang</th>
                    <th>Keilmuan</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>

                <?php
                if (isset($_GET['cari'])) {
                    $key = $_GET['cari'];
                    $sql = "SELECT * FROM tbl_reyhan WHERE nama_dosen LIKE '%$key%' OR nidn LIKE '%$key%'";
                } else {
                    $sql = "SELECT * FROM tbl_reyhan";
                }

                $data = mysqli_query($koneksi, $sql);
                while ($d = mysqli_fetch_array($data)) {
                ?>
                <tr>
                    <td><?= $d['nidn'] ?></td>
                    <td><?= $d['nama_dosen'] ?></td>
                    <td><?= $d['tgl_mulai_tugas'] ?></td>
                    <td><?= $d['jenjang_pendidikan'] ?></td>
                    <td><?= $d['bidang_keilmuan'] ?></td>
                    <td>
                        <img src="upload/<?= $d['foto_dosen'] ?>" width="60">
                    </td>
                    <td class="text-center">
                        <a href="detail.php?nidn=<?= $d['nidn'] ?>" class="btn btn-info btn-sm">Detail</a>
                        <a href="edit.php?nidn=<?= $d['nidn'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus.php?nidn=<?= $d['nidn'] ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</a>
                    </td>
                </tr>
                <?php } ?>

            </table>
        </div>
    </div>
</div>

</body>
</html>
