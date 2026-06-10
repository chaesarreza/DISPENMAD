<?php
require '../core/auth_check.php';
require '../core/koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sumber = $_GET['sumber'];
    $file = $_GET['file'];

    // Jika sumbernya adalah upload, hapus file fisiknya
    if ($sumber == 'upload' && !empty($file)) {
        $file_path = '../../uploads/galeri/' . $file;
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }

    // Hapus data dari database
    $stmt = mysqli_prepare($koneksi, "DELETE FROM galeri WHERE id_media = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Video berhasil dihapus!'); window.location.href='index.php';</script>";
    }
}
?>
