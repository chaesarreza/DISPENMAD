<?php 
require '../templates/header.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Cek jika form disubmit untuk proses update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_kelas = $_POST['nama_kelas'];
    $jumlah_lk = $_POST['jumlah_lk'];
    $jumlah_pr = $_POST['jumlah_pr'];
    $wali_kelas = $_POST['wali_kelas'];

    $query = "UPDATE kelas SET nama_kelas=?, jumlah_lk=?, jumlah_pr=?, wali_kelas=? WHERE id_kelas=?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "siisi", $nama_kelas, $jumlah_lk, $jumlah_pr, $wali_kelas, $id);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location.href='index.php';</script>";
        exit();
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

// Ambil data kelas yang akan diedit dari database
$query_select = "SELECT * FROM kelas WHERE id_kelas = ?";
$stmt_select = mysqli_prepare($koneksi, $query_select);
mysqli_stmt_bind_param($stmt_select, "i", $id);
mysqli_stmt_execute($stmt_select);
$result = mysqli_stmt_get_result($stmt_select);
$data = mysqli_fetch_assoc($result);
?>

<h2>Edit Data Kelas</h2>

<form action="edit.php?id=<?php echo $id; ?>" method="POST">
    <p>
        <label>Nama Kelas:</label><br>
        <input type="text" name="nama_kelas" value="<?php echo htmlspecialchars($data['nama_kelas']); ?>" required>
    </p>
    <p>
        <label>Jumlah Laki-laki:</label><br>
        <input type="number" name="jumlah_lk" value="<?php echo $data['jumlah_lk']; ?>" required>
    </p>
    <p>
        <label>Jumlah Perempuan:</label><br>
        <input type="number" name="jumlah_pr" value="<?php echo $data['jumlah_pr']; ?>" required>
    </p>
    <p>
        <label>Nama Wali Kelas:</label><br>
        <input type="text" name="wali_kelas" value="<?php echo htmlspecialchars($data['wali_kelas']); ?>" required>
    </p>
    <button type="submit">Update</button>
    <a href="index.php">Batal</a>
</form>

<?php require '../templates/footer.php'; ?>