
<?php
require '../config/koneksi.php';

// Ambil data kategori untuk dropdown
$kategori = mysqli_query($connection, "SELECT * FROM kategori_obat ORDER BY nama_kategori ASC");

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode        = trim($_POST['kode_obat']);
    $nama        = trim($_POST['nama_obat']);
    $id_kategori = (int) $_POST['id_kategori'];
    $harga       = (int) $_POST['harga'];
    $stok        = (int) $_POST['stok'];

    // Cek apakah kode obat sudah digunakan
    $cek = mysqli_prepare($connection, 
        "SELECT kode_obat FROM obat WHERE kode_obat = ?"
    );

    mysqli_stmt_bind_param($cek, "s", $kode);
    mysqli_stmt_execute($cek);

    $hasil = mysqli_stmt_get_result($cek);

    if (mysqli_num_rows($hasil) > 0) {
        $error = "Kode obat sudah digunakan! Silakan gunakan kode lain.";
    } else {

        // Simpan data obat
        $stmt = mysqli_prepare($connection, 
            "INSERT INTO obat (kode_obat, nama_obat, id_kategori, harga, stok)
             VALUES (?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssiii",
            $kode,
            $nama,
            $id_kategori,
            $harga,
            $stok
        );

        mysqli_stmt_execute($stmt);

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Obat</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <div class="header-section">
            <h2>Tambah Data Obat</h2>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </div>

        <?php if ($error != '') : ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Kode Obat</label>
                <input type="text"
                       name="kode_obat"
                       class="form-control"
                       required
                       placeholder="Contoh: OBT-004"
                       value="<?= htmlspecialchars($_POST['kode_obat'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Nama Obat</label>
                <input type="text"
                       name="nama_obat"
                       class="form-control"
                       required
                       placeholder="Contoh: Ibuprofen 400mg"
                       value="<?= htmlspecialchars($_POST['nama_obat'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Kategori Obat</label>
                <select name="id_kategori" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>

                    <?php while ($kat = mysqli_fetch_assoc($kategori)) : ?>
                        <option value="<?= $kat['id_kategori'] ?>"
                            <?= (isset($_POST['id_kategori']) && $_POST['id_kategori'] == $kat['id_kategori']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($kat['nama_kategori']) ?>
                        </option>
                    <?php endwhile; ?>

                </select>
            </div>

            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number"
                       name="harga"
                       class="form-control"
                       required
                       min="0"
                       value="<?= htmlspecialchars($_POST['harga'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Stok Awal</label>
                <input type="number"
                       name="stok"
                       class="form-control"
                       required
                       min="0"
                       value="<?= htmlspecialchars($_POST['stok'] ?? '') ?>">
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Obat
            </button>
        </form>
    </div>
</body>
</html>
