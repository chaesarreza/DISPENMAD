<?php 
require '../templates/header.php';

// Fungsi untuk menghandle upload logo
function handle_logo_upload($file_input_name, $logo_setting_name, $koneksi) {
    if (isset($_FILES[$file_input_name]) && $_FILES[$file_input_name]['error'] == 0) {
        // Hapus logo lama
        $result_old = mysqli_query($koneksi, "SELECT konten FROM pengaturan WHERE nama_pengaturan = '$logo_setting_name'");
        $data_old = mysqli_fetch_assoc($result_old);
        if ($data_old && !empty($data_old['konten'])) {
            $path_file_lama = '../../assets/img/' . $data_old['konten'];
            if (file_exists($path_file_lama)) {
                unlink($path_file_lama);
            }
        }

        // Upload logo baru
        $target_dir = "../../assets/img/";
        $nama_file_unik = uniqid() . '-' . basename($_FILES[$file_input_name]["name"]);
        $target_file = $target_dir . $nama_file_unik;
        
        if (move_uploaded_file($_FILES[$file_input_name]["tmp_name"], $target_file)) {
            // Update database
            $stmt = mysqli_prepare($koneksi, "UPDATE pengaturan SET konten = ? WHERE nama_pengaturan = ?");
            mysqli_stmt_bind_param($stmt, "ss", $nama_file_unik, $logo_setting_name);
            mysqli_stmt_execute($stmt);
        } else {
            return false;
        }
    }
    return true;
}

// Proses form jika disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_sekolah = $_POST['nama_sekolah'];
    $identitas_sekolah = $_POST['identitas_sekolah'];
    
    $stmt_nama = mysqli_prepare($koneksi, "UPDATE pengaturan SET konten = ? WHERE nama_pengaturan = 'nama_sekolah'");
    mysqli_stmt_bind_param($stmt_nama, "s", $nama_sekolah);
    mysqli_stmt_execute($stmt_nama);
    
    $stmt_identitas = mysqli_prepare($koneksi, "UPDATE pengaturan SET konten = ? WHERE nama_pengaturan = 'identitas_sekolah'");
    mysqli_stmt_bind_param($stmt_identitas, "s", $identitas_sekolah);
    mysqli_stmt_execute($stmt_identitas);

    handle_logo_upload('logo_kiri', 'logo_kiri', $koneksi);
    handle_logo_upload('logo_kanan', 'logo_kanan', $koneksi);

    $pesan_sukses = "Pengaturan header berhasil diperbarui!";
}

// Ambil data header saat ini
$query = mysqli_query($koneksi, "SELECT * FROM pengaturan WHERE nama_pengaturan IN ('logo_kiri', 'logo_kanan', 'nama_sekolah', 'identitas_sekolah')");
$pengaturan_header = [];
while ($row = mysqli_fetch_assoc($query)) {
    $pengaturan_header[$row['nama_pengaturan']] = $row['konten'];
}
?>

<div class="container-fluid px-0">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h2">Pengaturan Header</h1>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <?php if(isset($pesan_sukses)): ?>
                <div class="alert alert-success"><?php echo $pesan_sukses; ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="nama_sekolah" class="form-label fw-bold">Nama Sekolah</label>
                    <input type="text" id="nama_sekolah" name="nama_sekolah" class="form-control" value="<?php echo htmlspecialchars($pengaturan_header['nama_sekolah']); ?>">
                </div>
                <div class="mb-4">
                    <label for="identitas_sekolah" class="form-label fw-bold">Identitas Sekolah (Alamat, NSM, NPSN)</label>
                    <textarea id="identitas_sekolah" name="identitas_sekolah" class="form-control" rows="3"><?php echo htmlspecialchars($pengaturan_header['identitas_sekolah']); ?></textarea>
                </div>

                <hr class="my-4">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="logo_kiri" class="form-label fw-bold">Logo Kiri (misal: Logo Kemenag)</label>
                        <div class="mb-2">
                            <img src="/dispenmad/assets/img/<?php echo htmlspecialchars($pengaturan_header['logo_kiri']); ?>" alt="Logo Kiri" style="max-height: 80px; display: block; border: 1px solid #ddd; padding: 5px; border-radius: 5px;">
                        </div>
                        <input type="file" id="logo_kiri" name="logo_kiri" class="form-control" accept="image/png, image/jpeg, image/gif">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="logo_kanan" class="form-label fw-bold">Logo Kanan (misal: Logo Sekolah)</label>
                        <div class="mb-2">
                            <img src="/dispenmad/assets/img/<?php echo htmlspecialchars($pengaturan_header['logo_kanan']); ?>" alt="Logo Kanan" style="max-height: 80px; display: block; border: 1px solid #ddd; padding: 5px; border-radius: 5px;">
                        </div>
                        <input type="file" id="logo_kanan" name="logo_kanan" class="form-control" accept="image/png, image/jpeg, image/gif">
                    </div>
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
