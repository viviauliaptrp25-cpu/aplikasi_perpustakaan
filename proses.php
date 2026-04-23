<?php
include '../koneksi.php';

if(isset($_POST['tambah'])){
    mysqli_query($conn, "INSERT INTO buku VALUES(NULL,'$_POST[judul]','$_POST[pengarang]','$_POST[stok]')");
    header("location:../admin/buku.php");
}
?>