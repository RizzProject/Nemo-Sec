<?php
session_start();
include '../config/koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query  = "SELECT * FROM admin WHERE username = '$username' AND password = '$password'";
$hasil  = mysqli_query($koneksi, $query);
$data   = mysqli_fetch_assoc($hasil);

if ($data) {
    $_SESSION['admin_id']       = $data['id'];
    $_SESSION['admin_username'] = $data['username'];
    $_SESSION['role']           = 'admin';
    header("Location: ../admin/dashboard.php");
} else {
    header("Location: login_admin.php?error=1");
}
exit;
?>
