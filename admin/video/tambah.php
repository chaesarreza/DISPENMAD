<?php 
require '../templates/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul_media = $_POST['judul_media'];
    $sumber_video = $_POST['sumber_video'];
    $path_file = '';

    if ($sumber_video == 'youtube') {
        $link = $_POST['youtube_link'];
        preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $link, $match);
        $path_file = $match[1] ?? ''; // Ambil hanya ID video
    } elseif ($sumber_video == 'upload') {
        if (isset($_FILES['video_file']) && $_FILES['video_file']['error'] == 0) {
            $target_dir = "../../uploads/galeri/";
            $nama_file_unik = uniqid('video-') . '-' . basename($_FILES["video_file"]["name"]);
            $target_file = $target_dir . $nama_file_unik;
            if (move_uploaded_file($_FILES["video_file"]["tmp_name"], $target_file)) {
                $path_file = $nama_file_unik;
            }
        }
    }

    if (!empty($path_file)) {
        $query = "INSERT INTO galeri (judul_media, tipe_media, sumber_video, path_file) VALUES (?, 'video', ?, ?)";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "sss", $judul_media, $sumber_video, $path_file);
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Video berhasil ditambahkan!'); window.location.href='index.php';</script>";
            exit();
        }
    }
}
?>

<div class="container-fluid px-0">
    <div class="row mb-4"><div class="col"><h1 class="h2">Tambah Video Baru</h1></div></div>
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="judul_media" class="form-label fw-bold">Judul Video</label>
                    <input type="text" name="judul_media" id="judul_media" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Sumber Video</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="sumber_video" id="sumber_youtube" value="youtube" checked>
                            <label class="form-check-label" for="sumber_youtube">Link YouTube</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="sumber_video" id="sumber_upload" value="upload">
                            <label class="form-check-label" for="sumber_upload">Upload File MP4</label>
                        </div>
                    </div>
                </div>
                
                <div id="input_youtube" class="mb-3">
                    <label for="youtube_link" class="form-label">Link YouTube</label>
                    <input type="text" name="youtube_link" id="youtube_link" class="form-control" placeholder="https://www.youtube.com/watch?v=xxxxxx">
                </div>

                <div id="input_upload" class="mb-3" style="display: none;">
                    <label for="video_file" class="form-label">Pilih File Video (MP4)</label>
                    <input type="file" name="video_file" id="video_file" class="form-control" accept="video/mp4">
                    <div class="form-text">Pastikan ukuran file tidak terlalu besar (maksimal tergantung pengaturan server).</div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary px-4" style="background-color: var(--kemenag-green); border-color: var(--kemenag-green);">
                        <i class="bi bi-save-fill me-2"></i> Simpan Video
                    </button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('input[name="sumber_video"]').forEach(radio => {
    radio.addEventListener('change', function() {
        if (this.value === 'youtube') {
            document.getElementById('input_youtube').style.display = 'block';
            document.getElementById('input_upload').style.display = 'none';
        } else {
            document.getElementById('input_youtube').style.display = 'none';
            document.getElementById('input_upload').style.display = 'block';
        }
    });
});
</script>

<?php require '../templates/footer.php'; ?>
