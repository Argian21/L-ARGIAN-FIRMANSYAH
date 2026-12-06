
<?php
require '../config/koneksi.php';

$id = (int) $_GET['id'];

// Ambil data obat berdasarkan ID
$stmt = mysqli_prepare($connection, "SELECT * FROM obat WHERE id_obat = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$obat = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$obat) {
    header("Location: index.php");
    exit;
}

// Ambil data kategori untuk dropdown
$kategori = mysqli_query($connection, "SELECT * FROM kategori_obat ORDER BY nama_kategori ASC");

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode        = trim($_POST['kode_obat']);
    $nama        = trim($_POST['nama_obat']);
    $id_kategori = (int) $_POST['id_kategori'];
    $harga       = (int) $_POST['harga'];
    $stok        = (int) $_POST['stok'];

    // Cek kode obat agar tidak duplikat
    $cek = mysqli_prepare($connection, 
        "SELECT id_obat FROM obat WHERE kode_obat = ? AND id_obat != ?"
    );

    mysqli_stmt_bind_param($cek, "si", $kode, $id);
    mysqli_stmt_execute($cek);

    $hasil = mysqli_stmt_get_result($cek);

    if (mysqli_num_rows($hasil) > 0) {
        $error = "Kode obat sudah digunakan!";
    } else {

        // Update data obat
        $update = mysqli_prepare($connection,
            "UPDATE obat SET kode_obat=?, nama_obat=?, id_kategori=?, harga=?, stok=? WHERE id_obat=?"
        );

        mysqli_stmt_bind_param(
            $update,
            "ssiiii",
            $kode,
            $nama,
            $id_kategori,
            $harga,
            $stok,
            $id
        );

        mysqli_stmt_execute($update);

        header("Location: index.php");
        exit;
    }

    // Perbarui data tampilan jika kode duplikat
    $obat['kode_obat'] = $kode;
    $obat['nama_obat'] = $nama;
    $obat['id_kategori'] = $id_kategori;
    $obat['harga'] = $harga;
    $obat['stok'] = $stok;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Obat</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">

        <div class="header-section">
            <h2>Edit Data Obat</h2>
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
                <input type="text" name="kode_obat"
                    class="form-control"
                    value="<?= htmlspecialchars($obat['kode_obat']) ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Nama Obat</label>
                <input type="text" name="nama_obat"
                    class="form-control"
                    value="<?= htmlspecialchars($obat['nama_obat']) ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Kategori Obat</label>
                <select name="id_kategori" class="form-control" required>

                    <?php while ($kat = mysqli_fetch_assoc($kategori)) : ?>
                        <option value="<?= $kat['id_kategori'] ?>"
                            <?= $kat['id_kategori'] == $obat['id_kategori'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($kat['nama_kategori']) ?>
                        </option>
                    <?php endwhile; ?>

                </select>
            </div>

            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga"
                    class="form-control"
                    value="<?= htmlspecialchars($obat['harga']) ?>"
                    required min="0">
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok"
                    class="form-control"
                    value="<?= htmlspecialchars($obat['stok']) ?>"
                    required min="0">
            </div>

            <button type="submit" class="btn btn-primary">
                Update Obat
            </button>

        </form>
    </div>
</body>
</html>
