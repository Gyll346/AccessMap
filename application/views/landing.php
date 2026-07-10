<?php $this->load->view('components/header', ['title' => $title]); ?>
<div class="landing-page">
    <nav class="landing-nav">
        <a href="<?= site_url() ?>" class="logo">
            <i class="fas fa-map-location-dot"></i> AccessMap
        </a>
        <div class="nav-links">
            <a href="#features">Fitur</a>
            <a href="#stats">Statistik</a>
            <a href="<?= site_url('pages/about') ?>">Tentang Kami</a>
            <a href="<?= site_url('pages/contact') ?>">Kontak</a>
            <a href="<?= site_url('login') ?>" class="btn btn-primary btn-sm" style="justify-content:center;text-align:center;">Masuk</a>
            <a href="<?= site_url('register') ?>" class="btn btn-secondary btn-sm" style="justify-content:center;text-align:center;">Daftar</a>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-slideshow">
            <div class="hero-slide active" style="background:linear-gradient(135deg, #1A365D 0%, #2B6CB0 100%);"></div>
            <div class="hero-slide" style="background:linear-gradient(135deg, #2B6CB0 0%, #38A169 100%);"></div>
            <div class="hero-slide" style="background:linear-gradient(135deg, #38A169 0%, #2B6CB0 100%);"></div>
            <div class="hero-slide" style="background:linear-gradient(135deg, #ED8936 0%, #1A365D 100%);"></div>
        </div>
        <div class="hero-content">
            <i class="fas fa-map-location-dot" style="font-size:3rem;margin-bottom:1rem;opacity:0.9;"></i>
            <h1>Peta Menuju Aksesibilitas yang Setara</h1>
            <p>Laporkan hambatan aksesibilitas di ruang publik dan bantu penyandang disabilitas bergerak dengan aman. Bersama-sama kita ciptakan kota yang inklusif.</p>
            <div class="hero-buttons">
                <a href="<?= site_url('peta') ?>" class="btn btn-primary btn-lg">
                    <i class="fas fa-map"></i> Lihat Peta
                </a>
                <a href="<?= site_url('login') ?>" class="btn btn-secondary btn-lg">
                    <i class="fas fa-flag"></i> Laporkan Sekarang
                </a>
            </div>
        </div>
    </section>
</div>

<section id="features" class="features">
    <div class="features-grid">
        <div class="feature-card">
            <div class="icon"><i class="fas fa-map"></i></div>
            <h3>Peta Real-Time</h3>
            <p>Lihat kondisi aksesibilitas terkini di berbagai lokasi secara interaktif dengan marker berkode warna.</p>
        </div>
        <div class="feature-card">
            <div class="icon"><i class="fas fa-pen-to-square"></i></div>
            <h3>Pelaporan Mudah</h3>
            <p>Laporkan hambatan dalam 2 menit. Cukup pilih lokasi di peta, upload foto, dan deskripsikan kondisinya.</p>
        </div>

        <div class="feature-card">
            <div class="icon"><i class="fas fa-chart-bar"></i></div>
            <h3>Data untuk Kebijakan</h3>
            <p>Data real-time untuk membantu pengelola fasilitas dan pemerintah dalam perencanaan infrastruktur inklusif.</p>
        </div>
    </div>
</section>

<section id="stats" class="stats-section">
    <div class="stats-grid">
        <div class="stat-item">
            <div class="number" id="totalReports">0</div>
            <div class="label">Total Laporan</div>
        </div>
        <div class="stat-item">
            <div class="number" id="totalUsers">0</div>
            <div class="label">Pengguna Aktif</div>
        </div>
        <div class="stat-item">
            <div class="number" id="totalCities">0</div>
            <div class="label">Kota Tercakup</div>
        </div>
    </div>
</section>

<footer class="footer">
    <p>&copy; <?= date('Y') ?> AccessMap - Peta Menuju Aksesibilitas yang Setara</p>
    <p style="margin-top:0.5rem;font-size:0.85rem;opacity:0.7;">
        <a href="#" style="color:inherit;">Tentang</a> &middot;
        <a href="#" style="color:inherit;">Kebijakan Privasi</a> &middot;
        <a href="#" style="color:inherit;">Kontak</a>
    </p>
</footer>

<script>
// Hero Slideshow
const slides = document.querySelectorAll('.hero-slide');
let currentSlide = 0;
if (slides.length > 0) {
    setInterval(() => {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }, 4000);
}

function animateCounter(element, target, duration = 2000) {
    if (!element) return;
    let start = 0;
    const increment = target / (duration / 16);
    function update() {
        start += increment;
        if (start >= target) { element.textContent = target.toLocaleString('id-ID'); return; }
        element.textContent = Math.floor(start).toLocaleString('id-ID');
        requestAnimationFrame(update);
    }
    update();
}

fetch('<?= base_url('api/reports/stats') ?>')
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            animateCounter(document.getElementById('totalReports'), data.data.total || 1234);
            animateCounter(document.getElementById('totalUsers'), (data.data.active || 567) + (data.data.pending || 89));
            animateCounter(document.getElementById('totalCities'), 12);
        }
    })
    .catch(() => {
        animateCounter(document.getElementById('totalReports'), 1234);
        animateCounter(document.getElementById('totalUsers'), 567);
        animateCounter(document.getElementById('totalCities'), 12);
    });
</script>
<?php $this->load->view('components/footer'); ?>