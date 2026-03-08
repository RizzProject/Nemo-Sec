<?php
session_start();
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login_admin.php");
    exit;
}
include '../config/koneksi.php';

$id     = $_GET['id'];
$query  = "DELETE FROM barang WHERE id = '$id'";
mysqli_query($koneksi, $query);

header("Location: barang.php?pesan=hapus");
exit;
?>
