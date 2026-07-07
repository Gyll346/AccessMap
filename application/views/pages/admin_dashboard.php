<div class="stats-cards">
    <div class="stat-card">
        <div class="icon" style="background:#EBF4FF;color:#3182CE;"><i class="fas fa-flag"></i></div>
        <div class="info">
            <div class="number"><?= $report_stats['total'] ?? 0 ?></div>
            <div class="label">Total Laporan</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon" style="background:#F0FFF4;color:#38A169;"><i class="fas fa-users"></i></div>
        <div class="info">
            <div class="number"><?= $user_stats['total'] ?? 0 ?></div>
            <div class="label">Total Pengguna</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon" style="background:#FFF5F5;color:#E53E3E;"><i class="fas fa-clock"></i></div>
        <div class="info">
            <div class="number"><?= $report_stats['pending'] ?? 0 ?></div>
            <div class="label">Menunggu</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon" style="background:#FAF5FF;color:#805AD5;"><i class="fas fa-check-circle"></i></div>
        <div class="info">
            <div class="number"><?= $report_stats['resolved'] ?? 0 ?></div>
            <div class="label">Selesai</div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">
    <div class="card">
        <div class="card-header"><h3>Distribusi Kategori</h3></div>
        <div class="card-body">
            <?php foreach ($category_dist as $cat): ?>
            <div style="display:flex;justify-content:space-between;padding:0.5rem 0;border-bottom:1px solid var(--border);">
                <span><span style="display:inline-block;width:12px;height:12px;border-radius:3px;background:<?= $cat['color'] ?>;margin-right:0.5rem;"></span><?= $cat['name'] ?></span>
                <span style="font-weight:600;"><?= $cat['total'] ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3>Info Sistem</h3></div>
        <div class="card-body">
            <div style="display:flex;justify-content:space-between;padding:0.5rem 0;border-bottom:1px solid var(--border);">
                <span>Total Admin</span><span style="font-weight:600;"><?= $user_stats['admins'] ?? 0 ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:0.5rem 0;border-bottom:1px solid var(--border);">
                <span>Pengguna Biasa</span><span style="font-weight:600;"><?= $user_stats['users'] ?? 0 ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:0.5rem 0;border-bottom:1px solid var(--border);">
                <span>Manager</span><span style="font-weight:600;"><?= $user_stats['managers'] ?? 0 ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:0.5rem 0;border-bottom:1px solid var(--border);">
                <span>Laporan Terverifikasi</span><span style="font-weight:600;"><?= ($report_stats['active'] ?? 0) + ($report_stats['resolved'] ?? 0) ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:0.5rem 0;">
                <span>Di-flag AI</span><span style="font-weight:600;"><?= $report_stats['ai_flagged'] ?? 0 ?></span>
            </div>
        </div>
    </div>
</div>

<!-- Chart -->
<div class="card mt-2">
    <div class="card-header"><h3>Tren Laporan (30 Hari)</h3></div>
    <div class="card-body">
        <canvas id="trendChart" height="250"></canvas>
    </div>
</div>

<script>
const trendData = <?= json_encode($weekly_trend) ?>;
const ctx = document.getElementById('trendChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: trendData.map(d => d.date),
        datasets: [{
            label: 'Laporan',
            data: trendData.map(d => d.total),
            borderColor: '#2B6CB0',
            backgroundColor: 'rgba(43,108,176,0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false } },
            y: { beginAtZero: true, grid: { color: '#E2E8F0' } }
        }
    }
});
</script>