<?php 
require '../templates/header.php';

// Ambil semua data kelas dari database
$query = "SELECT * FROM kelas ORDER BY nama_kelas ASC";
$result = mysqli_query($koneksi, $query);
?>

<div class="container-fluid px-0">
    <div class="row mb-4">
        <div class="col d-flex justify-content-between align-items-center">
            <h1 class="h2">Kelola Data Siswa</h1>
            <a href="tambah.php" class="btn btn-primary" style="background-color: var(--kemenag-green); border-color: var(--kemenag-green);">
                <i class="bi bi-plus-circle-fill me-2"></i> Tambah Data Kelas
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Kelas</th>
                            <th>Jumlah Laki-laki</th>
                            <th>Jumlah Perempuan</th>
                            <th>Total</th>
                            <th>Wali Kelas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)): 
                            $total_siswa = $row['jumlah_lk'] + $row['jumlah_pr'];
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_kelas']); ?></td>
                            <td><?php echo $row['jumlah_lk']; ?></td>
                            <td><?php echo $row['jumlah_pr']; ?></td>
                            <td><?php echo $total_siswa; ?></td>
                            <td><?php echo htmlspecialchars($row['wali_kelas']); ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $row['id_kelas']; ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <a href="hapus.php?id=<?php echo $row['id_kelas']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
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
