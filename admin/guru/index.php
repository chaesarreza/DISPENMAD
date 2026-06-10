<?php 
require '../templates/header.php';

// Ambil semua data guru dari database
$result = mysqli_query($koneksi, "SELECT * FROM guru ORDER BY nama_guru ASC");
?>

<div class="container-fluid px-0">
    <div class="row mb-4">
        <div class="col d-flex justify-content-between align-items-center">
            <h1 class="h2">Kelola Profil Guru</h1>
            <a href="tambah.php" class="btn btn-primary" style="background-color: var(--kemenag-green); border-color: var(--kemenag-green);">
                <i class="bi bi-plus-circle-fill me-2"></i> Tambah Profil Guru
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th>NIP</th>
                            <th>Mapel</th>
                            <th>Kepegawaian</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <?php if(!empty($row['foto_guru'])): ?>
                                    <img src="/dispenmad/uploads/guru/<?php echo htmlspecialchars($row['foto_guru']); ?>" width="50" alt="Foto" class="rounded">
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['nama_guru']); ?></td>
                            <td><?php echo htmlspecialchars($row['nip']); ?></td>
                            <td><?php echo htmlspecialchars($row['mapel']); ?></td>
                            <td><?php echo htmlspecialchars($row['kepegawaian']); ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $row['id_guru']; ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <a href="hapus.php?id=<?php echo $row['id_guru']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?');">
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
