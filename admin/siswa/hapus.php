<?php
require '../core/auth_check.php';
require '../core/koneksi.php';

// Ambil ID dari URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query untuk hapus data
    $query = "DELETE FROM kelas WHERE id_kelas = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        // Jika berhasil, kembali ke halaman utama
        echo "<script>alert('Data berhasil dihapus!'); window.location.href='index.php';</script>";
    } else {
        // Jika gagal
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    // Jika tidak ada ID, redirect
    header('Location: index.php');
}
?>