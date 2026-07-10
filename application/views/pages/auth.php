<?php $this->load->view('components/header', ['title' => $title]); ?>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-logo">
            <i class="fas fa-map-location-dot"></i>
        </div>
        
        <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
        <?php endif; ?>
        
        <h2 style="text-align:center;margin-bottom:2rem;color:var(--primary);">
            <?= $page === 'login' ? 'Masuk ke AccessMap' : 'Daftar AccessMap' ?>
        </h2>
        
        <?php if ($page === 'login'): ?>
        <form method="POST" action="<?= site_url('auth/login') ?>">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="admin@accessmap.id" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-full" style="justify-content:center;text-align:center;">Masuk</button>
            <div class="auth-link">
                Belum punya akun? <a href="<?= site_url('register') ?>">Daftar</a>
            </div>
        </form>
        <?php else: ?>
        <form method="POST" action="<?= site_url('auth/register') ?>">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" placeholder="Nama Anda" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Min 6 karakter" required minlength="6">
            </div>
            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password" required>
            </div>
            <div class="form-group">
                <label>Tipe Disabilitas (Opsional)</label>
                <select name="disability_type" class="form-control">
                    <option value="">Tidak ada</option>
                    <option value="tunanetra">Tunanetra</option>
                    <option value="kursi_roda">Pengguna Kursi Roda</option>
                    <option value="tunarungu">Tunarungu</option>
                    <option value="lainnya">Lainnya</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-full" style="justify-content:center;text-align:center;">Daftar</button>
            <div class="auth-link">
                Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk</a>
            </div>
        </form>
        <?php endif; ?>
        
        <div style="text-align:center;margin-top:1.5rem;padding-top:1.5rem;border-top:1px solid var(--border);">
            <a href="<?= site_url() ?>" style="color:var(--secondary);text-decoration:none;font-size:0.9rem;">
                <i class="fas fa-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
<?php $this->load->view('components/footer'); ?>