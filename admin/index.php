<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}
// Ambil data nama sekolah untuk ditampilkan di judul
require 'core/koneksi.php';
$nama_sekolah_query = mysqli_query($koneksi, "SELECT konten FROM pengaturan WHERE nama_pengaturan = 'nama_sekolah'");
$nama_sekolah = mysqli_fetch_assoc($nama_sekolah_query)['konten'] ?? 'DispenMAD';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - <?php echo htmlspecialchars($nama_sekolah); ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS Kustom untuk Tema Admin -->
    <link rel="stylesheet" href="../assets/css/admin_style.css">
</head>
<body class="login-body">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-11 col-sm-8 col-md-6 col-lg-4">
            <div class="card login-card shadow-lg border-0">
                <div class="card-header text-center text-white p-4">
                    <img src="../assets/img/logo-kemenag.png" alt="Logo Kemenag" style="height: 60px; margin-bottom: 10px;">
                    <h4 class="mb-0">ADMIN PANEL</h4>
                    <p class="mb-0 small"><?php echo htmlspecialchars($nama_sekolah); ?></p>
                </div>
                <div class="card-body p-4">
                    <?php if(isset($_GET['error'])): ?>
                        <div class="alert alert-danger text-center small p-2">Username atau password salah!</div>
                    <?php endif; ?>
                    
                    <form action="proses_login.php" method="POST">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary">LOGIN</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
