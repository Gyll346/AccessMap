<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-user-gear"></i> Pengaturan Akun</h3>
    </div>
    <div class="card-body">
        <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= site_url('dashboard/settings') ?>">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>" readonly style="background:#F7FAFC;">
            </div>
            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="08xxxxxxxxxx">
            </div>
            <div class="form-group">
                <label>Tipe Disabilitas</label>
                <select name="disability_type" class="form-control">
                    <option value="">Tidak ada</option>
                    <option value="tunanetra" <?= ($user['disability_type'] ?? '') === 'tunanetra' ? 'selected' : '' ?>>Tunanetra</option>
                    <option value="kursi_roda" <?= ($user['disability_type'] ?? '') === 'kursi_roda' ? 'selected' : '' ?>>Pengguna Kursi Roda</option>
                    <option value="tunarungu" <?= ($user['disability_type'] ?? '') === 'tunarungu' ? 'selected' : '' ?>>Tunarungu</option>
                    <option value="lainnya" <?= ($user['disability_type'] ?? '') === 'lainnya' ? 'selected' : '' ?>>Lainnya</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
        </form>

        <hr style="margin:2rem 0;border-color:var(--border);">

        <h4 style="margin-bottom:1rem;">Ubah Password</h4>
        <form method="POST" action="<?= site_url('dashboard/settings') ?>">
            <input type="hidden" name="change_password" value="1">
            <div class="form-group">
                <label>Password Baru</label>
                <input type="password" name="new_password" class="form-control" placeholder="Min 6 karakter" minlength="6">
            </div>
            <div class="form-group">
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password baru">
            </div>
            <button type="submit" class="btn btn-primary">Ubah Password</button>
        </form>
    </div>
</div>