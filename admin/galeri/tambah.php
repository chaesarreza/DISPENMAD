<?php 
require '../templates/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul_media = $_POST['judul_media'];
    $path_file = '';

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "../../uploads/galeri/";
        $nama_file_unik = uniqid() . '-' . basename($_FILES["foto"]["name"]);
        $target_file = $target_dir . $nama_file_unik;
        
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            $path_file = $nama_file_unik;
        }
    }

    if (!empty($path_file)) {
        $query = "INSERT INTO galeri (judul_media, tipe_media, path_file) VALUES (?, 'foto', ?)";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "ss", $judul_media, $path_file);
        
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Foto berhasil ditambahkan!'); window.location.href='index.php';</script>";
            exit();
        }
    }
}
?>

<div class="container-fluid px-0">
    <div class="row mb-4"><div class="col"><h1 class="h2">Tambah Foto Baru</h1></div></div>
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="judul_media" class="form-label fw-bold">Judul Foto</label>
                    <input type="text" name="judul_media" id="judul_media" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="foto" class="form-label fw-bold">Pilih File Foto</label>
                    <input type="file" name="foto" id="foto" class="form-control" accept="image/*" required>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary px-4" style="background-color: var(--kemenag-green); border-color: var(--kemenag-green);">
                        <i class="bi bi-save-fill me-2"></i> Simpan Foto
                    </button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require '../templates/footer.php'; ?>
