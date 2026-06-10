// File: /assets/js/script.js (Versi Final Gabungan)

document.addEventListener("DOMContentLoaded", function() {

    // --- FUNGSI UNTUK JAM DIGITAL ---
    function updateWaktu() {
        const sekarang = new Date();
        const elemenJam = document.getElementById('jam');
        if (elemenJam) {
            elemenJam.textContent = `${String(sekarang.getHours()).padStart(2, '0')}:${String(sekarang.getMinutes()).padStart(2, '0')}:${String(sekarang.getSeconds()).padStart(2, '0')}`;
        }
        const elemenTanggal = document.getElementById('tanggal');
        if (elemenTanggal) {
            elemenTanggal.textContent = sekarang.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
        }
    }

// --- VARIABEL GLOBAL UNTUK JADWAL SHOLAT ---
let jadwalSholatHariIni = null;

// --- FUNGSI BARU UNTUK MENGAMBIL JADWAL SHOLAT DARI API ---
async function ambilJadwalSholat() {
    const elemenSholat = document.querySelector('.sholat');
    const lokasi = elemenSholat.dataset.lokasi || 'Banda Aceh'; // Ambil lokasi dari HTML

    try {
        const response = await fetch(`http://api.aladhan.com/v1/timingsByCity?city=${lokasi}&country=Indonesia&method=3`);
        if (!response.ok) throw new Error('Gagal mengambil data jadwal sholat');

        const data = await response.json();
        if (data.code === 200) {
            jadwalSholatHariIni = data.data.timings;
            console.log(`Jadwal sholat untuk ${lokasi} berhasil dimuat:`, jadwalSholatHariIni);
            countdownSholat(); // Panggil countdown pertama kali
        }
    } catch (error) {
        console.error(error);
        const elemenCountdown = document.getElementById('countdown-sholat');
        if(elemenCountdown) elemenCountdown.textContent = "Error...";
    }
}

// --- FUNGSI COUNTDOWN SHOLAT YANG DISEMPURNAKAN ---
function countdownSholat() {
    if (!jadwalSholatHariIni) {
        const elemenCountdown = document.getElementById('countdown-sholat');
        if(elemenCountdown) elemenCountdown.textContent = "Memuat...";
        return;
    }

    const sekarang = new Date();
    const daftarSholat = {
        'SUBUH': jadwalSholatHariIni.Fajr, 'DZUHUR': jadwalSholatHariIni.Dhuhr,
        'ASHAR': jadwalSholatHariIni.Asr, 'MAGHRIB': jadwalSholatHariIni.Maghrib,
        'ISYA': jadwalSholatHariIni.Isha
    };

    let waktuSholatBerikutnya = null;
    let namaSholatBerikutnya = '';

    for (const nama in daftarSholat) {
        const [jam, menit] = daftarSholat[nama].split(':');
        const waktuSholat = new Date();
        waktuSholat.setHours(parseInt(jam), parseInt(menit), 0);
        if (waktuSholat > sekarang) {
            waktuSholatBerikutnya = waktuSholat;
            namaSholatBerikutnya = nama;
            break;
        }
    }

    if (!waktuSholatBerikutnya) {
        const [jam, menit] = daftarSholat['SUBUH'].split(':');
        waktuSholatBerikutnya = new Date();
        waktuSholatBerikutnya.setDate(waktuSholatBerikutnya.getDate() + 1);
        waktuSholatBerikutnya.setHours(parseInt(jam), parseInt(menit), 0);
        namaSholatBerikutnya = 'SUBUH';
    }

    const selisih = waktuSholatBerikutnya - sekarang;
    const elemenCountdown = document.getElementById('countdown-sholat');
    const judulSholat = document.querySelector('.sholat h4');

    if (judulSholat) judulSholat.textContent = `MENUJU SHOLAT ${namaSholatBerikutnya}`;

    const jam = Math.floor(selisih / 1000 / 60 / 60);
    const menit = Math.floor((selisih / 1000 / 60) % 60);
    const detik = Math.floor((selisih / 1000) % 60);

    if(elemenCountdown) elemenCountdown.textContent = `-${String(jam).padStart(2, '0')}:${String(menit).padStart(2, '0')}:${String(detik).padStart(2, '0')}`;
}

    // --- FUNGSI UNTUK SLIDESHOW PROFIL PEGAWAI ---
    const slides = document.querySelectorAll('.profil-slide');
    if (slides.length > 1) {
        let currentSlide = 0;
        const nextSlide = () => {
            currentSlide = (currentSlide + 1) % slides.length;
            slides.forEach((slide, i) => slide.classList.toggle('active', i === currentSlide));
        };
        slides[0].classList.add('active');
        setInterval(nextSlide, 8000);
    } else if (slides.length === 1) {
        slides[0].classList.add('active');
    }

/// --- Logika Final untuk Tabel Siswa (Dengan Jeda Berulang) ---
    const siswaScrollWrapper = document.querySelector('.tabel-scroll-wrapper');
    if (siswaScrollWrapper && siswaScrollWrapper.scrollHeight > siswaScrollWrapper.clientHeight) {
        
        let scrollPosition = 0;
        let isPaused = true; // Mulai dalam keadaan jeda

        // Fungsi untuk memulai scroll
        const startScroll = () => {
            isPaused = false;
        };

        // Fungsi untuk menghentikan dan mereset scroll
        const resetAndPauseScroll = () => {
            isPaused = true;
            scrollPosition = 0;
            siswaScrollWrapper.scrollTop = 0; // Langsung kembali ke atas
            
            // Atur jeda sebelum memulai lagi
            setTimeout(startScroll, 2000); // Jeda 2 detik di atas
        };

        // Jeda awal saat halaman pertama kali dimuat
        setTimeout(startScroll, 2000);

        // Mesin penggerak utama
        setInterval(() => {
            if (isPaused) return; // Jika sedang jeda, jangan lakukan apa-apa

            siswaScrollWrapper.scrollTop = scrollPosition;
            scrollPosition += 1; // Kecepatan scroll

            // Jika sudah mencapai akhir scroll
            if (scrollPosition >= (siswaScrollWrapper.scrollHeight - siswaScrollWrapper.clientHeight)) {
                isPaused = true; // Jeda di akhir
                setTimeout(resetAndPauseScroll, 2500); // Jeda 2.5 detik di bawah
            }
        }, 50); // Interval pergerakan
    }
    
    // --- Logika untuk Agenda Sekolah (Looping Mulus) ---
    const agendaContainer = document.querySelector('.jadwal .agenda-list');
    if (agendaContainer) {
        const agendaUl = agendaContainer.querySelector('ul');
        if (agendaUl && agendaUl.offsetHeight > agendaContainer.offsetHeight) {
            const originalHtml = agendaUl.innerHTML;
            agendaUl.innerHTML = originalHtml + originalHtml;
            const itemCount = agendaUl.children.length / 2;
            const duration = itemCount * 4;
            agendaUl.classList.add('is-scrolling-agenda');
            agendaUl.style.animationDuration = `${duration}s`;
        }
    }

   
// --- FUNGSI UNTUK SLIDESHOW GALERI FOTO ---
    const galeriSlides = document.querySelectorAll('.galeri-slider-container img');
    if (galeriSlides.length > 1) {
        let currentGaleriSlide = 0;
        const nextGaleriSlide = () => {
            currentGaleriSlide = (currentGaleriSlide + 1) % galeriSlides.length;
            galeriSlides.forEach((slide, i) => slide.classList.toggle('active', i === currentGaleriSlide));
        };
        galeriSlides[0].classList.add('active');
        setInterval(nextGaleriSlide, 6000); // Ganti gambar setiap 6 detik
    } else if (galeriSlides.length === 1) {
        // Jika hanya ada satu gambar, langsung tampilkan
        galeriSlides[0].classList.add('active');
    }

    // ... di dalam DOMContentLoaded, bagian paling bawah ...

// Panggil fungsi-fungsi update setiap detik
setInterval(updateWaktu, 1000);
setInterval(countdownSholat, 1000);

// Panggil juga saat pertama kali halaman dimuat
updateWaktu();
ambilJadwalSholat(); // PASTIKAN BARIS INI ADA

});