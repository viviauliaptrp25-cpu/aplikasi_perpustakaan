<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f6f9;">

<div class="container mt-5">

    <div class="card shadow p-4">
        <h3 class="text-center mb-4">Data Buku</h3>

        <!-- FORM TAMBAH -->
        <form method="POST" action="buku_proses.php">
            <div class="row mb-3">
                <div class="col">
                    <input type="text" name="judul" class="form-control" placeholder="Judul Buku" required>
                </div>
                <div class="col">
                    <input type="text" name="pengarang" class="form-control" placeholder="Pengarang" required>
                </div>
                <div class="col">
                    <input type="number" name="stok" class="form-control" placeholder="Stok" required>
                </div>
                <div class="col">
                    <button type="submit" name="tambah" class="btn btn-primary w-100">Tambah</button>
                </div>
            </div>
        </form>

        <!-- TABEL -->
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $data = mysqli_query($conn, "SELECT * FROM buku");
            $no=1;
            while($d = mysqli_fetch_array($data)){
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $d['judul'] ?></td>
                <td><?= $d['pengarang'] ?></td>
                <td><?= $d['stok'] ?></td>
                <td>
                    <a href="edit_buku.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="buku_proses.php?hapus=<?= $d['id'] ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin mau hapus?')">
                       Hapus
                    </a>
                </td>
            </tr>
            <?php } ?>
            </tbody>
        </table>

    </div>

</div>

</body>
</html>