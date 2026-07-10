<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-file-lines"></i> Detail Laporan</h3>
        <a href="<?= site_url('dashboard/history') ?>" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem;">
            <div>
                <p style="font-size:0.85rem;color:var(--text-light);margin-bottom:0.25rem;">Judul</p>
                <p style="font-weight:600;"><?= htmlspecialchars($report['title']) ?></p>
            </div>
            <div>
                <p style="font-size:0.85rem;color:var(--text-light);margin-bottom:0.25rem;">Kategori</p>
                <p><span class="badge" style="background:<?= $report['category_color'] ?>20;color:<?= $report['category_color'] ?>;"><?= $report['category_name'] ?></span></p>
            </div>
            <div>
                <p style="font-size:0.85rem;color:var(--text-light);margin-bottom:0.25rem;">Status</p>
                <p><span class="badge badge-<?= $report['status'] ?>"><?= ucfirst($report['status']) ?></span></p>
            </div>
            <div>
                <p style="font-size:0.85rem;color:var(--text-light);margin-bottom:0.25rem;">Prioritas</p>
                <p><span class="badge badge-<?= $report['priority'] ?>"><?= ucfirst($report['priority']) ?></span></p>
            </div>
            <div>
                <p style="font-size:0.85rem;color:var(--text-light);margin-bottom:0.25rem;">Dilaporkan Oleh</p>
                <p><?= htmlspecialchars($report['user_name']) ?></p>
            </div>
            <div>
                <p style="font-size:0.85rem;color:var(--text-light);margin-bottom:0.25rem;">Tanggal</p>
                <p><?= timeAgo($report['created_at']) ?></p>
            </div>
        </div>

        <div style="margin-bottom:1.5rem;">
            <p style="font-size:0.85rem;color:var(--text-light);margin-bottom:0.5rem;">Deskripsi</p>
            <p style="line-height:1.8;"><?= nl2br(htmlspecialchars($report['description'])) ?></p>
        </div>

        <?php if (!empty($report['media'])): ?>
        <div style="margin-bottom:1.5rem;">
            <p style="font-size:0.85rem;color:var(--text-light);margin-bottom:0.5rem;">Foto</p>
            <?php foreach ($report['media'] as $m): ?>
            <img src="<?= base_url($m['file_path']) ?>" alt="<?= htmlspecialchars($m['file_name']) ?>" style="max-width:100%;max-height:300px;border-radius:8px;margin-bottom:0.5rem;">
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div style="margin-bottom:1.5rem;">
            <p style="font-size:0.85rem;color:var(--text-light);margin-bottom:0.5rem;">Lokasi</p>
            <p><i class="fas fa-map-pin"></i> <?= htmlspecialchars($report['address'] ?? 'Tidak ada alamat') ?></p>
            <p style="font-size:0.85rem;color:var(--text-light);">Lat: <?= $report['latitude'] ?>, Lng: <?= $report['longitude'] ?></p>
            <div id="detailMap" style="height:250px;border-radius:8px;margin-top:0.5rem;"></div>
        </div>

        <?php if ($report['is_ai_flagged']): ?>
        <div class="alert alert-warning">
            <i class="fas fa-robot"></i> Laporan ini terdeteksi sebagai potensi duplikat oleh AI (skor kemiripan: <?= $report['similarity_score'] ?>). Menunggu verifikasi admin.
        </div>
        <?php endif; ?>
        
        <?php if (!empty($report['admin_notes']) && $report['admin_notes'] !== 'reviewed'): ?>
        <div class="card" style="border:2px solid var(--secondary);margin-bottom:1.5rem;">
            <div class="card-header">
                <h3 style="color:var(--secondary);"><i class="fas fa-robot"></i> Rekomendasi Perbaikan AI</h3>
            </div>
            <div class="card-body" style="white-space:pre-line;line-height:1.8;">
                <?= $report['admin_notes'] ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- History -->
        <?php if (!empty($report['history'])): ?>
        <div style="margin-top:1.5rem;">
            <h4 style="margin-bottom:1rem;">Riwayat Perubahan</h4>
            <?php foreach ($report['history'] as $h): ?>
            <div style="display:flex;gap:1rem;padding:0.5rem 0;border-bottom:1px solid var(--border);">
                <div style="color:var(--text-light);font-size:0.85rem;min-width:140px;"><?= formatDate($h['created_at']) ?></div>
                <div style="font-size:0.85rem;">
                    <span class="badge badge-<?= $h['old_status'] ?>"><?= ucfirst($h['old_status'] ?? '-') ?></span>
                    → <span class="badge badge-<?= $h['new_status'] ?>"><?= ucfirst($h['new_status']) ?></span>
                    <?php if ($h['notes']): ?><span style="color:var(--text-light);margin-left:0.5rem;">- <?= htmlspecialchars($h['notes']) ?></span><?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function initDetailMap() {
    const map = L.map('detailMap').setView([<?= $report['latitude'] ?>, <?= $report['longitude'] ?>], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {attribution: '&copy; OpenStreetMap'}).addTo(map);
    L.marker([<?= $report['latitude'] ?>, <?= $report['longitude'] ?>]).addTo(map)
        .bindPopup('<b><?= htmlspecialchars($report['title']) ?></b>').openPopup();
}
initDetailMap();
</script>