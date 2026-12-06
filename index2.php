
<?php
require '../config/koneksi.php';

$sql = "SELECT obat.*, kategori_obat.nama_kategori
        FROM obat
        INNER JOIN kategori_obat ON obat.id_kategori = kategori_obat.id_kategori
        ORDER BY obat.id_obat DESC";
$query = mysqli_query($connection, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Obat</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <nav class="navbar">
        <h1>Apotek Sehat</h1>
        <ul>
            <li><a href="../index.php">Dashboard</a></li>
            <li><a href="../kategori/index.php">Kategori Obat</a></li>
            <li><a href="index.php" class="active">Data Obat</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="header-section">
            <h2>Daftar Persediaan Obat</h2>
            <a href="tambah.php" class="btn btn-primary">+ Tambah Obat</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Obat</th>
                    <th>Nama Obat</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th width="18%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($query)) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['kode_obat']) ?></td>
                    <td><strong><?= htmlspecialchars($row['nama_obat']) ?></strong></td>
                    <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                    <td><?= $row['stok'] ?> pcs</td>
                    <td>
                        <a href="edit.php?id=<?= $row['id_obat'] ?>" class="btn btn-warning">Edit</a>
                        <a href="hapus.php?id=<?= $row['id_obat'] ?>" class="btn btn-danger"
                        onclick="return confirm('Hapus obat ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
