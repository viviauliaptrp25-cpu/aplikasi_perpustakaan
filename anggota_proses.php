<?php
include '../koneksi.php';

// ================= TAMBAH =================
if(isset($_POST['tambah'])){

    $nama   = $_POST['nama'];
    $kelas  = $_POST['kelas'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn, "INSERT INTO anggota (nama, kelas, alamat) 
    VALUES ('$nama','$kelas','$alamat')");

    header("location:../admin/anggota.php");
    exit;
}

// ================= HAPUS =================
if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM anggota WHERE id='$id'");

    header("location:../admin/anggota.php");
    exit;
}

// ================= UPDATE =================
if(isset($_POST['update'])){

    $id     = $_POST['id'];
    $nama   = $_POST['nama'];
    $kelas  = $_POST['kelas'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn, "UPDATE anggota SET 
        nama='$nama',
        kelas='$kelas',
        alamat='$alamat'
        WHERE id='$id'
    ");

    header("location:../admin/anggota.php");
    exit;
}
?>