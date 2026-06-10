<?php 
require '../templates/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_guru = $_POST['nama_guru'];
    $nip = $_POST['nip'];
    $ttl = $_POST['ttl'];
    $mapel = $_POST['mapel'];
    $kepegawaian = $_POST['kepegawaian'];
    $nama_file_foto = '';

    // Proses upload foto
    if (isset($_FILES['foto_guru']) && $_FILES['foto_guru']['error'] == 0) {
        $target_dir = "../../uploads/guru/";
        $nama_file_unik = uniqid() . '-' . basename($_FILES["foto_guru"]["name"]);
        $target_file = $target_dir . $nama_file_unik;
        
        if (move_uploaded_file($_FILES["foto_guru"]["tmp_name"], $target_file)) {
            $nama_file_foto = $nama_file_unik;
        }
    }

    // Simpan ke database
    $query = "INSERT INTO guru (nama_guru, nip, ttl, mapel, kepegawaian, foto_guru) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "ssssss", $nama_guru, $nip, $ttl, $mapel, $kepegawaian, $nama_file_foto);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Data pegawai berhasil ditambahkan!'); window.location.href='index.php';</script>";
        exit();
    }
}
?>

<div class="card">
    <div class="card-header">
        <h2>Tambah Pegawai Baru</h2>
    </div>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_guru" class="form-control" required>
        </div>
        <div class="form-group">
            <label>NIP</label>
            <input type="text" name="nip" class="form-control">
        </div>
        <div class="form-group">
            <label>Tempat, Tanggal Lahir</label>
            <input type="text" name="ttl" class="form-control" placeholder="Contoh: Peureulak, 13 November 1992">
        </div>
        <div class="form-group">
            <label>Mapel</label>
            <input type="text" name="mapel" class="form-control">
        </div>
        <div class="form-group">
            <label>Status Kepegawaian</label>
            <input type="text" name="kepegawaian" class="form-control" placeholder="Contoh: ASN PPPK">
        </div>
        <div class="form-group">
            <label>Foto Pegawai</label>
            <input type="file" name="foto_guru" class="form-control" accept="image/*" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php require '../templates/footer.php'; ?>