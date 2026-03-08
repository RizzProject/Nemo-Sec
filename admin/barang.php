<?php
session_start();
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login_admin.php");
    exit;
}
include '../config/koneksi.php';

$query_barang   = "SELECT * FROM barang ORDER BY id ASC";
$hasil_barang   = mysqli_query($koneksi, $query_barang);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4>📦 Data Barang</h4>
                <a href="tambah_barang.php" class="btn btn-primary">+ Tambah Barang</a>
            </div>

            <?php if (isset($_GET['pesan'])): ?>
                <?php if ($_GET['pesan'] == 'tambah'): ?>
                    <div class="alert alert-success">Data barang berhasil ditambahkan!</div>
                <?php elseif ($_GET['pesan'] == 'edit'): ?>
                    <div class="alert alert-success">Data barang berhasil diubah!</div>
                <?php elseif ($_GET['pesan'] == 'hapus'): ?>
                    <div class="alert alert-warning">Data barang berhasil dihapus!</div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="card shadow">
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($barang = mysqli_fetch_assoc($hasil_barang)):
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $barang['nama_barang']; ?></td>
                                <td>Rp <?php echo number_format($barang['harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <span class="badge <?php echo $barang['stok'] > 0 ? 'bg-success' : 'bg-danger'; ?>">
                                        <?php echo $barang['stok']; ?> unit
                                    </span>
                                </td>
                                <td>
                                    <a href="edit_barang.php?id=<?php echo $barang['id']; ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                                    <a href="hapus_barang.php?id=<?php echo $barang['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus barang ini?')">🗑️ Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
