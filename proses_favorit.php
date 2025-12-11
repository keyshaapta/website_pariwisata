<?php
session_start();
include "koneksi.php";

header('Content-Type: application/json');

if(!isset($_SESSION['id_user'])) {
    echo json_encode(['success' => false, 'message' => 'kamu harus login dulu!']);
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_user = $_SESSION['id_user'];
    $id_wisata = mysqli_real_escape_string($koneksi, $_POST['id_wisata']);
    
    $cek = mysqli_query($koneksi, "SELECT * FROM favorit WHERE id_user = '$id_user' AND id_wisata = '$id_wisata'");
    
    if(mysqli_num_rows($cek) > 0) {
        $sql = "DELETE FROM favorit WHERE id_user = '$id_user' AND id_wisata = '$id_wisata'";
        $query = mysqli_query($koneksi, $sql);
        
        if($query) {
            echo json_encode(['success' => true, 'message' => 'Berhasil dihapus dari favorit!', 'action' => 'removed']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus favorit!']);
        }
    } else {
        $sql = "INSERT INTO favorit (id_user, id_wisata) VALUES ('$id_user', '$id_wisata')";
        $query = mysqli_query($koneksi, $sql);
        
        if($query) {
            echo json_encode(['success' => true, 'message' => 'Berhasil ditambahkan ke favorit!', 'action' => 'added']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menambahkan favorit!']);
        }
    }
}
?>