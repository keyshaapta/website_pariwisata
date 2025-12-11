<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:../login.php?error=Akses ditolak! Hanya admin yang bisa akses");
    exit;
}

$sql = "SELECT * FROM wisata ORDER BY kategori, id_wisata ASC";
$query = mysqli_query($koneksi, $sql);

$stats = mysqli_query($koneksi, "SELECT kategori, COUNT(*) as jumlah FROM wisata GROUP BY kategori");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Dashboard Admin - JOGJAVA</title>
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

        .sidebar a:hover,
        .sidebar a.active {
            background-color: rgba(255,255,255,0.2);
            border-left: 4px solid white;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: #333;
            font-size: 28px;
        }

        .btn {
            padding: 10px 20px;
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

        .btn-danger {
            background-color: #dc3545;
            color: white;
        }

        .btn-warning {
            background-color: #ffc107;
            color: #333;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stat-card i {
            font-size: 40px;
            color: #a47912;
            margin-bottom: 10px;
        }

        .stat-card h3 {
            font-size: 32px;
            color: #333;
            margin-bottom: 5px;
        }

        .stat-card p {
            color: #666;
            font-size: 14px;
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #a47912;
            color: white;
            font-weight: 600;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        .wisata-img {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }

        .badge {
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 12px;
            display: inline-block;
        }

        .badge-pantai { background-color: #17a2b8; color: white; }
        .badge-gunung { background-color: #28a745; color: white; }
        .badge-budaya { background-color: #ffc107; color: #333; }
        .badge-sejarah { background-color: #6c757d; color: white; }
        .badge-kuliner { background-color: #dc3545; color: white; }

        .action-buttons {
            display: flex;
            gap: 5px;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>JOGJAVA ADMIN</h2>
        <a href="dashboard.php" class="active"><i class="fa fa-home"></i> Dashboard</a>
        <a href="dashboard.php"><i class="fa fa-map-marked-alt"></i> Kelola Wisata</a>
        <a href="pesan_kontak.php"><i class="fa fa-envelope"></i> Pesan Kontak</a>
        <a href="../logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <div>
                <h1>Dashboard Admin</h1>
                <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
            </div>
            <a href="tambah_wisata.php" class="btn btn-primary">
                <i class="fa fa-plus"></i> Tambah Wisata Baru
            </a>
        </div>

        <div class="stats-container">
            <?php while($stat = mysqli_fetch_assoc($stats)): ?>
                <div class="stat-card">
                    <i class="fa fa-map-marker-alt"></i>
                    <h3><?php echo $stat['jumlah']; ?></h3>
                    <p>Wisata <?php echo ucfirst($stat['kategori']); ?></p>
                </div>
            <?php endwhile; ?>
        </div>

        <div class="table-container">
            <h2 style="margin-bottom: 20px;">Daftar Wisata</h2>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Wisata</th>
                        <th>Lokasi</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    mysqli_data_seek($query, 0); 
                    while($row = mysqli_fetch_assoc($query)): 
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td>
                                <img src="<?php echo $row['url_gambar']; ?>" alt="<?php echo htmlspecialchars($row['nama_wisata']); ?>" class="wisata-img">
                            </td>
                            <td><?php echo htmlspecialchars($row['nama_wisata']); ?></td>
                            <td><?php echo htmlspecialchars($row['lokasi']); ?></td>
                            <td>
                                <span class="badge badge-<?php echo $row['kategori']; ?>">
                                    <?php echo ucfirst($row['kategori']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="../detail.php?id=<?php echo $row['id_wisata']; ?>" class="btn btn-sm btn-primary" title="Detail" target="_blank">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a href="edit_wisata.php?id=<?php echo $row['id_wisata']; ?>" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="hapus_wisata.php?id=<?php echo $row['id_wisata']; ?>" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus wisata ini?')">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>