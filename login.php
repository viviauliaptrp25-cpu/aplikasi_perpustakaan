<?php
session_start();
include 'koneksi.php';

// Cek dulu apakah data dikirim
if(isset($_POST['username']) && isset($_POST['password'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $data = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($data);

    if($cek > 0){
        $d = mysqli_fetch_assoc($data);
        
        $_SESSION['id'] = $d['id'];
        $_SESSION['role'] = $d['role'];

        if($d['role'] == "admin"){
            header("location:admin/dashboard.php");
        } else {
            header("location:user/dashboard.php");
        }
    } else {
        echo "Login gagal!";
    }

} else {
    echo "Akses tidak valid!";
}
?>