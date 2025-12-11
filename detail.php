<?php
session_start();
include "koneksi.php";

$id_wisata = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : '';

if(empty($id_wisata)) {
    header("location:kategori.php");
    exit;
}

$sql = "SELECT * FROM wisata WHERE id_wisata = '$id_wisata'";
$query = mysqli_query($koneksi, $sql);

if(mysqli_num_rows($query) == 0) {
    header("location:kategori.php");
    exit;
}

$wisata = mysqli_fetch_assoc($query);

$is_favorit = false;
if(isset($_SESSION['id_user'])) {
    $id_user = $_SESSION['id_user'];
    $cek_fav = mysqli_query($koneksi, "SELECT * FROM favorit WHERE id_user = '$id_user' AND id_wisata = '$id_wisata'");
    $is_favorit = mysqli_num_rows($cek_fav) > 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title><?php echo htmlspecialchars($wisata['nama_wisata']); ?> - JOGJAVA</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inknut+Antiqua:wght@300;400;500;600;700;800;900&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: white;
            font-family: 'Poppins', sans-serif;
        }

        header {
            position: fixed;
            width: 100%;
            z-index: 100;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav {
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo img {
            width: 110px;
            height: 90px;
        }

        .logo h1 {
            font-family: 'Inknut Antiqua';
            color: #a47912;
            text-shadow: 3px 3px 6px #ffffff;
        }

        .navMenu a {
            padding: 10px 20px;
            text-decoration: none;
            font-family: 'Inknut Antiqua';
            font-size: 18px;
            color: #a47912;
            margin: 0 10px;
            transition: all 0.3s;
        }

        .navMenu a:hover {
            color: white;
            background-color: #a47912;
            border-radius: 20px;
        }

        .nav button {
            background-color: #a47912;
            padding: 8px 25px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
        }

        .nav button a {
            color: white;
            text-decoration: none;
            font-family: 'Inknut Antiqua';
            font-size: 18px;
        }

        .user-info {
            position: relative;
            cursor: pointer;
        }
        
        .user-button {
            background-color: #a47912;
            padding: 8px 25px;
            border-radius: 20px;
            color: white;
            font-family: 'Inknut Antiqua';
            font-size: 18px;
        }
        
        .user-dropdown {
            display: none;
            position: absolute;
            top: 45px;
            right: 0;
            background: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            border-radius: 10px;
            min-width: 150px;
            z-index: 1000;
        }
        
        .user-dropdown.show {
            display: block;
        }
        
        .user-dropdown a {
            display: block;
            padding: 10px 20px;
            color: #a47912;
            text-decoration: none;
        }

        .container {
            margin-top: 120px;
            padding: 40px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        .back-button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #f0f0f0;
            color: #a47912;
            text-decoration: none;
            border-radius: 20px;
            margin-bottom: 30px;
            transition: all 0.3s;
        }

        .back-button:hover {
            background-color: #a47912;
            color: white;
        }

        .detail-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .detail-image {
            width: 100%;
            height: 500px;
            object-fit: cover;
        }

        .detail-content {
            padding: 40px;
        }

        .kategori-badge {
            display: inline-block;
            padding: 8px 20px;
            background-color: #a47912;
            color: white;
            border-radius: 20px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .detail-content h1 {
            font-family: 'Inknut Antiqua';
            color: #333;
            font-size: 36px;
            margin-bottom: 15px;
        }

        .lokasi {
            color: #666;
            font-size: 18px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .lokasi i {
            color: #a47912;
        }

        .deskripsi {
            color: #555;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 30px;
            text-align: justify;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-family: 'Poppins';
            font-size: 16px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-favorit {
            background-color: #f0f0f0;
            color: #a47912;
        }

        .btn-favorit:hover {
            background-color: #a47912;
            color: white;
        }

        .btn-favorit.active {
            background-color: #ff6b6b;
            color: white;
        }

        .btn-back {
            background-color: #a47912;
            color: white;
        }

        .btn-back:hover {
            background-color: #8a6510;
        }
    </style>
</head>
<body>
    <header>
        <nav class="nav">
            <div class="logo">
                <img src="foto/Rectangle.png" alt="Logo">
                <h1>JOGJAVA</h1>
            </div>

            <div class="navMenu">
                <a href="index.php">Beranda</a>
                <a href="favorit.php">Favorit</a>
                <a href="kontak.php">Kontak</a>
            </div>

            <?php if(isset($_SESSION['username'])): ?>
                <div class="user-info" onclick="toggleDropdown()">
                    <div class="user-button">
                        Halo, <?php echo htmlspecialchars($_SESSION['username']); ?>
                    </div>
                    <div class="user-dropdown" id="userDropdown">
                        <a href="logout.php">Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <button><a href="login.php">Login</a></button>
            <?php endif; ?>
        </nav>
    </header>

    <div class="container">
        <a href="kategori.php?kategori=<?php echo $wisata['kategori']; ?>" class="back-button">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>

        <div class="detail-card">
            <img src="<?php echo $wisata['url_gambar']; ?>" alt="<?php echo htmlspecialchars($wisata['nama_wisata']); ?>" class="detail-image">
            
            <div class="detail-content">
                <span class="kategori-badge">
                    <i class="fa fa-tag"></i> <?php echo ucfirst($wisata['kategori']); ?>
                </span>
                
                <h1><?php echo htmlspecialchars($wisata['nama_wisata']); ?></h1>
                
                <div class="lokasi">
                    <i class="fa fa-map-marker-alt"></i>
                    <?php echo htmlspecialchars($wisata['lokasi']); ?>
                </div>
                
                <p class="deskripsi"><?php echo htmlspecialchars($wisata['deskripsi']); ?></p>
                
                <div class="action-buttons">
                    <button class="btn btn-favorit <?php echo $is_favorit ? 'active' : ''; ?>" onclick="toggleFavorit()">
                        <i class="fa fa-heart"></i>
                        <?php echo $is_favorit ? 'Hapus dari Favorit' : 'Tambah ke Favorit'; ?>
                    </button>
                    <button class="btn btn-back" onclick="history.back()">
                        <i class="fa fa-arrow-left"></i>
                        Kembali
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleDropdown() {
            document.getElementById('userDropdown').classList.toggle('show');
        }

        window.onclick = function(event) {
            if (!event.target.matches('.user-button')) {
                var dropdowns = document.getElementsByClassName("user-dropdown");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }

        function toggleFavorit() {
            <?php if(isset($_SESSION['id_user'])): ?>
                fetch('proses_favorit.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'id_wisata=<?php echo $id_wisata; ?>'
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        alert(data.message);
                        location.reload();
                    } else {
                        alert(data.message);
                    }
                });
            <?php else: ?>
                alert('Anda harus login terlebih dahulu untuk menambahkan favorit!');
                window.location.href = 'login.php';
            <?php endif; ?>
        }
    </script>
</body>
</html>