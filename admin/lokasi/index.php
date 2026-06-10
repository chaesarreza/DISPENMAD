<?php 
require '../templates/header.php';

// Daftar Kabupaten/Kota di Aceh
$daftar_lokasi = [
    "Aceh Barat", "Aceh Barat Daya", "Aceh Besar", "Aceh Jaya", "Aceh Selatan", "Aceh Singkil", 
    "Aceh Tamiang", "Aceh Tengah", "Aceh Tenggara", "Aceh Timur", "Aceh Utara", "Banda Aceh", 
    "Bener Meriah", "Bireuen", "Gayo Lues", "Langsa", "Lhokseumawe", "Nagan Raya", 
    "Pidie", "Pidie Jaya", "Sabang", "Simeulue", "Subulussalam"
];
sort($daftar_lokasi);

// Proses update jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lokasi_terpilih = $_POST['lokasi_sholat'];
    $stmt = mysqli_prepare($koneksi, "UPDATE pengaturan SET konten = ? WHERE nama_pengaturan = 'lokasi_sholat'");
    mysqli_stmt_bind_param($stmt, "s", $lokasi_terpilih);
    mysqli_stmt_execute($stmt);
    $pesan_sukses = "Lokasi jadwal sholat berhasil diperbarui!";
}

// Ambil lokasi saat ini dari DB
$query = mysqli_query($koneksi, "SELECT konten FROM pengaturan WHERE nama_pengaturan = 'lokasi_sholat'");
$lokasi_sekarang = mysqli_fetch_assoc($query)['konten'];
?>

<div class="container-fluid px-0">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h2">Pengaturan Lokasi Jadwal Sholat</h1>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <?php if(isset($pesan_sukses)): ?>
                <div class="alert alert-success"><?php echo $pesan_sukses; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label for="lokasi_sholat" class="form-label fw-bold">Pilih Kabupaten/Kota di Aceh</label>
                    <select name="lokasi_sholat" id="lokasi_sholat" class="form-select">
                        <?php foreach($daftar_lokasi as $lokasi): ?>
                            <option value="<?php echo $lokasi; ?>" <?php if($lokasi == $lokasi_sekarang) echo 'selected'; ?>>
                                <?php echo $lokasi; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary px-4" style="background-color: var(--kemenag-green); border-color: var(--kemenag-green);">
                        <i class="bi bi-save-fill me-2"></i> Simpan Lokasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require '../templates/footer.php'; ?>
