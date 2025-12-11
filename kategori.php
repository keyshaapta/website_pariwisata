<?php
session_start();
include "koneksi.php";

$kategori_filter = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';

$sql = "SELECT * FROM wisata WHERE 1=1";

if(!empty($kategori_filter)) {
    $sql .= " AND kategori = '$kategori_filter'";
}

if(!empty($search)) {
    $sql .= " AND nama_wisata LIKE '%$search%'";
}

$sql .= " ORDER BY kategori, id_wisata ASC";
$query = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Document</title>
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
        
        .user-dropdown a:hover {
            background-color: #f0f0f0;
        }

        .container {
            margin-top: 120px;
            padding: 40px;
            max-width: 1400px;
            margin-left: auto;
            margin-right: auto;
        }

        .header-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .header-section h1 {
            font-family: 'Inknut Antiqua';
            color: #a47912;
            font-size: 42px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .search-box {
            max-width: 600px;
            margin: 30px auto;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 15px 50px 15px 20px;
            border: 2px solid #a47912;
            border-radius: 30px;
            font-size: 16px;
            font-family: 'Poppins';
        }

        .search-box button {
            position: absolute;
            right: 5px;
            top: 5px;
            background-color: #a47912;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
        }

        .category-filter {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .category-filter a {
            padding: 10px 25px;
            background-color: #f0f0f0;
            color: #a47912;
            text-decoration: none;
            border-radius: 20px;
            font-family: 'Poppins';
            font-weight: 500;
            transition: all 0.3s;
        }

        .category-filter a:hover,
        .category-filter a.active {
            background-color: #a47912;
            color: white;
        }

        .wisata-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-bottom: 50px;
        }

        .wisata-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s;
        }

        .wisata-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .wisata-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .card-content {
            padding: 20px;
        }

        .card-content h3 {
            font-family: 'Poppins';
            color: #333;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .card-content .lokasi {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .card-content .kategori-badge {
            display: inline-block;
            padding: 5px 15px;
            background-color: #a47912;
            color: white;
            border-radius: 15px;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .card-content .deskripsi {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .card-buttons {
            display: flex;
            gap: 10px;
        }

        .btn {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-family: 'Poppins';
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-detail {
            background-color: #a47912;
            color: white;
        }

        .btn-detail:hover {
            background-color: #8a6510;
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

        .no-data {
            text-align: center;
            padding: 50px;
            color: #999;
            font-size: 18px;
        }

        @media (max-width: 1024px) {
            .wisata-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .wisata-grid {
                grid-template-columns: 1fr;
            }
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
        <div class="header-section">
            <h1>
                <?php 
                if($kategori_filter) {
                    echo "WISATA " . strtoupper($kategori_filter);
                } else {
                    echo "SEMUA WISATA";
                }
                ?>
            </h1>
            
            <div class="search-box">
                <form action="" method="GET">
                    <?php if($kategori_filter): ?>
                        <input type="hidden" name="kategori" value="<?php echo $kategori_filter; ?>">
                    <?php endif; ?>
                    <input type="text" name="search" placeholder="Cari wisata..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit"><i class="fa fa-search"></i></button>
                </form>
            </div>
        </div>

        <div class="category-filter">
            <a href="kategori.php" class="<?php echo empty($kategori_filter) ? 'active' : ''; ?>">Semua</a>
            <a href="kategori.php?kategori=pantai" class="<?php echo $kategori_filter == 'pantai' ? 'active' : ''; ?>">Pantai</a>
            <a href="kategori.php?kategori=gunung" class="<?php echo $kategori_filter == 'gunung' ? 'active' : ''; ?>">Gunung</a>
            <a href="kategori.php?kategori=budaya" class="<?php echo $kategori_filter == 'budaya' ? 'active' : ''; ?>">Budaya</a>
            <a href="kategori.php?kategori=sejarah" class="<?php echo $kategori_filter == 'sejarah' ? 'active' : ''; ?>">Sejarah</a>
            <a href="kategori.php?kategori=kuliner" class="<?php echo $kategori_filter == 'kuliner' ? 'active' : ''; ?>">Kuliner</a>
        </div>

        <div class="wisata-grid">
            <?php if(mysqli_num_rows($query) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($query)): ?>
                    <div class="wisata-card">
                        <img src="<?php echo $row['url_gambar']; ?>" alt="<?php echo htmlspecialchars($row['nama_wisata']); ?>">
                        <div class="card-content">
                            <span class="kategori-badge"><?php echo ucfirst($row['kategori']); ?></span>
                            <h3><?php echo htmlspecialchars($row['nama_wisata']); ?></h3>
                            <div class="lokasi">
                                <i class="fa fa-map-marker-alt"></i>
                                <?php echo htmlspecialchars($row['lokasi']); ?>
                            </div>
                            <p class="deskripsi"><?php echo htmlspecialchars($row['deskripsi']); ?></p>
                            <div class="card-buttons">
                                <button class="btn btn-detail" onclick="showDetail(<?php echo $row['id_wisata']; ?>)">
                                    <i class="fa fa-info-circle"></i> Detail
                                </button>
                                <button class="btn btn-favorit" onclick="toggleFavorit(<?php echo $row['id_wisata']; ?>)">
                                    <i class="fa fa-heart"></i> Favorit
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-data" style="grid-column: 1/-1;">
                    <i class="fa fa-search" style="font-size: 48px; color: #ddd; margin-bottom: 20px;"></i>
                    <p>Tidak ada wisata yang ditemukan</p>
                </div>
            <?php endif; ?>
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

        function showDetail(id) {
            window.location.href = 'detail.php?id=' + id;
        }

        function toggleFavorit(id) {
            <?php if(isset($_SESSION['id_user'])): ?>
                fetch('proses_favorit.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'id_wisata=' + id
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