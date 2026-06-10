<?php 
require '../templates/header.php';

// Ambil semua data pegawai dari database
$query = "SELECT * FROM pegawai ORDER BY urutan ASC";
$result = mysqli_query($koneksi, $query);
?>

<div class="container-fluid px-0">
    <div class="row mb-4">
        <div class="col d-flex justify-content-between align-items-center">
            <h1 class="h2">Kelola Data Kepegawaian</h1>
            <!-- Tombol Tambah bisa diaktifkan jika ada fungsionalitasnya -->
            <!-- <a href="tambah.php" class="btn btn-primary" style="background-color: var(--kemenag-green); border-color: var(--kemenag-green);">
                <i class="bi bi-plus-circle-fill me-2"></i> Tambah Jabatan
            </a> -->
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th rowspan="2" class="align-middle">Jabatan</th>
                            <th colspan="2">PNS</th>
                            <th colspan="2">PPPK</th>
                            <th rowspan="2" class="align-middle">Aksi</th>
                        </tr>
                        <tr>
                            <th>L</th>
                            <th>P</th>
                            <th>L</th>
                            <th>P</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['jabatan']); ?></td>
                            <td><?php echo $row['pns_l']; ?></td>
                            <td><?php echo $row['pns_p']; ?></td>
                            <td><?php echo $row['pppk_l']; ?></td>
                            <td><?php echo $row['pppk_p']; ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $row['id_pegawai']; ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-fill"></i> Edit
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
