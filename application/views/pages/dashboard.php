<div class="stats-cards">
    <div class="stat-card">
        <div class="icon" style="background:#EBF4FF;color:#3182CE;"><i class="fas fa-flag"></i></div>
        <div class="info">
            <div class="number"><?= $report_stats['total'] ?? 0 ?></div>
            <div class="label">Total Laporan</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon" style="background:#F0FFF4;color:#38A169;"><i class="fas fa-check-circle"></i></div>
        <div class="info">
            <div class="number"><?= ($report_stats['active'] ?? 0) + ($report_stats['resolved'] ?? 0) ?></div>
            <div class="label">Aktif & Selesai</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon" style="background:#FFF5F5;color:#E53E3E;"><i class="fas fa-clock"></i></div>
        <div class="info">
            <div class="number"><?= $report_stats['pending'] ?? 0 ?></div>
            <div class="label">Menunggu Verifikasi</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon" style="background:#FAF5FF;color:#805AD5;"><i class="fas fa-eye"></i></div>
        <div class="info">
            <div class="number"><?= $report_stats['investigating'] ?? 0 ?></div>
            <div class="label">Dalam Investigasi</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Laporan Terbaru Saya</h3>
        <a href="<?= site_url('dashboard/report') ?>" class="btn btn-primary btn-sm">+ Laporkan Baru</a>
    </div>
    <div class="card-body">
        <?php if (empty($recent_reports)): ?>
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <p>Belum ada laporan. Mulai laporkan hambatan aksesibilitas!</p>
            <a href="<?= site_url('dashboard/report') ?>" class="btn btn-primary mt-2">Buat Laporan</a>
        </div>
        <?php else: ?>
        <?php foreach ($recent_reports as $r): ?>
        <div class="report-card">
            <div class="card-content">
                <div class="top-row">
                    <div>
                        <div class="title"><?= htmlspecialchars($r['title']) ?></div>
                        <div class="meta">
                            <span><i class="fas fa-tag"></i> <?= $r['category_name'] ?></span>
                            <span><i class="fas fa-map-pin"></i> <?= htmlspecialchars(substr($r['address'] ?? '', 0, 50)) ?></span>
                            <span><i class="fas fa-clock"></i> <?= timeAgo($r['created_at']) ?></span>
                        </div>
                    </div>
                    <div>
                        <span class="badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span>
                    </div>
                </div>
                <div class="actions">
                    <a href="<?= site_url('dashboard/report-detail/' . $r['id']) ?>" class="btn btn-outline btn-sm">Lihat Detail</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <a href="<?= site_url('dashboard/history') ?>" class="btn btn-outline w-full" style="justify-content:center;">Lihat Semua Laporan</a>
        <?php endif; ?>
    </div>
</div>