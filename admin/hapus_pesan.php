<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../login.php?error=Akses ditolak!");
    exit;
}

$id_kontak = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : '';

if(empty($id_kontak)) {
    header("location:pesan_kontak.php?error=ID tidak valid!");
    exit;
}

$sql = "DELETE FROM kontak WHERE id_kontak = '$id_kontak'";
$query = mysqli_query($koneksi, $sql);

if($query) {
    header("location:pesan_kontak.php?success=Pesan berhasil dihapus!");
} else {
    header("location:pesan_kontak.php?error=Gagal menghapus pesan!");
}
exit;
?>