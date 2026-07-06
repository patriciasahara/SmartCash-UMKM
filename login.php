<?php

session_start();
include "koneksi.php";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
        "SELECT * FROM user
        WHERE username='$username'
        AND password='$password'");

    $cek = mysqli_num_rows($query);

    if($cek > 0){

        $data = mysqli_fetch_assoc($query);

        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        if($data['role']=="kasir"){
            header("Location: admin/dashboard.php");
        }else{
            header("Location: owner/dashboard.php");
    }
    exit;

    }else{

        echo "<script>alert('Username atau Password salah!');</script>";

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login SmartCash</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#dff0ff;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:Arial, Helvetica, sans-serif;
}

.login-card{

    width:950px;
    height:550px;

    background:white;

    border-radius:25px;

    overflow:hidden;

    box-shadow:0px 10px 30px rgba(0,0,0,.15);

}

.left-side{

    display:flex;
    justify-content:center;
    align-items:center;
    flex-direction:column;

}

.left-side img{

    width:170px;
    margin-bottom:20px;

}

.left-side h1{

    font-size:60px;
    font-weight:bold;

}

.left-side span{

    color:#0d6efd;

}

.left-side h3{

    font-weight:300;

}

.right-side{

    background:#cfe8ff;

    display:flex;

    justify-content:center;

    align-items:center;

}

.form-login{

    width:75%;

}

.form-login h2{

    text-align:center;

    margin-bottom:40px;

    font-weight:bold;

}

.btn-login{

    width:100%;

    border-radius:30px;

    background:#0d47a1;

    color:white;

    font-size:20px;

    padding:10px;

}

.credit{

    text-align:center;

    margin-top:20px;

    color:gray;

    font-style:italic;

}

</style>

</head>

<body>

<div class="login-card">

<div class="row h-100">

<div class="col-md-6 left-side">

<img src="assets/img/logo.png">

<h1>Smart<span>Cash</span></h1>

<h3>Sistem Kasir & Keuangan</h3>

<h3>UMKM</h3>

</div>

<div class="col-md-6 right-side">

<div class="form-login">

<h2>Login</h2>

<form method="POST">

<div class="mb-3">

<input
type="text"
name="username"
class="form-control form-control-lg rounded-pill"
placeholder="Username"
required>

</div>

<div class="mb-4">

<input
type="password"
name="password"
class="form-control form-control-lg rounded-pill"
placeholder="Password"
required>

</div>

<button
type="submit"
name="login"
class="btn btn-login">
Login

</button>

</form>

<div class="credit">

Developed by : shrfrh

</div>

</div>

</div>

</div>

</div>

</body>
</html>