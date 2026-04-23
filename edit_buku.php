<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f6f9;">

<div class="container mt-5">

    <div class="card shadow p-4">
        <h3 class="text-center mb-4">Edit Buku</h3>

        <?php
        $id = $_GET['id'];
        $data = mysqli_query($conn, "SELECT * FROM buku WHERE id='$id'");
        $d = mysqli_fetch_array($data);
        ?>

        <!-- FORM EDIT -->
        <form method="POST" action="buku_proses.php">
            <input type="hidden" name="id" value="<?= $d['id'] ?>">
            <div class="row mb-3">
                <div class="col">
                    <input type="text" name="judul" class="form-control" placeholder="Judul Buku" value="<?= $d['judul'] ?>" required>
                </div>
                <div class="col">
                    <input type="text" name="pengarang" class="form-control" placeholder="Pengarang" value="<?= $d['pengarang'] ?>" required>
                </div>
                <div class="col">
                    <input type="number" name="stok" class="form-control" placeholder="Stok" value="<?= $d['stok'] ?>" required>
                </div>
                <div class="col">
                    <button type="submit" name="update" class="btn btn-success w-100">Update</button>
                </div>
            </div>
        </form>

        <a href="buku.php" class="btn btn-secondary">Kembali</a>

    </div>

</div>

</body>
</html>