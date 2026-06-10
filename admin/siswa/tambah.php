<?php 
require '../templates/header.php';

// Cek jika form telah disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nama_kelas = $_POST['nama_kelas'];
    $jumlah_lk = $_POST['jumlah_lk'];
    $jumlah_pr = $_POST['jumlah_pr'];
    $wali_kelas = $_POST['wali_kelas'];

    // Query untuk insert data menggunakan prepared statements (lebih aman)
    $query = "INSERT INTO kelas (nama_kelas, jumlah_lk, jumlah_pr, wali_kelas) VALUES (?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "siis", $nama_kelas, $jumlah_lk, $jumlah_pr, $wali_kelas);
    
    if (mysqli_stmt_execute($stmt)) {
        // Jika berhasil, redirect ke halaman index
        echo "<script>alert('Data berhasil ditambahkan!'); window.location.href='index.php';</script>";
        exit();
    } else {
        // Jika gagal
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<h2>Tambah Data Kelas Baru</h2>

<form action="tambah.php" method="POST">
    <p>
        <label>Nama Kelas:</label><br>
        <input type="text" name="nama_kelas" required>
    </p>
    <p>
        <label>Jumlah Laki-laki:</label><br>
        <input type="number" name="jumlah_lk" required>
    </p>
    <p>
        <label>Jumlah Perempuan:</label><br>
        <input type="number" name="jumlah_pr" required>
    </p>
    <p>
        <label>Nama Wali Kelas:</label><br>
        <input type="text" name="wali_kelas" required>
    </p>
    <button type="submit">Simpan</button>
    <a href="index.php">Batal</a>
</form>

<?php require '../templates/footer.php'; ?>