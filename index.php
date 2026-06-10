<?php
// File: /dispenmad/index.php (Versi Final yang Dirapikan)
require 'admin/core/koneksi.php';

// --- PENGAMBILAN DATA ---
$pengaturan = [];
$pengaturan_query = mysqli_query($koneksi, "SELECT * FROM pengaturan");
if ($pengaturan_query) {
    while ($row = mysqli_fetch_assoc($pengaturan_query)) {
        $pengaturan[$row['nama_pengaturan']] = $row['konten'];
    }
}

// Proses data Visi & Misi
$visi = $pengaturan['visi'] ?? 'Visi belum diatur.';
$misi_raw = $pengaturan['misi'] ?? 'Misi belum diatur.';
$misi = '<ol><li>' . str_replace("\n", '</li><li>', trim($misi_raw)) . '</li></ol>';

// Proses data Header
$pengaturan_header['logo_kiri'] = $pengaturan['logo_kiri'] ?? null;
$pengaturan_header['logo_kanan'] = $pengaturan['logo_kanan'] ?? null;
$pengaturan_header['nama_sekolah'] = $pengaturan['nama_sekolah'] ?? 'NAMA SEKOLAH';
$pengaturan_header['identitas_sekolah'] = $pengaturan['identitas_sekolah'] ?? 'Identitas Sekolah';

// Ambil data agenda dari pengaturan
$agenda_sekolah_raw = $pengaturan['agenda_sekolah'] ?? "Belum ada agenda.";
$agenda_sekolah = '<ul><li>' . str_replace("\n", '</li><li>', trim($agenda_sekolah_raw)) . '</li></ul>';

// Terjemahan Bulan
$bulan_indonesia = array('January' => 'JANUARI', 'February' => 'FEBRUARI', 'March' => 'MARET', 'April' => 'APRIL', 'May' => 'MEI', 'June' => 'JUNI', 'July' => 'JULI', 'August' => 'AGUSTUS', 'September' => 'SEPTEMBER', 'October' => 'OKTOBER', 'November' => 'NOVEMBER', 'December' => 'DESEMBER');
$nama_bulan_id = $bulan_indonesia[date('F')];

// Ambil data dari tabel lain
$kelas_query = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY nama_kelas ASC");
$semua_guru_query = mysqli_query($koneksi, "SELECT * FROM guru ORDER BY nama_guru ASC");
$video_terbaru_query = mysqli_query($koneksi, "SELECT path_file FROM galeri WHERE tipe_media = 'video' ORDER BY tgl_upload DESC LIMIT 1");
$video_terbaru_query = mysqli_query($koneksi, "SELECT path_file, sumber_video FROM galeri WHERE tipe_media = 'video' ORDER BY tgl_upload DESC LIMIT 1");
$video_terbaru = mysqli_fetch_assoc($video_terbaru_query);
$foto_terbaru_query = mysqli_query($koneksi, "SELECT path_file FROM galeri WHERE tipe_media = 'foto' ORDER BY tgl_upload DESC LIMIT 4");
$pegawai_query = mysqli_query($koneksi, "SELECT * FROM pegawai ORDER BY urutan ASC");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="300">
    <title>Display Informasi - <?php echo htmlspecialchars($pengaturan_header['nama_sekolah']); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        
        <header class="header">
            <div class="header-kiri">
                <div class="logo">
                    <?php if(!empty($pengaturan_header['logo_kiri'])): ?><img src="assets/img/<?php echo htmlspecialchars($pengaturan_header['logo_kiri']); ?>" alt="Logo Kiri"><?php endif; ?>
                    <?php if(!empty($pengaturan_header['logo_kanan'])): ?><img src="assets/img/<?php echo htmlspecialchars($pengaturan_header['logo_kanan']); ?>" alt="Logo Kanan"><?php endif; ?>
                </div>
                <div class="identitas-sekolah">
                    <h1><?php echo htmlspecialchars($pengaturan_header['nama_sekolah']); ?></h1>
                    <p><?php echo htmlspecialchars($pengaturan_header['identitas_sekolah']); ?></p>
                </div>
            </div>
            <div class="waktu">
                <div id="jam" class="jam-digital"></div>
                <div id="tanggal" class="tanggal-digital"></div>
            </div>
        </header>

        <div class="welcome-bar">
            <marquee>Selamat Datang di Display Informasi Sekolah Digital <?php echo htmlspecialchars($pengaturan_header['nama_sekolah']); ?></marquee>
        </div>

        <main class="content-container">

            <div class="content-column">
                <div class="grid-item visi-misi">
                    <h4>VISI</h4>
                    <div class="box-content">
                        <p><?php echo htmlspecialchars($visi); ?></p>
                    </div>
                    <h4>MISI</h4>
                    <div class="box-content">
                        <?php echo $misi; ?>
                    </div>
                </div>
                <div class="grid-item jumlah-siswa">
                    <h3>JUMLAH SISWA - BULAN <?php echo $nama_bulan_id; ?></h3>
                    <div class="tabel-scroll-wrapper">
                        <table width="100%" class="tabel-siswa">
                            <thead>
                                <tr>
                                    <th class="col-no">NO</th>
                                    <th class="col-kelas">KELAS</th>
                                    <th class="col-lk">LK</th>
                                    <th class="col-pr">PR</th>
                                    <th class="col-wali">NAMA WALI KELAS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no_siswa = 1; $total_lk = 0; $total_pr = 0;
                                if($kelas_query && mysqli_num_rows($kelas_query) > 0):
                                    mysqli_data_seek($kelas_query, 0);
                                    while ($kelas = mysqli_fetch_assoc($kelas_query)):
                                        $total_lk += $kelas['jumlah_lk']; $total_pr += $kelas['jumlah_pr'];
                                ?>
                                <tr>
                                    <td><?php echo $no_siswa++; ?></td>
                                    <td><?php echo htmlspecialchars($kelas['nama_kelas']); ?></td>
                                    <td><?php echo $kelas['jumlah_lk']; ?></td>
                                    <td><?php echo $kelas['jumlah_pr']; ?></td>
                                    <td><?php echo htmlspecialchars($kelas['wali_kelas']); ?></td>
                                </tr>
                                <?php endwhile; endif; ?>
                            </tbody>
                            <tfoot>
                                <tr><th colspan="2">TOTAL KESELURUHAN</th><th><?php echo $total_lk; ?></th><th><?php echo $total_pr; ?></th><th><?php echo $total_lk + $total_pr; ?> Siswa</th></tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="content-column">
                <div class="grid-item profil-pegawai">
                    <h3>PROFIL PEGAWAI</h3>
                    <div class="profil-slider-container">
                        <?php
                        if($semua_guru_query && mysqli_num_rows($semua_guru_query) > 0):
                            mysqli_data_seek($semua_guru_query, 0);
                            while($guru = mysqli_fetch_assoc($semua_guru_query)):
                        ?>
                        <div class="profil-slide">
                            <div class="profil-foto"><img src="uploads/guru/<?php echo htmlspecialchars($guru['foto_guru']); ?>" alt="Foto"></div>
                            <div class="profil-data">
                                <table>
                                    <tr><td>Nama</td><td>: <?php echo htmlspecialchars($guru['nama_guru']); ?></td></tr>
                                    <tr><td>NIP</td><td>: <?php echo htmlspecialchars($guru['nip']); ?></td></tr>
                                    <tr><td>TTL</td><td>: <?php echo htmlspecialchars($guru['ttl']); ?></td></tr>
                                    <tr><td>Mapel</td><td>: <?php echo htmlspecialchars($guru['mapel']); ?></td></tr>
                                    <tr><td>Kepegawaian</td><td>: <?php echo htmlspecialchars($guru['kepegawaian']); ?></td></tr>
                                </table>
                            </div>
                        </div>
                        <?php endwhile; else: echo "<p>Data pegawai belum ada.</p>"; endif; ?>
                    </div>
                </div>
<div class="grid-item main-video">
                <?php if ($video_terbaru): ?>
                    <div class="video-container">
                        <?php if($video_terbaru['sumber_video'] == 'youtube'): ?>
                            <iframe src="https://www.youtube.com/embed/<?php echo htmlspecialchars($video_terbaru['path_file']); ?>?autoplay=1&mute=1&loop=1&playlist=<?php echo htmlspecialchars($video_terbaru['path_file']); ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        <?php elseif($video_terbaru['sumber_video'] == 'upload'): ?>
                            <video src="uploads/galeri/<?php echo htmlspecialchars($video_terbaru['path_file']); ?>" autoplay muted loop controls style="width:100%; height:100%;"></video>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <p>Belum ada video.</p>
                <?php endif; ?>
                </div>
                <div class="grid-item jadwal">
                    <h3>AGENDA <?php echo htmlspecialchars($pengaturan_header['nama_sekolah']); ?></h3>
                    <div class="agenda-list">
                        <?php echo $agenda_sekolah; ?>
                    </div>
                </div>
            </div>

            <div class="content-column">
                <div class="grid-item jumlah-pegawai">
                    <h3>JUMLAH PEGAWAI</h3>
                    <table class="tabel-pegawai" width="100%">
                        <thead>
                            <tr><th rowspan="2">Jabatan</th><th colspan="2">PNS</th><th colspan="2">PPPK</th><th rowspan="2">Jml</th></tr>
                            <tr><th>L</th><th>P</th><th>L</th><th>P</th></tr>
                        </thead>
                        <tbody>
                            <?php
                            $total_pns_l=0;$total_pns_p=0;$total_pppk_l=0;$total_pppk_p=0;
                            if($pegawai_query && mysqli_num_rows($pegawai_query) > 0):
                                mysqli_data_seek($pegawai_query, 0);
                                while($row = mysqli_fetch_assoc($pegawai_query)):
                                    $total_pns_l += $row['pns_l']; $total_pns_p += $row['pns_p'];
                                    $total_pppk_l += $row['pppk_l']; $total_pppk_p += $row['pppk_p'];
                                    $sub_total = $row['pns_l'] + $row['pns_p'] + $row['pppk_l'] + $row['pppk_p'];
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['jabatan']); ?></td>
                                <td><?php echo $row['pns_l']; ?></td><td><?php echo $row['pns_p']; ?></td>
                                <td><?php echo $row['pppk_l']; ?></td><td><?php echo $row['pppk_p']; ?></td>
                                <td><?php echo $sub_total; ?></td>
                            </tr>
                            <?php endwhile; endif; ?>
                        </tbody>
                        <tfoot>
                            <tr><th>Total</th><th><?php echo $total_pns_l; ?></th><th><?php echo $total_pns_p; ?></th><th><?php echo $total_pppk_l; ?></th><th><?php echo $total_pppk_p; ?></th><th><?php echo $total_pns_l + $total_pns_p + $total_pppk_l + $total_pppk_p; ?></th></tr>
                        </tfoot>
                    </table>
                    <div class="summary-pegawai">
                        Laki - Laki : <?php echo $total_pns_l + $total_pppk_l; ?> Orang <br>
                        Perempuan : <?php echo $total_pns_p + $total_pppk_p; ?> Orang
                    </div>
                </div>
                <div class="grid-item galeri-sekolah">
    <h3>GALERI FOTO</h3>
    <?php if ($foto_terbaru_query && mysqli_num_rows($foto_terbaru_query) > 0): ?>
        <div class="galeri-slider-container"> <?php mysqli_data_seek($foto_terbaru_query, 0); while($foto = mysqli_fetch_assoc($foto_terbaru_query)): ?>
                <img src="uploads/galeri/<?php echo htmlspecialchars($foto['path_file']); ?>" alt="Foto Sekolah">
            <?php endwhile; ?>
        </div>
    <?php else: echo "<p>Belum ada foto.</p>"; endif; ?>
</div>
                <div class="grid-item sholat" data-lokasi="<?php echo htmlspecialchars($pengaturan['lokasi_sholat'] ?? 'Banda Aceh'); ?>">
                    <h4>MENUJU SHOLAT DZUHUR</h4>
                    <div id="countdown-sholat" class="countdown">-01:51:25</div>
                </div>
            </div>

        </main>
    </div>
    <script src="assets/js/script.js"></script>
</body>
</html>