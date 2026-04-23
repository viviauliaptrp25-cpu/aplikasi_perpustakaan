<?php
include '../koneksi.php';

// ================= TAMBAH =================
if(isset($_POST['tambah'])){

    $judul     = mysqli_real_escape_string($conn, $_POST['judul']);
    $pengarang = mysqli_real_escape_string($conn, $_POST['pengarang']);
    $stok      = (int)$_POST['stok'];

    mysqli_query($conn, "INSERT INTO buku (judul, pengarang, stok) 
    VALUES ('$judul','$pengarang','$stok')");

    header("location:buku.php");
    exit;
}

// ================= HAPUS =================
if(isset($_GET['hapus'])){

    $id = (int)$_GET['hapus'];

    mysqli_query($conn, "DELETE FROM buku WHERE id='$id'");

    header("location:buku.php");
    exit;
}

// ================= UPDATE =================
if(isset($_POST['update'])){

    $id        = (int)$_POST['id'];
    $judul     = mysqli_real_escape_string($conn, $_POST['judul']);
    $pengarang = mysqli_real_escape_string($conn, $_POST['pengarang']);
    $stok      = (int)$_POST['stok'];

    mysqli_query($conn, "UPDATE buku SET 
        judul='$judul',
        pengarang='$pengarang',
        stok='$stok'
        WHERE id='$id'
    ");

    header("location:buku.php");
    exit;
}
?>