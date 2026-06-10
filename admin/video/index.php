<?php 
require '../templates/header.php';

// Ambil semua data VIDEO dari tabel galeri
$query = "SELECT * FROM galeri WHERE tipe_media = 'video' ORDER BY tgl_upload DESC";
$result = mysqli_query($koneksi, $query);
?>

<div class="container-fluid px-0">
    <div class="row mb-4">
        <div class="col d-flex justify-content-between align-items-center">
            <h1 class="h2">Kelola Galeri Video</h1>
            <a href="tambah.php" class="btn btn-primary" style="background-color: var(--kemenag-green); border-color: var(--kemenag-green);">
                <i class="bi bi-plus-circle-fill me-2"></i> Tambah Video
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped table-bordered">
                    <thead class="table-dark">
                        <tr><th>Preview</th><th>Judul</th><th>Sumber</th><th>Link / File</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <?php if ($row['sumber_video'] == 'youtube'): ?>
                                    <img src="https://img.youtube.com/vi/<?php echo htmlspecialchars($row['path_file']); ?>/default.jpg" width="120" alt="Thumbnail" class="rounded">
                                <?php else: ?>
                                    <video src="../../uploads/galeri/<?php echo htmlspecialchars($row['path_file']); ?>" width="120" class="rounded"></video>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['judul_media']); ?></td>
                            <td><?php echo ucfirst($row['sumber_video']); ?></td>
                            <td style="word-break: break-all;"><?php echo htmlspecialchars($row['path_file']); ?></td>
                            <td>
                                <a href="hapus.php?id=<?php echo $row['id_media']; ?>&sumber=<?php echo $row['sumber_video']; ?>&file=<?php echo $row['path_file']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus video ini?');">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require '../templates/footer.php'; ?>
