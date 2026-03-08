<?php
session_start();
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login_admin.php");
    exit;
}
include '../config/koneksi.php';

$id     = $_GET['id'];
$query  = "SELECT * FROM users WHERE id = '$id'";
$hasil  = mysqli_query($koneksi, $query);
$user   = mysqli_fetch_assoc($hasil);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username   = $_POST['username'];
    $password   = $_POST['password'];

    $query_update = "UPDATE users SET username = '$username', password = '$password' WHERE id = '$id'";
    mysqli_query($koneksi, $query_update);

    header("Location: users.php?pesan=edit");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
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
            <a href="barang.php">📦 Data Barang</a>
            <a href="users.php" class="active">👥 Data Users</a>
            <hr style="border-color:#495057">
            <a href="../auth/logout.php" style="color:#ff6b6b">🚪 Logout</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 main-content">
            <h4 class="mb-4">✏️ Edit User</h4>

            <div class="card shadow col-md-6">
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" value="<?php echo $user['username']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="text" class="form-control" name="password" value="<?php echo $user['password']; ?>" required>
                        </div>
                        <button type="submit" class="btn btn-warning">💾 Update</button>
                        <a href="users.php" class="btn btn-secondary ms-2">Batal</a>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
