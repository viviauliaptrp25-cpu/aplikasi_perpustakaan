<?php
session_start();
include '../koneksi.php';

// Cek login
if(!isset($_SESSION['id'])){
    header("location:../index.php");
    exit;
}

$id_user = $_SESSION['id'];

// Ambil data transaksi yang sedang dipinjam
$data = mysqli_query($conn, "
    SELECT transaksi.*, buku.judul
    FROM transaksi
    JOIN buku ON transaksi.id_buku = buku.id
    WHERE transaksi.id_user='$id_user'
    AND transaksi.status='pinjam'
    ORDER BY transaksi.id DESC
");

if(!$data){
    die("Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kembalikan Buku</title>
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
            <a href="pinjam.php" class="btn btn-light btn-sm">Pinjam Buku</a>
            <a href="riwayat.php" class="btn btn-light btn-sm">Riwayat</a>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <h4>Kembalikan Buku</h4>

    <div class="row">
        <?php while($d = mysqli_fetch_array($data)){ ?>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"><?= $d['judul'] ?></h5>
                    <p class="card-text">Tanggal Pinjam: <?= $d['tgl_pinjam'] ?></p>
                    <form method="POST" action="../admin/transaksi_proses.php">
                        <input type="hidden" name="id_transaksi" value="<?= $d['id'] ?>">
                        <button type="submit" name="kembalikan" class="btn btn-success">Kembalikan</button>
                    </form>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>

    <?php if(mysqli_num_rows($data) == 0){ ?>
        <p class="text-center">Tidak ada buku yang sedang dipinjam.</p>
    <?php } ?>

</div>

</body>
</html>