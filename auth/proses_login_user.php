<?php
session_start();
include '../config/koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query  = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
$hasil  = mysqli_query($koneksi, $query);
$data   = mysqli_fetch_assoc($hasil);

if ($data) {
    $_SESSION['user_id']       = $data['id'];
    $_SESSION['user_username'] = $data['username'];
    $_SESSION['role']          = 'user';
    header("Location: ../user/dashboard.php");
} else {
    header("Location: login_user.php?error=1");
}
exit;
?>
