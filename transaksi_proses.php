<?php
session_start();
include '../koneksi.php';

// ================= PINJAM OLEH USER =================
if(isset($_POST['pinjam'])){
    if(!isset($_SESSION['id'])){
        header("location:../index.php");
        exit;
    }
    $id_buku = (int)$_POST['id_buku'];
    $id_user = $_SESSION['id'];
    $tgl_pinjam = date('Y-m-d');
    $status = 'pinjam';

    // Cek apakah buku tersedia
    $cek_stok = mysqli_query($conn, "SELECT stok FROM buku WHERE id='$id_buku'");
    $stok = mysqli_fetch_array($cek_stok)['stok'];
    if($stok > 0){
        mysqli_query($conn, "INSERT INTO transaksi (id_user, id_buku, tgl_pinjam, status) 
        VALUES ('$id_user', '$id_buku', '$tgl_pinjam', '$status')");

        // Kurangi stok buku
        mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id='$id_buku'");

        header("location:../user/riwayat.php");
        exit;
    } else {
        echo "<script>alert('Stok buku habis!'); window.location='../user/pinjam.php';</script>";
    }
}

// ================= KEMBALIKAN OLEH USER =================
if(isset($_POST['kembalikan'])){
    if(!isset($_SESSION['id'])){
        header("location:../index.php");
        exit;
    }
    $id_transaksi = (int)$_POST['id_transaksi'];

    // Cek apakah transaksi milik user
    $cek = mysqli_query($conn, "SELECT id_buku FROM transaksi WHERE id='$id_transaksi' AND id_user='{$_SESSION['id']}' AND status='pinjam'");
    if(mysqli_num_rows($cek) > 0){
        $transaksi = mysqli_fetch_array($cek);
        $id_buku = $transaksi['id_buku'];

        mysqli_query($conn, "UPDATE transaksi SET status='dikembalikan', tgl_kembali='".date('Y-m-d')."' WHERE id='$id_transaksi'");
        mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id='$id_buku'");

        header("location:../user/riwayat.php");
        exit;
    } else {
        echo "<script>alert('Transaksi tidak valid!'); window.location='../user/kembali.php';</script>";
    }
}

if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("location:../index.php");
    exit;
}

// ================= TAMBAH TRANSAKSI OLEH ADMIN =================
if(isset($_POST['tambah_transaksi'])){
    $id_user = (int)$_POST['id_user'];
    $id_buku = (int)$_POST['id_buku'];
    $tgl_pinjam = mysqli_real_escape_string($conn, $_POST['tgl_pinjam']);
    $tgl_kembali = !empty($_POST['tgl_kembali']) ? mysqli_real_escape_string($conn, $_POST['tgl_kembali']) : NULL;
    $status = 'dipinjam';

    // Cek apakah buku tersedia
    $cek_stok = mysqli_query($conn, "SELECT stok FROM buku WHERE id='$id_buku'");
    $stok = mysqli_fetch_array($cek_stok)['stok'];
    if($stok > 0){
        mysqli_query($conn, "INSERT INTO transaksi (id_user, id_buku, tgl_pinjam, tgl_kembali, status) 
        VALUES ('$id_user', '$id_buku', '$tgl_pinjam', ".($tgl_kembali ? "'$tgl_kembali'" : "NULL").", '$status')");

        // Kurangi stok buku
        mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id='$id_buku'");

        header("location:transaksi.php");
        exit;
    } else {
        echo "<script>alert('Stok buku habis!'); window.location='transaksi.php';</script>";
    }
}
?>