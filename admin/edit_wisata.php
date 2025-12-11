<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../login.php?error=Akses ditolak!");
    exit;
}

$id_wisata = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : '';

if(empty($id_wisata)) {
    header("location:dashboard.php");
    exit;
}

$sql = "SELECT * FROM wisata WHERE id_wisata = '$id_wisata'";
$query = mysqli_query($koneksi, $sql);

if(mysqli_num_rows($query) == 0) {
    header("location:dashboard.php?error=Data tidak ditemukan!");
    exit;
}

$wisata = mysqli_fetch_assoc($query);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_wisata = mysqli_real_escape_string($koneksi, $_POST['nama_wisata']);
    $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $url_gambar = mysqli_real_escape_string($koneksi, $_POST['url_gambar']);
    
    $sql = "UPDATE wisata SET 
            nama_wisata = '$nama_wisata',
            lokasi = '$lokasi',
            kategori = '$kategori',
            deskripsi = '$deskripsi',
            url_gambar = '$url_gambar'
            WHERE id_wisata = '$id_wisata'";
    
    $query = mysqli_query($koneksi, $sql);
    
    if($query) {
        header("location:dashboard.php?success=Wisata berhasil diupdate!");
        exit;
    } else {
        $error = "Gagal mengupdate wisata!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Edit Wisata - JOGJAVA Admin</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f5;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background-color: #a47912;
            padding: 30px 0;
        }

        .sidebar h2 {
            color: white;
            text-align: center;
            margin-bottom: 40px;
            font-size: 24px;
        }

        .sidebar a {
            display: block;
            padding: 15px 30px;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }

        .sidebar a:hover {
            background-color: rgba(255,255,255,0.2);
            border-left: 4px solid white;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .form-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            max-width: 800px;
        }

        .form-container h1 {
            color: #333;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Poppins';
            font-size: 14px;
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #a47912;
        }

        .form-buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-family: 'Poppins';
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-primary {
            background-color: #a47912;
            color: white;
        }

        .btn-primary:hover {
            background-color: #8a6510;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .image-preview {
            margin-top: 10px;
            max-width: 300px;
        }

        .image-preview img {
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>JOGJAVA ADMIN</h2>
        <a href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
        <a href="dashboard.php"><i class="fa fa-map-marked-alt"></i> Kelola Wisata</a>
        <a href="pesan_kontak.php"><i class="fa fa-envelope"></i> Pesan Kontak</a>
        <a href="../logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="form-container">
            <h1>Edit Data Wisata</h1>

            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="nama_wisata">Nama Wisata *</label>
                    <input type="text" id="nama_wisata" name="nama_wisata" value="<?php echo htmlspecialchars($wisata['nama_wisata']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="lokasi">Lokasi *</label>
                    <input type="text" id="lokasi" name="lokasi" value="<?php echo htmlspecialchars($wisata['lokasi']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori *</label>
                    <select id="kategori" name="kategori" required>
                        <option value="pantai" <?php echo $wisata['kategori'] == 'pantai' ? 'selected' : ''; ?>>Pantai</option>
                        <option value="gunung" <?php echo $wisata['kategori'] == 'gunung' ? 'selected' : ''; ?>>Gunung</option>
                        <option value="budaya" <?php echo $wisata['kategori'] == 'budaya' ? 'selected' : ''; ?>>Budaya</option>
                        <option value="sejarah" <?php echo $wisata['kategori'] == 'sejarah' ? 'selected' : ''; ?>>Sejarah</option>
                        <option value="kuliner" <?php echo $wisata['kategori'] == 'kuliner' ? 'selected' : ''; ?>>Kuliner</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi Singkat *</label>
                    <textarea id="deskripsi" name="deskripsi" required><?php echo htmlspecialchars($wisata['deskripsi']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="url_gambar">URL Gambar *</label>
                    <input type="url" id="url_gambar" name="url_gambar" value="<?php echo htmlspecialchars($wisata['url_gambar']); ?>" required>
                    <div class="image-preview">
                        <img src="<?php echo $wisata['url_gambar']; ?>" alt="Preview" id="preview">
                    </div>
                </div>

                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save"></i> Update
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('url_gambar').addEventListener('input', function() {
            document.getElementById('preview').src = this.value;
        });
    </script>
</body>
</html>