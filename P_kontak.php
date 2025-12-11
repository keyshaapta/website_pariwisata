<?php
include "koneksi.php";

if($_SERVER['REQUEST_METHOD'] == 'GET') {
    $nama = mysqli_real_escape_string($koneksi, $_GET['nama']);
    $email = mysqli_real_escape_string($koneksi, $_GET['email']);
    $pesan = mysqli_real_escape_string($koneksi, $_GET['pesan']);
    
    if(empty($nama) || empty($email) || empty($pesan)) {
        header("location:kontak.php?error=Semua field harus diisi!");
        exit;
    }
    
    $sql = "INSERT INTO kontak (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";
    $query = mysqli_query($koneksi, $sql);
    
    if($query) {
        header("location:kontak.php?success=Terima kasih atas saran Anda!");
        exit;
    } else {
        header("location:kontak.php?error=Gagal mengirim pesan. Coba lagi!");
        exit;
    }
}
?>