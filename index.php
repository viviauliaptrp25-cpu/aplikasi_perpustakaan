<?php
session_start();
include 'koneksi.php';

// PROSES LOGIN
if(isset($_POST['login'])){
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
        exit;
    } else {
        $error = "Login gagal!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Perpustakaan</title>

    <!-- FAVICON -->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background:#1e2a38;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }
        .card {
            width:350px;
            border-radius:15px;
        }
        .btn-custom {
            background:#f1c40f;
            color:#1e2a38;
            font-weight:bold;
        }
    </style>
</head>

<body>

<div class="card p-4 shadow">
    <h4 class="text-center mb-3"> Login</h4>

    <!-- ERROR -->
    <?php if(isset($error)){ ?>
        <div class="alert alert-danger"><?= $error; ?></div>
    <?php } ?>

    <form method="POST">
        <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

        <button type="submit" name="login" class="btn btn-custom w-100">
            Login
        </button>
    </form>
</div>

</body>
</html>