
<?php
require 'config/koneksi.php';

$jml_kategori = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) as total FROM kategori_obat"))['total'];
$jml_obat     = mysqli_fetch_assoc(mysqli_query($connection, "SELECT COUNT(*) as total FROM obat"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Sistem Apotek</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="navbar">
        <h1>Apotek Sehat</h1>
        <ul>
            <li><a href="index.php" class="active">Dashboard</a></li>
            <li><a href="kategori/index.php">Kategori Obat</a></li>
            <li><a href="obat/index.php">Data Obat</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="header-section">
            <h2>Dashboard Apotek</h2>
        </div>
        <p>Selamat datang di praktikum CRUD PHP Native dengan relasi tabel <strong>Kategori Obat</strong> dan <strong>Obat</strong>.</p>

        <div class="card-grid">
            <div class="card">
                <h3>Total Kategori Obat</h3>
                <p><?= $jml_kategori ?> Kategori</p>
            </div>
            <div class="card">
                <h3>Total Jenis Obat</h3>
                <p><?= $jml_obat ?> Item</p>
            </div>
        </div>
    </div>
</body>
</html>
