<?php 
require '../templates/header.php';

$id = $_GET['id'];

// Proses update jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pns_l = $_POST['pns_l'];
    $pns_p = $_POST['pns_p'];
    $pppk_l = $_POST['pppk_l'];
    $pppk_p = $_POST['pppk_p'];

    $query = "UPDATE pegawai SET pns_l=?, pns_p=?, pppk_l=?, pppk_p=? WHERE id_pegawai=?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "iiiii", $pns_l, $pns_p, $pppk_l, $pppk_p, $id);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location.href='index.php';</script>";
        exit();
    }
}

// Ambil data yang akan diedit
$stmt_select = mysqli_prepare($koneksi, "SELECT * FROM pegawai WHERE id_pegawai = ?");
mysqli_stmt_bind_param($stmt_select, "i", $id);
mysqli_stmt_execute($stmt_select);
$data = mysqli_stmt_get_result($stmt_select)->fetch_assoc();
?>

<div class="card">
    <div class="card-header">
        <h2>Edit Data Jabatan: <?php echo htmlspecialchars($data['jabatan']); ?></h2>
    </div>
    <form method="POST">
        <div style="display: flex; gap: 20px;">
            <div class="form-group">
                <label>PNS Laki-laki</label>
                <input type="number" name="pns_l" class="form-control" value="<?php echo $data['pns_l']; ?>">
            </div>
            <div class="form-group">
                <label>PNS Perempuan</label>
                <input type="number" name="pns_p" class="form-control" value="<?php echo $data['pns_p']; ?>">
            </div>
            <div class="form-group">
                <label>PPPK Laki-laki</label>
                <input type="number" name="pppk_l" class="form-control" value="<?php echo $data['pppk_l']; ?>">
            </div>
            <div class="form-group">
                <label>PPPK Perempuan</label>
                <input type="number" name="pppk_p" class="form-control" value="<?php echo $data['pppk_p']; ?>">
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php require '../templates/footer.php'; ?>