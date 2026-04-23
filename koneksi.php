<?php
$conn = mysqli_connect("localhost", "root", "", "vivi");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>