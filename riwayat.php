<?php
session_start();
include '../koneksi.php';

// Cek login
if(!isset($_SESSION['id'])){
    header("location:../index.php");
    exit;
}

$id_user = $_SESSION['id'];

// Ambil data transaksi milik user (JOIN ke buku)
$data = mysqli_query($conn, "
    SELECT transaksi.*, buku.judul 
    FROM transaksi
    JOIN buku ON transaksi.id_buku = buku.id
    WHERE transaksi.id_user='$id_user'
    ORDER BY transaksi.id DESC
");

if(!$data){
    die("Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background:#f4f6f9; }
        .navbar { background:#1e2a38; }
        .navbar-brand { color:#f1c40f !important; }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="container">
        <a class="navbar-brand">Perpustakaan</a>
        <div>
            <a href="dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <h4>Riwayat Peminjaman</h4>

    <table class="table table-bordered mt-3">
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
        </tr>

        <?php if(mysqli_num_rows($data) > 0){ ?>
            <?php $no=1; while($d=mysqli_fetch_array($data)){ ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $d['judul']; ?></td>
                <td><?= $d['tgl_pinjam']; ?></td>
                <td><?= $d['tgl_kembali'] ? $d['tgl_kembali'] : '-'; ?></td>
                <td>
                    <?php if($d['status'] == 'pinjam'){ ?>
                        <span class="badge bg-warning">Dipinjam</span>
                    <?php } else { ?>
                        <span class="badge bg-success">Dikembalikan</span>
                    <?php } ?>
                </td>
            </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="5" class="text-center">Belum ada riwayat</td>
            </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>