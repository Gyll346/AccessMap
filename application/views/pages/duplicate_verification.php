<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-robot"></i> Rekomendasi Perbaikan AI</h3>
    </div>
    <div class="card-body">
        <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>
        
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Halaman ini menampilkan rekomendasi perbaikan yang dihasilkan oleh AI (LLM7) untuk setiap laporan yang masuk. Rekomendasi ini membantu pengelola fasilitas dalam merencanakan perbaikan infrastruktur aksesibilitas.
        </div>

        <?php if (empty($pending)): ?>
        <div class="empty-state">
            <i class="fas fa-check-circle" style="color:var(--success);"></i>
            <p>Belum ada laporan yang membutuhkan rekomendasi perbaikan.</p>
        </div>
        <?php else: ?>
        <?php foreach ($pending as $p): ?>
        <div class="card" style="border:2px solid var(--secondary);margin-bottom:1.5rem;">
            <div class="card-body">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
                    <h4 style="color:var(--primary);">
                        <i class="fas fa-flag"></i> Laporan #<?= $p['id'] ?>: <?= htmlspecialchars($p['title']) ?>
                    </h4>
                    <span class="badge badge-<?= $p['status'] ?>"><?= ucfirst($p['status']) ?></span>
                </div>
                
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem;padding:1rem;background:var(--bg);border-radius:8px;">
                    <div>
                        <p style="font-size:0.85rem;color:var(--text-light);">Kategori</p>
                        <p style="font-weight:600;"><span style="color:<?= $p['category_color'] ?>;"><i class="fas <?= $p['category_icon'] ?>"></i></span> <?= $p['category_name'] ?></p>
                    </div>
                    <div>
                        <p style="font-size:0.85rem;color:var(--text-light);">Tingkat Keparahan</p>
                        <p><span class="badge badge-<?= $p['severity'] === 'hazardous' ? 'danger' : ($p['severity'] === 'severe' ? 'warning' : 'info') ?>"><?= ucfirst($p['severity']) ?></span></p>
                    </div>
                    <div>
                        <p style="font-size:0.85rem;color:var(--text-light);">Lokasi</p>
                        <p><i class="fas fa-map-pin"></i> <?= htmlspecialchars($p['address'] ?? 'Tidak ada alamat') ?></p>
                    </div>
                    <div>
                        <p style="font-size:0.85rem;color:var(--text-light);">Dilaporkan</p>
                        <p><i class="fas fa-user"></i> <?= htmlspecialchars($p['user_name']) ?> • <?= timeAgo($p['created_at']) ?></p>
                    </div>
                </div>
                
                <div style="margin-bottom:1rem;">
                    <p style="font-size:0.85rem;color:var(--text-light);margin-bottom:0.25rem;">Deskripsi Laporan</p>
                    <p style="background:#FFF5F5;padding:0.75rem;border-radius:8px;font-size:0.9rem;"><?= nl2br(htmlspecialchars($p['description'])) ?></p>
                </div>
                
                <?php if (isset($p['recommendation'])): ?>
                <div style="margin-bottom:1rem;">
                    <p style="font-size:0.85rem;color:var(--text-light);margin-bottom:0.25rem;">
                        <i class="fas fa-robot" style="color:var(--secondary);"></i> Rekomendasi AI (LLM7)
                    </p>
                    <div style="background:#EBF8FF;padding:1rem;border-radius:8px;border-left:4px solid var(--secondary);font-size:0.9rem;line-height:1.8;white-space:pre-line;">
                        <?= $p['recommendation'] ?>
                    </div>
                </div>
                <?php else: ?>
                <form method="POST" action="<?= site_url('admin/duplicate-verification') ?>" style="margin-bottom:1rem;">
                    <input type="hidden" name="report_id" value="<?= $p['id'] ?>">
                    <input type="hidden" name="generate_recommendation" value="1">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-robot"></i> Generate Rekomendasi AI
                    </button>
                </form>
                <?php endif; ?>
                
                <div style="display:flex;gap:0.5rem;justify-content:flex-end;border-top:1px solid var(--border);padding-top:1rem;">
                    <a href="<?= site_url('dashboard/report-detail/' . $p['id']) ?>" class="btn btn-outline btn-sm">
                        <i class="fas fa-eye"></i> Detail Laporan
                    </a>
                    <form method="POST" action="<?= site_url('admin/duplicate-verification') ?>" style="display:inline;">
                        <input type="hidden" name="report_id" value="<?= $p['id'] ?>">
                        <input type="hidden" name="mark_reviewed" value="1">
                        <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Tandai laporan ini sudah ditinjau?')">
                            <i class="fas fa-check"></i> Tandai Ditinjau
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>