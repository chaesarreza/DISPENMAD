<?php 
require '../templates/header.php'; // Panggil header

// Proses form jika disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Cek apakah file berhasil diupload
    if (isset($_FILES['gambar_jadwal']) && $_FILES['gambar_jadwal']['error'] == 0) {
        
        // 1. Hapus gambar lama (jika ada)
        $query_get_old = "SELECT konten FROM pengaturan WHERE nama_pengaturan = 'jadwal_gambar'";
        $result_old = mysqli_query($koneksi, $query_get_old);
        $data_old = mysqli_fetch_assoc($result_old);
        if ($data_old && !empty($data_old['konten'])) {
            $path_file_lama = '../../uploads/jadwal/' . $data_old['konten'];
            if (file_exists($path_file_lama)) {
                unlink($path_file_lama); // Hapus file dari server
            }
        }

        // 2. Upload gambar baru
        $target_dir = "../../uploads/jadwal/";
        $nama_file_unik = uniqid('jadwal-') . '-' . basename($_FILES["gambar_jadwal"]["name"]);
        $target_file = $target_dir . $nama_file_unik;
        
        if (move_uploaded_file($_FILES["gambar_jadwal"]["tmp_name"], $target_file)) {
            // 3. Update nama file baru di database
            $query_update = "UPDATE pengaturan SET konten = ? WHERE nama_pengaturan = 'jadwal_gambar'";
            $stmt = mysqli_prepare($koneksi, $query_update);
            mysqli_stmt_bind_param($stmt, "s", $nama_file_unik);
            
            if (mysqli_stmt_execute($stmt)) {
                $pesan_sukses = "Gambar jadwal berhasil diperbarui!";
            } else {
                $pesan_error = "Gagal memperbarui database.";
            }
        } else {
            $pesan_error = "Gagal mengupload gambar.";
        }
    } else {
        $pesan_error = "Tidak ada file yang dipilih atau terjadi error saat upload.";
    }
}

// Ambil gambar jadwal saat ini untuk ditampilkan
$query_get_current = "SELECT konten FROM pengaturan WHERE nama_pengaturan = 'jadwal_gambar'";
$result_current = mysqli_query($koneksi, $query_get_current);
$gambar_sekarang = mysqli_fetch_assoc($result_current)['konten'];
?>

<div class="card">
    <div class="card-header">
        <h2>Kelola Gambar Jadwal Pelajaran</h2>
    </div>

    <?php if(isset($pesan_sukses)): ?>
        <p style='color:green; font-weight: bold;'><?php echo $pesan_sukses; ?></p>
    <?php endif; ?>
    <?php if(isset($pesan_error)): ?>
        <p style='color:red; font-weight: bold;'><?php echo $pesan_error; ?></p>
    <?php endif; ?>

    <div class="form-group">
        <label>Jadwal Aktif Saat Ini:</label>
        <?php if (!empty($gambar_sekarang)): ?>
            <img src="../../uploads/jadwal/<?php echo htmlspecialchars($gambar_sekarang); ?>" alt="Jadwal Pelajaran" style="max-width: 100%; border: 1px solid #ddd; padding: 5px; border-radius: 5px;">
        <?php else: ?>
            <p>Belum ada gambar jadwal yang diupload.</p>
        <?php endif; ?>
    </div>
    
    <hr style="margin: 30px 0;">

    <form action="index.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="gambar_jadwal"><h3>Upload Jadwal Baru</h3></label>
            <p>Pilih file gambar (JPG, PNG) untuk menggantikan jadwal yang sekarang.</p>
            <input type="file" id="gambar_jadwal" name="gambar_jadwal" class="form-control" accept="image/jpeg, image/png" required>
        </div>
        <button type="submit" class="btn btn-primary">Upload dan Ganti Jadwal</button>
    </form>
</div>

<?php require '../templates/footer.php'; // Panggil footer ?>