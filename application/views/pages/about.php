<?php $this->load->view('components/header', ['title' => $title]); ?>
<div class="landing-page" style="padding-top:0;">
    <nav class="landing-nav">
        <a href="<?= site_url() ?>" class="logo">
            <i class="fas fa-map-location-dot"></i> AccessMap
        </a>
        <div class="nav-links">
            <a href="<?= site_url() ?>">Beranda</a>
            <a href="<?= site_url('pages/about') ?>">Tentang Kami</a>
            <a href="<?= site_url('pages/contact') ?>">Kontak</a>
            <a href="<?= site_url('login') ?>" class="btn btn-primary btn-sm" style="justify-content:center;text-align:center;">Masuk</a>
            <a href="<?= site_url('register') ?>" class="btn btn-secondary btn-sm" style="justify-content:center;text-align:center;">Daftar</a>
        </div>
    </nav>

    <section class="hero" style="padding:4rem 2rem 3rem;">
        <div class="hero-content">
            <i class="fas fa-building" style="font-size:3rem;margin-bottom:1rem;opacity:0.9;"></i>
            <h1>Tentang AccessMap</h1>
            <p>Platform pemetaan aksesibilitas publik berbasis crowdsourcing dan AI</p>
        </div>
    </section>
</div>

<section class="features" style="background:var(--white);">
    <div class="features-grid">
        <div class="feature-card" style="grid-column:1 / -1;text-align:center;">
            <div class="icon"><i class="fas fa-bullseye"></i></div>
            <h3>Visi</h3>
            <p style="max-width:800px;margin:0 auto;">Menciptakan ekosistem perkotaan yang inklusif di mana setiap individu, tanpa memandang keterbatasan fisik, dapat bergerak dengan aman dan mandiri.</p>
        </div>
        <div class="feature-card" style="grid-column:1 / -1;text-align:center;">
            <div class="icon"><i class="fas fa-flag"></i></div>
            <h3>Misi</h3>
            <p style="max-width:800px;margin:0 auto;">Menyediakan platform pemetaan aksesibilitas yang akurat, memberdayakan masyarakat untuk melaporkan kondisi fasilitas publik, dan memanfaatkan AI untuk pengelolaan data yang efisien.</p>
        </div>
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
            <div class="icon"><i class="fas fa-brain"></i></div>
            <h3>Rekomendasi Berbasis AI</h3>
            <p>Rekomendasi berbasis AI yang memprediksi lokasi dengan kebutuhan aksesibilitas tinggi berdasarkan data historis dan pola penggunaan.</p>
        </div>
        <div class="feature-card">
            <div class="icon"><i class="fas fa-chart-bar"></i></div>
            <h3>Data untuk Kebijakan</h3>
            <p>Data real-time untuk membantu pengelola fasilitas dan pemerintah dalam perencanaan infrastruktur inklusif.</p>
        </div>
    </div>
</section>

<footer class="footer">
    <p>&copy; <?= date('Y') ?> AccessMap - Peta Menuju Aksesibilitas yang Setara</p>
    <p style="margin-top:0.5rem;font-size:0.85rem;opacity:0.7;">
        <a href="<?= site_url() ?>" style="color:inherit;">Beranda</a> &middot;
        <a href="<?= site_url('pages/contact') ?>" style="color:inherit;">Kontak</a> &middot;
        <a href="#" style="color:inherit;">Kebijakan Privasi</a>
    </p>
</footer>
<?php $this->load->view('components/footer'); ?>