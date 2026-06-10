<?php
require '../core/auth_check.php';
require '../core/koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil nama file foto sebelum dihapus dari DB
    $stmt_select = mysqli_prepare($koneksi, "SELECT foto_guru FROM guru WHERE id_guru = ?");
    mysqli_stmt_bind_param($stmt_select, "i", $id);
    mysqli_stmt_execute($stmt_select);
    $data = mysqli_stmt_get_result($stmt_select)->fetch_assoc();
    
    // Hapus file foto dari server
    if ($data && !empty($data['foto_guru'])) {
        $path_file = '../../uploads/guru/' . $data['foto_guru'];
        if (file_exists($path_file)) {
            unlink($path_file);
        }
    }

    // Hapus data dari database
    $stmt_delete = mysqli_prepare($koneksi, "DELETE FROM guru WHERE id_guru = ?");
    mysqli_stmt_bind_param($stmt_delete, "i", $id);

    if (mysqli_stmt_execute($stmt_delete)) {
        echo "<script>alert('Data pegawai berhasil dihapus!'); window.location.href='index.php';</script>";
    }
}
?>