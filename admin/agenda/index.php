<?php 
require '../templates/header.php';

// Proses update jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $agenda_konten = $_POST['agenda_sekolah'];

    $stmt = mysqli_prepare($koneksi, "UPDATE pengaturan SET konten = ? WHERE nama_pengaturan = 'agenda_sekolah'");
    mysqli_stmt_bind_param($stmt, "s", $agenda_konten);
    mysqli_stmt_execute($stmt);
    
    $pesan_sukses = "Agenda sekolah berhasil diperbarui!";
}

// Ambil data agenda saat ini untuk ditampilkan di form
$query = mysqli_query($koneksi, "SELECT konten FROM pengaturan WHERE nama_pengaturan = 'agenda_sekolah'");
$data_agenda = mysqli_fetch_assoc($query)['konten'];
?>

<div class="container-fluid px-0">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h2">Kelola Agenda Sekolah</h1>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <?php if(isset($pesan_sukses)): ?>
                <div class="alert alert-success"><?php echo $pesan_sukses; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="agenda_sekolah" class="form-label fw-bold">Isi Agenda</label>
                    <p class="text-muted small">Ketik satu agenda per baris. Setiap baris baru akan menjadi satu poin dalam daftar agenda di display.</p>
                    <textarea name="agenda_sekolah" id="agenda_sekolah" class="form-control" rows="10"><?php echo htmlspecialchars($data_agenda); ?></textarea>
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary px-4" style="background-color: var(--kemenag-green); border-color: var(--kemenag-green);">
                        <i class="bi bi-save-fill me-2"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require '../templates/footer.php'; ?>
