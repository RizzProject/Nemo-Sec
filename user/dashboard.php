<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login_user.php");
    exit;
}

include '../config/koneksi.php';

$cari = "";

if(isset($_GET['cari'])){
    $cari = $_GET['cari'];

    $query_barang = "SELECT * FROM barang 
                     WHERE nama_barang LIKE '%$cari%' 
                     OR harga LIKE '%$cari%' 
                     OR stok LIKE '%$cari%' 
                     ORDER BY id ASC";
}else{
    $query_barang = "SELECT * FROM barang ORDER BY id ASC";
}

$hasil_barang = mysqli_query($koneksi, $query_barang);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../style.css">

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
<div class="container">
<a class="navbar-brand">Sistem Barang</a>

<div class="ms-auto d-flex align-items-center gap-3">
<span class="text-white">
👤 <?php echo $_SESSION['user_username']; ?>
</span>

<a href="../auth/logout.php" class="btn btn-outline-light btn-sm">
🚪 Logout
</a>
</div>
</div>
</nav>

<div class="container mt-4">

<div class="d-flex justify-content-between align-items-center mb-3">
<h4>📦 Daftar Barang</h4>
<span class="badge bg-success">Hak Akses: User (View Only)</span>
</div>

<div class="alert alert-info">
ℹ️ Anda login sebagai <strong>User</strong>. Anda hanya dapat melihat daftar barang.
</div>

<div class="card shadow">
<div class="card-body">

<!-- SEARCH -->
<form method="GET" class="mb-3">
<div class="row">

<div class="col-md-6 col-lg-4 ms-auto">

<label class="form-label fw-semibold">Cari Barang</label>

<input 
type="text" 
name="cari"
class="form-control"
placeholder="Cari nama barang..."
value="<?php echo $cari; ?>"
>

</div>

</div>
</form>

<!-- TABEL BARANG -->
<table class="table table-bordered table-hover">

<thead>
<tr>
<th>No</th>
<th>Nama Barang</th>
<th>Harga</th>
<th>Stok</th>
<th>Status</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;

while ($barang = mysqli_fetch_assoc($hasil_barang)) :
?>

<tr>

<td><?php echo $no++; ?></td>

<td><?php echo $barang['nama_barang']; ?></td>

<td>
Rp <?php echo number_format($barang['harga'],0,',','.'); ?>
</td>

<td>
<?php echo $barang['stok']; ?> unit
</td>

<td>

<?php if ($barang['stok'] > 0) { ?>

<span class="badge bg-success">Tersedia</span>

<?php } else { ?>

<span class="badge bg-danger">Habis</span>

<?php } ?>

</td>

</tr>

<?php endwhile; ?>

</tbody>
</table>

</div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>