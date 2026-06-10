<?php 
require 'templates/header.php'; 

// --- Query untuk mengambil data statistik ---
$total_siswa_query = mysqli_query($koneksi, "SELECT SUM(jumlah_lk + jumlah_pr) as total FROM kelas");
$total_siswa = mysqli_fetch_assoc($total_siswa_query)['total'] ?? 0;

$total_pegawai_query = mysqli_query($koneksi, "SELECT SUM(pns_l + pns_p + pppk_l + pppk_p) as total FROM pegawai");
$total_pegawai = mysqli_fetch_assoc($total_pegawai_query)['total'] ?? 0;

$total_guru_query = mysqli_query($koneksi, "SELECT COUNT(id_guru) as total FROM guru");
$total_guru = mysqli_fetch_assoc($total_guru_query)['total'] ?? 0;
?>

<div class="container-fluid px-0">
    <!-- Judul Halaman -->
    <div class="row mb-4">
        <div class="col">
            <h1 class="h2">Dashboard</h1>
        </div>
    </div>

    <!-- Baris untuk Kartu Statistik -->
    <div class="row">
        <div class="col-md-6 col-xl-4 mb-4">
            <div class="card stat-card border-primary shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fs-3 fw-bold"><?php echo $total_siswa; ?></div>
                        <div class="text-muted">Total Siswa</div>
                    </div>
                    <i class="bi bi-people-fill display-3 text-primary opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-4 mb-4">
            <div class="card stat-card border-success shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fs-3 fw-bold"><?php echo $total_pegawai; ?></div>
                        <div class="text-muted">Total Pegawai</div>
                    </div>
                    <i class="bi bi-person-badge display-3 text-success opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-4 mb-4">
            <div class="card stat-card border-info shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fs-3 fw-bold"><?php echo $total_guru; ?></div>
                        <div class="text-muted">Profil Guru Terdata</div>
                    </div>
                    <i class="bi bi-person-video3 display-3 text-info opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Baris untuk Navigasi Cepat -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-compass-fill me-2"></i> Navigasi Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 col-lg-3 mb-3">
                            <a href="/dispenmad/admin/header/" class="btn btn-outline-dark w-100 h-100 quick-nav-btn"><i class="bi bi-window-desktop"></i><span>Pengaturan Header</span></a>
                        </div>
                        <div class="col-md-4 col-lg-3 mb-3">
                            <a href="/dispenmad/admin/visimisi.php" class="btn btn-outline-dark w-100 h-100 quick-nav-btn"><i class="bi bi-gem"></i><span>Visi & Misi</span></a>
                        </div>
                        <div class="col-md-4 col-lg-3 mb-3">
                            <a href="/dispenmad/admin/agenda/" class="btn btn-outline-dark w-100 h-100 quick-nav-btn"><i class="bi bi-calendar-event"></i><span>Kelola Agenda</span></a>
                        </div>
                        <div class="col-md-4 col-lg-3 mb-3">
                            <a href="/dispenmad/admin/galeri/" class="btn btn-outline-dark w-100 h-100 quick-nav-btn"><i class="bi bi-images"></i><span>Galeri</span></a>
                        </div>
                        <div class="col-md-4 col-lg-3 mb-3">
                            <a href="/dispenmad/admin/siswa/" class="btn btn-outline-dark w-100 h-100 quick-nav-btn"><i class="bi bi-card-list"></i><span>Data Siswa</span></a>
                        </div>
                        <div class="col-md-4 col-lg-3 mb-3">
                            <a href="/dispenmad/admin/guru/" class="btn btn-outline-dark w-100 h-100 quick-nav-btn"><i class="bi bi-person-lines-fill"></i><span>Profil Guru</span></a>
                        </div>
<!-- TAMBAHKAN BLOK TOMBOL BARU DI BAWAH INI -->
<div class="col-md-4 col-lg-3 mb-3">
    <a href="/dispenmad/admin/export.php" class="btn btn-success w-100 h-100 quick-nav-btn">
        <i class="bi bi-tv-fill"></i><span>Ekspor ke TV (USB)</span>
    </a>
</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require 'templates/footer.php'; ?>
