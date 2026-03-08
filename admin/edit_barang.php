<?php
session_start();
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login_admin.php");
    exit;
}
include '../config/koneksi.php';

$id             = $_GET['id'];
$query          = "SELECT * FROM barang WHERE id = '$id'";
$hasil          = mysqli_query($koneksi, $query);
$barang         = mysqli_fetch_assoc($hasil);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_barang    = $_POST['nama_barang'];
    $harga          = $_POST['harga'];
    $stok           = $_POST['stok'];

    $query_update = "UPDATE barang SET nama_barang = '$nama_barang', harga = '$harga', stok = '$stok' WHERE id = '$id'";
    mysqli_query($koneksi, $query_update);

    header("Location: barang.php?pesan=edit");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <h5>⚙️ Admin Panel</h5>
            <a href="dashboard.php">🏠 Dashboard</a>
            <a href="barang.php" class="active">📦 Data Barang</a>
            <a href="users.php">👥 Data Users</a>
            <hr style="border-color:#495057">
            <a href="../auth/logout.php" style="color:#ff6b6b">🚪 Logout</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 main-content">
            <h4 class="mb-4">✏️ Edit Barang</h4>

            <div class="card shadow col-md-6">
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" class="form-control" name="nama_barang" value="<?php echo $barang['nama_barang']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number" class="form-control" name="harga" value="<?php echo $barang['harga']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" class="form-control" name="stok" value="<?php echo $barang['stok']; ?>" required>
                        </div>
                        <button type="submit" class="btn btn-warning">💾 Update</button>
                        <a href="barang.php" class="btn btn-secondary ms-2">Batal</a>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
