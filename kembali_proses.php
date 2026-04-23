<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("location:../index.php");
    exit;
}

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];

    // Update status ke dikembalikan, set tgl_kembali hari ini, tambah stok
    $query = mysqli_query($conn, "SELECT id_buku FROM transaksi WHERE id='$id'");
    $transaksi = mysqli_fetch_array($query);
    $id_buku = $transaksi['id_buku'];

    mysqli_query($conn, "UPDATE transaksi SET status='dikembalikan', tgl_kembali='".date('Y-m-d')."' WHERE id='$id'");
    mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id='$id_buku'");

    $_SESSION['success'] = "Buku berhasil dikembalikan!";

    header("location:kembali.php");
    exit;
}
?>