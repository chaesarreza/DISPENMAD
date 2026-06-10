<?php 
require 'templates/header.php';

// Proses update jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $visi = $_POST['visi'];
    $misi = $_POST['misi'];

    $stmt_visi = mysqli_prepare($koneksi, "UPDATE pengaturan SET konten = ? WHERE nama_pengaturan = 'visi'");
    mysqli_stmt_bind_param($stmt_visi, "s", $visi);
    mysqli_stmt_execute($stmt_visi);

    $stmt_misi = mysqli_prepare($koneksi, "UPDATE pengaturan SET konten = ? WHERE nama_pengaturan = 'misi'");
    mysqli_stmt_bind_param($stmt_misi, "s", $misi);
    mysqli_stmt_execute($stmt_misi);
    
    $pesan_sukses = "Data Visi & Misi berhasil diperbarui!";
}

// Ambil data terkini dari DB
$query = mysqli_query($koneksi, "SELECT * FROM pengaturan WHERE nama_pengaturan IN ('visi', 'misi')");
$data = [];
while ($row = mysqli_fetch_assoc($query)) {
    $data[$row['nama_pengaturan']] = $row['konten'];
}
?>

<div class="container-fluid px-0">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h2">Kelola Visi & Misi</h1>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <?php if(isset($pesan_sukses)): ?>
                <div class="alert alert-success"><?php echo $pesan_sukses; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label for="visi" class="form-label fw-bold">Visi</label>
                    <textarea name="visi" id="visi" class="form-control" rows="4"><?php echo htmlspecialchars($data['visi']); ?></textarea>
                </div>
                
                <div class="mb-4">
                    <label for="misi" class="form-label fw-bold">Misi</label>
                    <p class="text-muted small">Tulis satu poin misi per baris.</p>
                    <textarea name="misi" id="misi" class="form-control" rows="8"><?php echo htmlspecialchars($data['misi']); ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary px-4" style="background-color: var(--kemenag-green); border-color: var(--kemenag-green);">
                    <i class="bi bi-save-fill me-2"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>

<?php require 'templates/footer.php'; ?>
