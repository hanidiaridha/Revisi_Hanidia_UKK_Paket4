<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn,"SELECT * FROM users WHERE username='$username' AND password='$password'");
$data = mysqli_fetch_assoc($query);

if($data){
    $_SESSION['login'] = true;
    $_SESSION['role'] = $data['role'];
    $_SESSION['user_id'] = $data['id'];

    if($data['role'] == 'admin'){
        header("Location:admin-dashboard.php");
    } else {
        header("Location:user-dashboard.php");
    }
} else {
    echo "<script>alert('Login gagal!');window.location='../index.php';</script>";
}
