<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem CRUD Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h3 class="mb-0">Sistem CRUD Barang</h3>
                </div>
                <div class="card-body text-center py-5">
                    <p class="mb-4 text-muted">Silakan pilih login sesuai hak akses Anda</p>

                    <div class="d-grid gap-3 col-8 mx-auto">
                        <a href="auth/login_admin.php" class="btn btn-primary btn-lg">
                            🔐 Login Admin
                        </a>
                        <a href="auth/register_admin.php" class="btn btn-outline-primary">
                            📝 Registrasi Admin
                        </a>
                        <a href="auth/login_user.php" class="btn btn-success btn-lg">
                            👤 Login User
                        </a>
                        <a href="auth/register_user.php" class="btn btn-outline-success">
                            📝 Registrasi User
                        </a>
                    </div>
                </div>
                <div class="card-footer text-center text-muted small">
                    &copy; 2026 Sistem CRUD Barang
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
