<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['id_user'])) {
    header("location:login.php?error=Login dulu untuk melihat favorit");
    exit;
}

$id_user = $_SESSION['id_user'];

$sql = "SELECT w.*, f.id_favorit 
        FROM favorit f 
        JOIN wisata w ON f.id_wisata = w.id_wisata 
        WHERE f.id_user = '$id_user' 
        ORDER BY f.created_at DESC";
$query = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="favorit.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Favorit - JOGJAVA</title>
    <style>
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

        .btn-hapus {
            background-color: #ff6b6b;
            color: white;
        }

        .btn-hapus:hover {
            background-color: #ee5a52;
        }

        .no-data {
            text-align: center;
            padding: 100px 50px;
            color: #999;
        }

        .no-data i {
            font-size: 80px;
            color: #ddd;
            margin-bottom: 20px;
        }

        .no-data p {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .no-data a {
            display: inline-block;
            padding: 12px 30px;
            background-color: #a47912;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-family: 'Poppins';
            transition: all 0.3s;
        }

        .no-data a:hover {
            background-color: #8a6510;
        }

        .user-info {
            position: relative;
            cursor: pointer;
        }
        
        .user-button {
            background-color: #a47912;
            padding: 5px 20px;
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

            <div class="user-info" onclick="toggleDropdown()">
                <div class="user-button">
                    Halo, <?php echo htmlspecialchars($_SESSION['username']); ?>
                </div>
                <div class="user-dropdown" id="userDropdown">
                    <a href="logout.php">Logout</a>
                </div>
            </div>

            <div class="icon">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div> 
        </nav>
    </header>

    <div class="container">
        <div class="header-section">
            <h1>WISATA FAVORIT SAYA</h1>
        </div>

        <?php if(mysqli_num_rows($query) > 0): ?>
            <div class="wisata-grid">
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
                                <button class="btn btn-hapus" onclick="hapusFavorit(<?php echo $row['id_wisata']; ?>)">
                                    <i class="fa fa-trash"></i> Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-data">
                <i class="fa fa-heart-broken"></i>
                <p>Belum ada wisata favorit</p>
                <p style="font-size: 14px; color: #bbb;">Yuk tambahkan wisata favorit kamu!</p>
                <a href="kategori.php">Jelajahi Wisata</a>
            </div>
        <?php endif; ?>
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

        function hapusFavorit(id) {
            if(confirm('Yakin ingin menghapus dari favorit?')) {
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
            }
        }
    </script>
</body>
</html>