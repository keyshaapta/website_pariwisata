<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="kontak.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>kontak</title>
  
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

    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success" id="alert">
            <i class="fa fa-check-circle"></i>
            <?php echo htmlspecialchars($_GET['success']); ?>
        </div>
    <?php endif; ?>

    <?php if(isset($_GET['error'])): ?>
        <div class="alert alert-error" id="alert">
            <i class="fa fa-exclamation-circle"></i>
            <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <div class="slider-container">
        
        <div class="slider">

            <div class="slide active">
                <img src="foto/mangunan.jpg" alt="Slide 1">
            </div>
            <div class="slide">
                <img src="foto/kukup.jpg" alt="Slide 2">
            </div>
            <div class="slide">
                <img src="foto/hand place.jpg" alt="Slide 3">
            </div>
            <div class="slide">
                <img src="foto/world trav.jpg" alt="Slide 4">
            </div>

            <div class="ket">
                <h1>AYO ISI SARANMU DISINI</h1>
            </div>
        </div>
    </div>

    <div class="mix">
    <div class="card">
        <form action="P_kontak.php" method="GET">
            <label for="">Nama</label><br>
            <input type="text" name="nama" id="" required><br><br><br>

            <label for="">Email</label><br>
            <input type="email" name="email" id="" required><br><br><br>

            <label for="">Pesan</label><br>
            <textarea name="pesan" id="" required></textarea><br><br>

            <button type="submit">Kirim</button>
        </form>
    </div>

    <div class="jogja">
        <h1>J</h1>
        <h1>O</h1>
        <h1>G</h1>
        <h1>J</h1>
        <h1>A</h1>
        <h1>V</h1>
        <h1>A</h1>
    </div>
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

    <script src="slider.js"></script>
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

        const alert = document.getElementById('alert');
        if(alert) {
            setTimeout(() => {
                alert.style.animation = 'slideOut 0.5s ease';
                setTimeout(() => {
                    alert.remove();
                }, 500);
            }, 5000);
        }
    </script>
</body>
</html>