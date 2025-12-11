<?php
session_start();
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>JOGJAVA</title>
   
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

            <div class="icon">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            
        </nav>
    </header>
    
    <div class="background">
        <img src="foto/9a7a430c2e353c7402bf8b2fb0610467.jpg" alt="Background">

        <div class="judul">
        <h1>SELAMAT DATANG DI JOGJAVA</h1><br>
    </div>
    </div>

    <div class="category-menu">
    <a href="kategori.php?kategori=kuliner" class="category-item">
        <div class="category-circle">
            <i class="fa-solid fa-utensils"></i>
        </div>
        <span>KULINER</span>
    </a>
    
    <a href="kategori.php?kategori=pantai" class="category-item">
        <div class="category-circle">
            <i class="fa-solid fa-water"></i>
        </div>
        <span>PANTAI</span>
    </a>
    
    <a href="kategori.php?kategori=sejarah" class="category-item">
        <div class="category-circle">
            <i class="fa-solid fa-monument"></i>
        </div>
        <span>SEJARAH</span>
    </a>
    
    <a href="kategori.php?kategori=gunung" class="category-item">
        <div class="category-circle">
            <i class="fa-solid fa-mountain"></i>
        </div>
        <span>GUNUNG</span>
    </a>
    
    <a href="kategori.php?kategori=budaya" class="category-item">
        <div class="category-circle">
            <i class="fa-solid fa-landmark"></i>
        </div>
        <span>BUDAYA</span>
    </a>
</div>

<div class="in1">
    <div class="ket1">
        <p><b>GUNUNG MERAPI</b> itu salah satu tempat yang wajib banget kamu datengin kalau main ke Jogja.</p>
        <p>Dari kejauhan aja udah keliatan gagah, apalagi pas kamu mulai naik ke kawasan lerengnya udah beda banget vibes nya. </p>
        <p>Di sini kamu bisa seru-seruan naik jeep buat lava tour, lihat sisa erupsi yang sekarang jadi spot wisata keren, dan nikmatin udara seger khas pegunungan.</p>
        <p>Banyak cerita dan pemandangan yang bikin kamu bakal bilang, "wah… ternyata Merapi sekeren ini, ya."</p>
    </div>

    <img src="foto\mrp.png" alt="gunung merapi">
</div>

<div class="in2">
    <img src="foto/gudeg bakpia 1.png" alt="gudeg dan bakpia">
    
    <div class="ket2">
        <p><b>GUDEG</b> & <b>BAKPIA</b> Jogja itu dua kuliner yang selalu sukses bikin orang jatuh cinta sama Jogja.</p>
        <p>Gudeg dengan rasa manis-gurihnya dimasak pelan sampai teksturnya lembut dan aromanya bikin laper bahkan sebelum nyuap.</p>
        <p>Bakpia jadi temen ngemil yang pas banget kulit tipis lembut, isiannya manis, dan sekali coba biasanya langsung ngambil lagi.</p>
        <p>Perpaduan dua makanan ini bikin pengalaman jalan-jalan di Jogja makin lengkap, dengan sensasi hangat dan santai yang cuma bisa kamu temuin di kota ini.</p>
    </div>
</div>

<div class="batik">
    <img src="foto\batik.png" alt="">
</div>

<div class="gly">
    <h1>GALLERY</h1>
    <p>disini tempatnya foto-foto cantik yang pasti kamu suka. sekali lihat pasti</p>
    <p>langsung jatuh cinta sama tempatnya :D</p>
    <p>yuk kepoin !!</p>
</div>

<div class="brs">
    <img src="foto\tuja.png" alt="tugu jogja">
    <img src="foto\pantaiii.png" alt="pantai">
    <img src="foto\bch.png" alt="heha pantai">
    <img src="foto\sisa hartaku.png" alt="sisa hartaku">
</div>

<div class="ln">
    <img src="foto\bakpia.png" alt="bakpia">
    <img src="foto\Benteng Vredeburg.png" alt="benteng">
    <img src="foto\gudg.png" alt="gudeg">
</div>

<footer>
    <div class="gr">
        <div class="ket">
        <p>Wisata Jogja hadir untuk menemani perjalananmu</p>
        <p>menjelajahi pantai, alam, budaya, kuliner,</p>
        <p>dan hiburan terbaik di Yogyakarta</p>
        </div>

        <div class="bulat">
            <img src="foto\Rectangle.png" alt="logo">
        </div>

        <div class="nav-tools">
        <a href="index.php">BERANDA</a><br>
        <a href="favorit.php">FAVORIT</a><br>
        <a href="kontak.php">KONTAK</a>
        </div>
    </div>
</footer>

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
</script>
    
</body>
</html>