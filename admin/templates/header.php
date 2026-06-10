<?php
// File: /admin/templates/header.php
require __DIR__ . '/../core/auth_check.php';
require __DIR__ . '/../core/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - DispenMAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/dispenmad/assets/css/admin_style.css">
</head>
<body>

<div class="d-flex">
    <!-- Sidebar Navigasi -->
    <nav class="sidebar">
        <div class="sidebar-header">
            <a href="/dispenmad/admin/dashboard.php" class="fs-4">
                <i class="bi bi-display-fill"></i> DispenMAD
            </a>
        </div>
        <ul class="nav flex-column sidebar-nav">
            <li class="nav-item"><a class="nav-link" href="/dispenmad/admin/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="/dispenmad/admin/header/"><i class="bi bi-window-desktop"></i> Header</a></li>
            <li class="nav-item"><a class="nav-link" href="/dispenmad/admin/visimisi.php"><i class="bi bi-gem"></i> Visi & Misi</a></li>
            <li class="nav-item"><a class="nav-link" href="/dispenmad/admin/agenda/"><i class="bi bi-calendar-event"></i> Agenda</a></li>
            <li class="nav-item"><a class="nav-link" href="/dispenmad/admin/siswa/"><i class="bi bi-card-list"></i> Data Siswa</a></li>
            <li class="nav-item"><a class="nav-link" href="/dispenmad/admin/pegawai/"><i class="bi bi-person-badge"></i> Data Pegawai</a></li>
            <li class="nav-item"><a class="nav-link" href="/dispenmad/admin/guru/"><i class="bi bi-person-lines-fill"></i> Profil Guru</a></li>
            <li class="nav-item"><a class="nav-link" href="/dispenmad/admin/galeri/"><i class="bi bi-images"></i> Galeri Foto</a></li> <!-- DIUBAH -->
            <li class="nav-item"><a class="nav-link" href="/dispenmad/admin/video/"><i class="bi bi-camera-video-fill"></i> Galeri Video</a></li> <!-- DITAMBAHKAN -->
            <li class="nav-item"><a class="nav-link" href="/dispenmad/admin/lokasi/"><i class="bi bi-geo-alt-fill"></i> Lokasi Sholat</a></li>
        </ul>
        <div class="sidebar-footer">
             <a href="/dispenmad/admin/logout.php" class="btn btn-danger w-100">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </nav>

    <!-- Konten Utama -->
    <div class="main-content">
        <button class="btn btn-dark d-lg-none mb-3" id="sidebar-toggler"><i class="bi bi-list"></i> Menu</button>
        <div class="top-bar d-none d-lg-flex">
            <span>Selamat Datang, <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong></span>
        </div>
