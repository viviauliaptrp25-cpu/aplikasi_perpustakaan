<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("location:../index.php");
    exit;
}

// JOIN biar tampil nama user & judul buku
$data = mysqli_query($conn, "
    SELECT transaksi.*, user.username, buku.judul
    FROM transaksi
    JOIN user ON transaksi.id_user = user.id
    JOIN buku ON transaksi.id_buku = buku.id
    ORDER BY transaksi.id DESC
");

if(!$data){
    die("Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">
    <h4>Data Transaksi</h4>

    <!-- FORM TAMBAH TRANSAKSI -->
    <div class="card mb-4">
        <div class="card-header">Tambah Transaksi</div>
        <div class="card-body">
            <form method="POST" action="transaksi_proses.php">
                <div class="row">
                    <div class="col-md-3">
                        <label>User</label>
                        <select name="id_user" class="form-control" required>
                            <option value="">Pilih User</option>
                            <?php
                            $users = mysqli_query($conn, "SELECT * FROM user WHERE role='user'");
                            while($u = mysqli_fetch_array($users)){
                                echo "<option value='{$u['id']}'>{$u['username']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Buku</label>
                        <select name="id_buku" class="form-control" required>
                            <option value="">Pilih Buku</option>
                            <?php
                            $buku = mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0");
                            while($b = mysqli_fetch_array($buku)){
                                echo "<option value='{$b['id']}'>{$b['judul']} (Stok: {$b['stok']})</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>Tanggal Pinjam</label>
                        <input type="date" name="tgl_pinjam" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-2">
                        <label>Tanggal Kembali</label>
                        <input type="date" name="tgl_kembali" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>&nbsp;</label><br>
                        <button type="submit" name="tambah_transaksi" class="btn btn-primary">Tambah</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>User</th>
            <th>Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
        </tr>

        <?php if(mysqli_num_rows($data) > 0){ ?>
            <?php $no=1; while($d=mysqli_fetch_array($data)){ ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $d['username']; ?></td>
                <td><?= $d['judul']; ?></td>
                <td><?= $d['tgl_pinjam']; ?></td>
                <td><?= $d['tgl_kembali'] ?? '-'; ?></td>
                <td><?= $d['status']; ?></td>
            </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="6" class="text-center">Belum ada transaksi</td>
            </tr>
        <?php } ?>

    </table>

    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
</div>

</body>
</html>