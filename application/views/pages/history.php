<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-clock-rotate-left"></i> Riwayat Laporan Saya</h3>
        <a href="<?= site_url('dashboard/report') ?>" class="btn btn-primary btn-sm">+ Laporkan Baru</a>
    </div>
    <div class="card-body">
        <?php if (empty($reports)): ?>
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <p>Belum ada laporan yang dibuat.</p>
            <a href="<?= site_url('dashboard/report') ?>" class="btn btn-primary mt-2">Buat Laporan Pertama</a>
        </div>
        <?php else: ?>
        <?php foreach ($reports as $r): ?>
        <div class="report-card">
            <div class="card-content">
                <div class="top-row">
                    <div>
                        <div class="title"><?= htmlspecialchars($r['title']) ?></div>
                        <div class="meta">
                            <span><i class="fas fa-tag"></i> <?= $r['category_name'] ?></span>
                            <span><i class="fas fa-map-pin"></i> <?= htmlspecialchars(substr($r['address'] ?? '', 0, 50)) ?></span>
                            <span><i class="fas fa-clock"></i> <?= timeAgo($r['created_at']) ?></span>
                            <?php if ($r['is_ai_flagged']): ?>
                            <span class="badge badge-warning"><i class="fas fa-robot"></i> AI Flagged</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <span class="badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span>
                        <span class="badge badge-<?= $r['priority'] ?>"><?= ucfirst($r['priority']) ?></span>
                    </div>
                </div>
                <div class="actions">
                    <a href="<?= site_url('dashboard/report-detail/' . $r['id']) ?>" class="btn btn-outline btn-sm">Lihat Detail</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>