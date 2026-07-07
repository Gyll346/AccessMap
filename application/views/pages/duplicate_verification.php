<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-code-branch"></i> Verifikasi Duplikasi AI</h3>
    </div>
    <div class="card-body">
        <?php if (empty($pending)): ?>
        <div class="empty-state">
            <i class="fas fa-check-circle" style="color:var(--success);"></i>
            <p>Tidak ada laporan yang perlu diverifikasi. Semua laporan sudah diproses.</p>
        </div>
        <?php else: ?>
        <?php foreach ($pending as $p): ?>
        <div class="card" style="border:2px solid var(--warning);">
            <div class="card-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">
                    <div style="padding:1rem;background:#FFF5F5;border-radius:8px;">
                        <h4 style="color:var(--danger);margin-bottom:0.5rem;">Laporan #<?= $p['report_1_id'] ?></h4>
                        <p style="font-weight:600;"><?= htmlspecialchars($p['report_1_title']) ?></p>
                        <p style="font-size:0.85rem;color:var(--text-light);margin-top:0.5rem;"><?= htmlspecialchars(substr($p['report_1_desc'], 0, 200)) ?></p>
                    </div>
                    <div style="padding:1rem;background:#F0FFF4;border-radius:8px;">
                        <h4 style="color:var(--success);margin-bottom:0.5rem;">Laporan #<?= $p['report_2_id'] ?></h4>
                        <p style="font-weight:600;"><?= htmlspecialchars($p['report_2_title']) ?></p>
                        <p style="font-size:0.85rem;color:var(--text-light);margin-top:0.5rem;"><?= htmlspecialchars(substr($p['report_2_desc'], 0, 200)) ?></p>
                    </div>
                </div>
                <div style="text-align:center;margin:1rem 0;">
                    <span class="badge badge-warning" style="font-size:1rem;padding:0.5rem 1rem;">
                        Skor Kemiripan: <?= number_format($p['similarity_score'] * 100, 1) ?>%
                    </span>
                </div>
                <div style="display:flex;gap:0.5rem;justify-content:center;">
                    <button class="btn btn-success btn-sm" onclick="handleDuplicate(<?= $p['id'] ?>, 'merge')">Gabung</button>
                    <button class="btn btn-danger btn-sm" onclick="handleDuplicate(<?= $p['id'] ?>, 'reject')">Tolak</button>
                    <button class="btn btn-outline btn-sm" onclick="handleDuplicate(<?= $p['id'] ?>, 'keep_both')">Biarkan</button>
                    <button class="btn btn-secondary btn-sm" onclick="handleDuplicate(<?= $p['id'] ?>, 'mark_duplicate')">Tandai Duplikat</button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
async function handleDuplicate(logId, decision) {
    if (!confirm('Yakin dengan keputusan ini?')) return;
    try {
        const res = await fetch('<?= base_url('api/admin/verify-duplicate') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + localStorage.getItem('token')
            },
            body: JSON.stringify({ log_id: logId, decision: decision })
        });
        const data = await res.json();
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Gagal memproses');
        }
    } catch(e) {
        alert('Terjadi kesalahan');
    }
}
</script>