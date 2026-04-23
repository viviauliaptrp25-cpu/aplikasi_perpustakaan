<?php
session_start();
include '../koneksi.php';

if($_SESSION['role'] != "admin"){
    header("location:../index.php");
}

$data = mysqli_query($conn, "SELECT * FROM anggota");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">
    <h4>Data Anggota</h4>

    <!-- FORM TAMBAH -->
    <form method="POST" action="../admin/anggota_proses.php" class="mb-3">
        <input type="text" name="nama" class="form-control mb-2" placeholder="Nama" required>
        <input type="text" name="kelas" class="form-control mb-2" placeholder="Kelas" required>
        <textarea name="alamat" class="form-control mb-2" placeholder="Alamat"></textarea>

        <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
        <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
    </form>

    <!-- TABEL -->
    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while($d=mysqli_fetch_array($data)){ ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama']; ?></td>
            <td><?= $d['kelas']; ?></td>
            <td><?= $d['alamat']; ?></td>
            <td>
                <a href="edit_anggota.php?id=<?= $d['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="../admin/anggota_proses.php?hapus=<?= $d['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>

    </table>
</div>

</body>
</html>