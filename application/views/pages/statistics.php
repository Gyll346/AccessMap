<div class="stats-cards">
    <div class="stat-card">
        <div class="icon" style="background:#EBF4FF;color:#3182CE;"><i class="fas fa-flag"></i></div>
        <div class="info">
            <div class="number"><?= $report_stats['total'] ?? 0 ?></div>
            <div class="label">Total</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon" style="background:#F0FFF4;color:#38A169;"><i class="fas fa-check-circle"></i></div>
        <div class="info">
            <div class="number"><?= $report_stats['active'] ?? 0 ?></div>
            <div class="label">Aktif</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon" style="background:#FFF5F5;color:#E53E3E;"><i class="fas fa-clock"></i></div>
        <div class="info">
            <div class="number"><?= $report_stats['pending'] ?? 0 ?></div>
            <div class="label">Pending</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon" style="background:#FAF5FF;color:#805AD5;"><i class="fas fa-check-double"></i></div>
        <div class="info">
            <div class="number"><?= $report_stats['resolved'] ?? 0 ?></div>
            <div class="label">Selesai</div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">
    <div class="card">
        <div class="card-header"><h3>Distribusi Kategori</h3></div>
        <div class="card-body"><canvas id="categoryChart" height="250"></canvas></div>
    </div>
    <div class="card">
        <div class="card-header"><h3>Tren Laporan (30 Hari)</h3></div>
        <div class="card-body"><canvas id="trendChart2" height="250"></canvas></div>
    </div>
</div>

<script>
const catData = <?= json_encode($category_dist) ?>;
new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',
    data: {
        labels: catData.map(d => d.name),
        datasets: [{
            data: catData.map(d => d.total),
            backgroundColor: catData.map(d => d.color || '#718096'),
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});

const trendData = <?= json_encode($weekly_trend) ?>;
new Chart(document.getElementById('trendChart2'), {
    type: 'bar',
    data: {
        labels: trendData.map(d => d.date),
        datasets: [{
            label: 'Laporan',
            data: trendData.map(d => d.total),
            backgroundColor: '#2B6CB0',
            borderRadius: 4
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false } },
            y: { beginAtZero: true }
        }
    }
});
</script>