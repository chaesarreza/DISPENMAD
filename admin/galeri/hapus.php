<?php
require '../core/auth_check.php';
require '../core/koneksi.php';

// Pastikan semua parameter ada
if (isset($_GET['id']) && isset($_GET['tipe'])) {
    $id = $_GET['id'];
    $tipe = $_GET['tipe'];

    // Jika tipenya foto, hapus juga file fisiknya
    if ($tipe == 'foto') {
        $nama_file = $_GET['file'];
        $file_path = '../../uploads/galeri/' . $nama_file;
        
        // Cek apakah file ada, lalu hapus
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }

    // Hapus data dari database
    $query = "DELETE FROM galeri WHERE id_media = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Media berhasil dihapus!'); window.location.href='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    header('Location: index.php');
}
?>