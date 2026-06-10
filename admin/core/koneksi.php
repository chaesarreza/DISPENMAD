<?php
// admin/core/koneksi.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_dispenmad";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>