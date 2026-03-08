<?php
session_start();
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login_admin.php");
    exit;
}
include '../config/koneksi.php';

$query_barang   = "SELECT COUNT(*) AS total FROM barang";
$hasil_barang   = mysqli_query($koneksi, $query_barang);
$data_barang    = mysqli_fetch_assoc($hasil_barang);
$total_barang   = $data_barang['total'];

$query_users    = "SELECT COUNT(*) AS total FROM users";
$hasil_users    = mysqli_query($koneksi, $query_users);
$data_users     = mysqli_fetch_assoc($hasil_users);
$total_users    = $data_users['total'];

$query_stok     = "SELECT SUM(stok) AS total FROM barang";
$hasil_stok     = mysqli_query($koneksi, $query_stok);
$data_stok      = mysqli_fetch_assoc($hasil_stok);
$total_stok     = $data_stok['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <h5>⚙️ Admin Panel</h5>
            <a href="dashboard.php" class="active">🏠 Dashboard</a>
            <a href="barang.php">📦 Data Barang</a>
            <a href="users.php">👥 Data Users</a>
            <hr style="border-color:#495057">
            <a href="../auth/logout.php" style="color:#ff6b6b">🚪 Logout</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4>Dashboard Admin</h4>
                <span class="badge bg-primary">👋 Halo, <?php echo $_SESSION['admin_username']; ?></span>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card shadow text-white bg-primary">
                        <div class="card-body text-center">
                            <h1><?php echo $total_barang; ?></h1>
                            <p class="mb-0">📦 Total Jenis Barang</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card shadow text-white bg-success">
                        <div class="card-body text-center">
                            <h1><?php echo $total_stok; ?></h1>
                            <p class="mb-0">🗂️ Total Stok Barang</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card shadow text-white bg-info">
                        <div class="card-body text-center">
                            <h1><?php echo $total_users; ?></h1>
                            <p class="mb-0">👥 Total Users</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow mt-3">
                <div class="card-header">
                    <strong>📋 Informasi Sistem</strong>
                </div>
                <div class="card-body">
                    <p>Selamat datang di <strong>Sistem CRUD Barang</strong>.</p>
                    <a href="barang.php" class="btn btn-primary me-2">📦 Kelola Barang</a>
                    <a href="users.php" class="btn btn-info">👥 Kelola Users</a>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
