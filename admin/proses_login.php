<?php
// admin/proses_login.php
session_start();
require 'core/koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM admin WHERE username = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    // Verifikasi password yang di-hash
    if (password_verify($password, $row['password'])) {
        $_SESSION['admin_id'] = $row['id_admin'];
        $_SESSION['admin_username'] = $row['username'];
        header("Location: dashboard.php");
        exit();
    }
}

// Jika login gagal
header("Location: index.php?error=1");
exit();
?>