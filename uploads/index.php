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
        $nama_file = basename($_FILES["gambar_jadwal"]["name"]);
        $target_file = $target_dir . $nama_file;
        
        if (move_uploaded_file($_FILES["gambar_jadwal"]["tmp_name"], $target_file)) {
            // 3. Update nama file baru di database
            $query_update = "UPDATE pengaturan SET konten = ? WHERE nama_pengaturan = 'jadwal_gambar'";
            $stmt = mysqli_prepare($koneksi, $query_update);
            mysqli_stmt_bind_param($stmt, "s", $nama_file);
            
            if (mysqli_stmt_execute($stmt)) {
                echo "<script>alert('Gambar jadwal berhasil diperbarui!'); window.location.href='index.php';</script>";
                exit();
            } else {
                echo "<p style='color:red;'>Gagal memperbarui database.</p>";
            }
        } else {
            echo "<p style='color:red;'>Gagal mengupload gambar.</p>";
        }
    } else {
        echo "<p style='color:red;'>Tidak ada file yang dipilih atau terjadi error.</p>";
    }
}

// Ambil gambar jadwal saat ini untuk ditampilkan
$query_get_current = "SELECT konten FROM pengaturan WHERE nama_pengaturan = 'jadwal_gambar'";
$result_current = mysqli_query($koneksi, $query_get_current);
$gambar_sekarang = mysqli_fetch_assoc($result_current)['konten'];
?>

<h2>Kelola Gambar Jadwal Pelajaran</h2>
<p>Upload gambar baru (JPG, PNG) untuk menggantikan jadwal yang sekarang.</p>

<hr>

<h3>Jadwal Aktif Saat Ini:</h3>
<?php if (!empty($gambar_sekarang)): ?>
    <img src="../../uploads/jadwal/<?php echo htmlspecialchars($gambar_sekarang); ?>" alt="Jadwal Pelajaran" style="max-width: 800px; border: 1px solid #ddd; padding: 5px;">
<?php else: ?>
    <p>Belum ada gambar jadwal yang diupload.</p>
<?php endif; ?>

<hr>

<h3>Upload Jadwal Baru:</h3>
<form action="index.php" method="POST" enctype="multipart/form-data">
    <p>
        <label>Pilih file gambar:</label><br>
        <input type="file" name="gambar_jadwal" accept="image/jpeg, image/png" required>
    </p>
    <button type="submit">Upload dan Ganti Jadwal</button>
</form>

<?php require '../templates/footer.php'; // Panggil footer ?>