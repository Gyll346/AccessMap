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
            <i class="fas fa-envelope" style="font-size:3rem;margin-bottom:1rem;opacity:0.9;"></i>
            <h1>Kontak Kami</h1>
            <p>Punya pertanyaan, saran, atau ingin berkolaborasi? Hubungi kami!</p>
        </div>
    </section>
</div>

<section class="features" style="background:var(--white);">
    <div class="features-grid">
        <div class="feature-card" style="text-align:center;">
            <div class="icon"><i class="fas fa-envelope"></i></div>
            <h3>Email</h3>
            <p>info@accessmap.id</p>
            <a href="mailto:info@accessmap.id" class="btn btn-outline btn-sm" style="margin-top:0.5rem;">Kirim Email</a>
        </div>
        <div class="feature-card" style="text-align:center;">
            <div class="icon"><i class="fas fa-phone"></i></div>
            <h3>Telepon</h3>
            <p>+62 812 3456 7890</p>
            <a href="tel:+6281234567890" class="btn btn-outline btn-sm" style="margin-top:0.5rem;">Telepon</a>
        </div>
        <div class="feature-card" style="text-align:center;">
            <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
            <h3>Alamat</h3>
            <p>Jakarta, Indonesia</p>
        </div>
    </div>
</section>

<section class="features">
    <div class="features-grid">
        <div class="feature-card" style="grid-column:1 / -1;text-align:center;">
            <div class="icon"><i class="fas fa-clock"></i></div>
            <h3>Jam Operasional</h3>
            <p style="max-width:600px;margin:0 auto;">Kantor kami buka setiap hari kerja:</p>
            <p style="font-weight:600;margin-top:0.5rem;">Senin - Jumat: 09:00 - 17:00 WIB</p>
        </div>
    </div>
</section>

<footer class="footer">
    <p>&copy; <?= date('Y') ?> AccessMap - Peta Menuju Aksesibilitas yang Setara</p>
    <p style="margin-top:0.5rem;font-size:0.85rem;opacity:0.7;">
        <a href="<?= site_url() ?>" style="color:inherit;">Beranda</a> &middot;
        <a href="<?= site_url('pages/about') ?>" style="color:inherit;">Tentang Kami</a> &middot;
        <a href="#" style="color:inherit;">Kebijakan Privasi</a>
    </p>
</footer>
<?php $this->load->view('components/footer'); ?>