<?php
session_start();
include "koneksi.php";

$email = $_POST['email'];
$password = $_POST['password'];

$email = mysqli_real_escape_string($koneksi, $email);

$sql = "SELECT * FROM user WHERE email = '$email' AND password = md5('$password')";
$query = mysqli_query($koneksi, $sql);

if(mysqli_num_rows($query) == 1){
    $data = mysqli_fetch_assoc($query);
    
    $_SESSION['id_user'] = $data['id_user'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['email'] = $data['email'];
    $_SESSION['role'] = $data['role'];
    
    if($data['role'] == 'admin') {
        header("location:admin/dashboard.php");
    } else {
        header("location:index.php");
    }
    exit;
} else {
    header("location:login.php?error=Login gagal! Email atau password salah");
    exit;
}
?>