<?php
include '../config/koneksi.php';

$username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
$password = mysqli_real_escape_string($koneksi, $_POST['password']);
$confirmPassword = mysqli_real_escape_string($koneksi, $_POST['confirm_password']);

if ($password !== $confirmPassword) {
    header('Location: register_admin.php?error=password');
    exit;
}

$cek = mysqli_query($koneksi, "SELECT id FROM admin WHERE username = '$username' LIMIT 1");
if (mysqli_num_rows($cek) > 0) {
    header('Location: register_admin.php?error=exists');
    exit;
}

$query = "INSERT INTO admin (username, password) VALUES ('$username', '$password')";
mysqli_query($koneksi, $query);

header('Location: login_admin.php?register=success');
exit;
?>
