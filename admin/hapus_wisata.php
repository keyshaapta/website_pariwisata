<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../login.php?error=Akses ditolak!");
    exit;
}

$id_wisata = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : '';

if(empty($id_wisata)) {
    header("location:dashboard.php?error=ID tidak valid!");
    exit;
}

mysqli_query($koneksi, "DELETE FROM favorit WHERE id_wisata = '$id_wisata'");

$sql = "DELETE FROM wisata WHERE id_wisata = '$id_wisata'";
$query = mysqli_query($koneksi, $sql);

if($query) {
    header("location:dashboard.php?success=Wisata berhasil dihapus!");
} else {
    header("location:dashboard.php?error=Gagal menghapus wisata!");
}
exit;
?>