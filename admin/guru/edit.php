<?php 
require '../templates/header.php';
$id = $_GET['id'];

// Ambil data lama untuk ditampilkan di form
$stmt_select = mysqli_prepare($koneksi, "SELECT * FROM guru WHERE id_guru = ?");
mysqli_stmt_bind_param($stmt_select, "i", $id);
mysqli_stmt_execute($stmt_select);
$data = mysqli_stmt_get_result($stmt_select)->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_guru = $_POST['nama_guru'];
    $nip = $_POST['nip'];
    $ttl = $_POST['ttl'];
    $mapel = $_POST['mapel'];
    $kepegawaian = $_POST['kepegawaian'];
    $nama_file_foto = $data['foto_guru']; // Default pakai foto lama

    // Jika ada foto baru diupload
    if (isset($_FILES['foto_guru']) && $_FILES['foto_guru']['error'] == 0 && !empty($_FILES['foto_guru']['name'])) {
        // Hapus foto lama
        $path_file_lama = '../../uploads/guru/' . $data['foto_guru'];
        if (file_exists($path_file_lama)) {
            unlink($path_file_lama);
        }
        // Upload foto baru
        $target_dir = "../../uploads/guru/";
        $nama_file_unik = uniqid() . '-' . basename($_FILES["foto_guru"]["name"]);
        $target_file = $target_dir . $nama_file_unik;
        if (move_uploaded_file($_FILES["foto_guru"]["tmp_name"], $target_file)) {
            $nama_file_foto = $nama_file_unik; // Gunakan nama file foto yang baru
        }
    }

    // Update database
    $query = "UPDATE guru SET nama_guru=?, nip=?, ttl=?, mapel=?, kepegawaian=?, foto_guru=? WHERE id_guru=?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "ssssssi", $nama_guru, $nip, $ttl, $mapel, $kepegawaian, $nama_file_foto, $id);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Data pegawai berhasil diperbarui!'); window.location.href='index.php';</script>";
        exit();
    }
}
?>

<div class="card">
    <div class="card-header">
        <h2>Edit Pegawai: <?php echo htmlspecialchars($data['nama_guru']); ?></h2>
    </div>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_guru" class="form-control" value="<?php echo htmlspecialchars($data['nama_guru']); ?>" required>
        </div>
        <div class="form-group">
            <label>NIP</label>
            <input type="text" name="nip" class="form-control" value="<?php echo htmlspecialchars($data['nip']); ?>">
        </div>
        <div class="form-group">
            <label>Tempat, Tanggal Lahir</label>
            <input type="text" name="ttl" class="form-control" value="<?php echo htmlspecialchars($data['ttl']); ?>">
        </div>
        <div class="form-group">
            <label>Mapel</label>
            <input type="text" name="mapel" class="form-control" value="<?php echo htmlspecialchars($data['mapel']); ?>">
        </div>
        <div class="form-group">
            <label>Status Kepegawaian</label>
            <input type="text" name="kepegawaian" class="form-control" value="<?php echo htmlspecialchars($data['kepegawaian']); ?>">
        </div>
        <div class="form-group">
            <label>Foto Pegawai (kosongkan jika tidak ingin ganti)</label>
            <img src="/dispenmad/uploads/guru/<?php echo htmlspecialchars($data['foto_guru']); ?>" width="100" style="display:block; margin-bottom:10px;">
            <input type="file" name="foto_guru" class="form-control" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php require '../templates/footer.php'; ?>