<?php
session_start();
include '../koneksi.php';

// Cek login
if(!isset($_SESSION['id'])){
    header("location:../index.php");
    exit;
}

$id_user = $_SESSION['id'];

// Hitung statistik user
$jml_pinjam = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM transaksi WHERE id_user='$id_user'"));
$jml_belum_kembali = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM transaksi WHERE id_user='$id_user' AND status='pinjam'"));

// Ambil buku
$buku = mysqli_query($conn, "SELECT * FROM buku");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background:#f4f6f9; }
        .navbar { background:#1e2a38; }
        .navbar-brand { color:#f1c40f !important; }
        .card { border-radius:12px; }
        .btn-custom {
            background:#f1c40f;
            color:#1e2a38;
            font-weight:bold;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="container">
        <a class="navbar-brand">Perpustakaan</a>
        <div>
            <a href="pinjam.php" class="btn btn-light btn-sm">Pinjam Buku</a>
            <a href="kembali.php" class="btn btn-light btn-sm">Kembalikan Buku</a>
            <a href="riwayat.php" class="btn btn-light btn-sm">Riwayat</a>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <h4>Dashboard User</h4>

    <!-- STATISTIK -->
    <div class="row mt-3">
        <div class="col-md-6">
            <div class="card p-3 shadow">
                <h6>Total Pinjaman</h6>
                <h3><?= $jml_pinjam; ?></h3>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-3 shadow">
                <h6>Belum Dikembalikan</h6>
                <h3><?= $jml_belum_kembali; ?></h3>
            </div>
        </div>
    </div>

    <!-- DAFTAR BUKU -->
    <h5 class="mt-4">Daftar Buku</h5>

    <div class="row">
        <?php while($b = mysqli_fetch_array($buku)){ ?>
        
        <div class="col-md-4">
            <div class="card shadow mb-3">
                <div class="card-body">
                    <h5><?= $b['judul']; ?></h5>
                    <p>
                        Pengarang: <?= $b['pengarang']; ?><br>
                        Stok: <?= $b['stok']; ?>
                    </p>

                    <?php if($b['stok'] > 0){ ?>
                        <form method="POST" action="../admin/transaksi_proses.php">
                            <input type="hidden" name="id_buku" value="<?= $b['id']; ?>">
                            <button name="pinjam" class="btn btn-custom w-100">
                                Pinjam
                            </button>
                        </form>
                    <?php } else { ?>
                        <button class="btn btn-secondary w-100" disabled>
                            Stok Habis
                        </button>
                    <?php } ?>
                </div>
            </div>
        </div>

        <?php } ?>
    </div>

</div>

</body>
</html>