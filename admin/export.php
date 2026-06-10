<?php
// File: /admin/export.php (Versi Final dengan Dukungan Video)

// Fungsi untuk mengubah path media menjadi data Base64
function media_to_base64($path, $mime_type_prefix) {
    // Tentukan path absolut dari root folder proyek
    $full_path = dirname(__DIR__) . '/' . $path;

    if (!file_exists($full_path)) {
        return ''; // Kembalikan string kosong jika file tidak ada
    }
    $type = pathinfo($full_path, PATHINFO_EXTENSION);
    $data = file_get_contents($full_path);
    if ($data === false) {
        return '';
    }
    // Tentukan MIME type (misal: 'image/png' atau 'video/mp4')
    $mime_type = $mime_type_prefix . '/' . $type;
    $base64 = 'data:' . $mime_type . ';base64,' . base64_encode($data);
    return $base64;
}

// Mulai output buffering untuk menangkap output dari index.php
ob_start();

// Sertakan file index.php utama. Ini akan menjalankan semua query dan membuat HTML.
define('ROOT_PATH', dirname(__DIR__)); 
include ROOT_PATH . '/index.php';

// Ambil konten HTML yang sudah jadi ke dalam sebuah variabel
$html_content = ob_get_clean();

// 1. Ambil konten CSS dan tanam ke dalam HTML
$css_path = ROOT_PATH . '/assets/css/style.css';
if (file_exists($css_path)) {
    $css_content = file_get_contents($css_path);
    $html_content = str_replace(
        '<link rel="stylesheet" href="assets/css/style.css">',
        '<style>' . $css_content . '</style>',
        $html_content
    );
}

// 2. Ambil konten JavaScript dan tanam ke dalam HTML
$js_path = ROOT_PATH . '/assets/js/script.js';
if (file_exists($js_path)) {
    $js_content = file_get_contents($js_path);
    $html_content = str_replace(
        '<script src="assets/js/script.js"></script>',
        '<script>' . $js_content . '</script>',
        $html_content
    );
}

// 3. Cari semua tag <img> dan ubah path 'src' menjadi data Base64
$html_content = preg_replace_callback(
    '/<img src="([^"]+)"/',
    function($matches) {
        $path = $matches[1];
        // Hanya proses gambar lokal, bukan dari internet
        if (strpos($path, 'http') === false) {
            $base64_src = media_to_base64($path, 'image');
            if (!empty($base64_src)) {
                return '<img src="' . $base64_src . '"';
            }
        }
        return $matches[0]; // Kembalikan tag asli jika bukan gambar lokal atau gagal
    },
    $html_content
);

// 4. KUNCI PERBAIKAN: Cari semua tag <video> dan ubah path 'src' menjadi data Base64
$html_content = preg_replace_callback(
    '/<video src="([^"]+)"/',
    function($matches) {
        $path = $matches[1];
        if (strpos($path, 'http') === false) {
            $base64_src = media_to_base64($path, 'video');
            if (!empty($base64_src)) {
                // Ganti tag <video> dengan src base64
                return '<video src="' . $base64_src . '"';
            }
        }
        return $matches[0];
    },
    $html_content
);


// Atur header untuk memaksa browser mengunduh file
header('Content-Description: File Transfer');
header('Content-Type: text/html');
header('Content-Disposition: attachment; filename="display_offline.html"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . strlen($html_content));

// Cetak konten HTML final
echo $html_content;
exit;

?>
