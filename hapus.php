<?php
require_once "../config/koneksi.php";

$id = $_GET['id'];
$stmt = mysqli_prepare($connection, "DELETE FROM obat WHERE id_obat = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
header("Location: index.php?pesan=hapus");
exit;
?>


