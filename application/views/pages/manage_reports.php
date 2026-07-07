<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-list-check"></i> Kelola Laporan</h3>
    </div>
    <div class="card-body">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Prioritas</th>
                        <th>Pelapor</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reports as $r): ?>
                    <tr>
                        <td>#<?= $r['id'] ?></td>
                        <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($r['title']) ?></td>
                        <td><span style="color:<?= $r['category_color'] ?>;"><i class="fas <?= $r['category_icon'] ?>"></i> <?= $r['category_name'] ?></span></td>
                        <td><span class="badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
                        <td><span class="badge badge-<?= $r['priority'] ?>"><?= ucfirst($r['priority']) ?></span></td>
                        <td><?= htmlspecialchars($r['user_name']) ?></td>
                        <td><?= formatDate($r['created_at']) ?></td>
                        <td>
                            <select class="form-control" style="width:auto;display:inline-block;padding:0.25rem 0.5rem;font-size:0.85rem;" onchange="updateStatus(<?= $r['id'] ?>, this.value)">
                                <option value="">Ubah Status</option>
                                <option value="active">Active</option>
                                <option value="investigating">Investigating</option>
                                <option value="resolved">Resolved</option>
                                <option value="rejected">Rejected</option>
                                <option value="archived">Archived</option>
                            </select>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
async function updateStatus(id, status) {
    if (!status) return;
    try {
        const res = await fetch('<?= base_url('api/admin/reports/') ?>' + id + '/status', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + localStorage.getItem('token')
            },
            body: JSON.stringify({ status: status })
        });
        const data = await res.json();
        if (data.success) location.reload();
        else alert(data.message || 'Gagal');
    } catch(e) { alert('Terjadi kesalahan'); }
}
</script>