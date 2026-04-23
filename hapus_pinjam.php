<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("location:../index.php");
    exit;
}

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];

    // Jika status pinjam, tambah stok kembali
    $query = mysqli_query($conn, "SELECT id_buku, status FROM transaksi WHERE id='$id'");
    $transaksi = mysqli_fetch_array($query);
    if($transaksi['status'] == 'pinjam'){
        mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id='{$transaksi['id_buku']}'");
    }

    mysqli_query($conn, "DELETE FROM transaksi WHERE id='$id'");

    header("location:pinjam.php");
    exit;
}
?>