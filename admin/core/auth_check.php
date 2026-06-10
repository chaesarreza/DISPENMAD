<?php
// admin/core/auth_check.php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php"); // Alihkan ke halaman login jika belum login
    exit();
}
?>