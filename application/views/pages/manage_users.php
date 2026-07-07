<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-users"></i> Kelola Pengguna</h3>
    </div>
    <div class="card-body">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Terverifikasi</th>
                        <th>Bergabung</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td>#<?= $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['name']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><span class="badge badge-<?= $u['role'] === 'superadmin' ? 'danger' : ($u['role'] === 'admin' ? 'warning' : ($u['role'] === 'manager' ? 'info' : 'secondary')) ?>"><?= ucfirst($u['role']) ?></span></td>
                        <td><span class="badge badge-<?= $u['is_active'] ? 'success' : 'danger' ?>"><?= $u['is_active'] ? 'Aktif' : 'Blokir' ?></span></td>
                        <td><span class="badge badge-<?= $u['is_verified'] ? 'success' : 'warning' ?>"><?= $u['is_verified'] ? 'Ya' : 'Tidak' ?></span></td>
                        <td><?= formatDate($u['created_at']) ?></td>
                        <td>
                            <select class="form-control" style="width:auto;display:inline-block;padding:0.25rem 0.5rem;font-size:0.85rem;" onchange="updateUser(<?= $u['id'] ?>, this.name, this.value)" name="role">
                                <option value="">Ubah Role</option>
                                <option value="user">User</option>
                                <option value="manager">Manager</option>
                                <option value="admin">Admin</option>
                            </select>
                            <button class="btn btn-sm <?= $u['is_active'] ? 'btn-danger' : 'btn-success' ?>" onclick="toggleUser(<?= $u['id'] ?>, <?= $u['is_active'] ? '0' : '1' ?>)">
                                <i class="fas <?= $u['is_active'] ? 'fa-ban' : 'fa-check' ?>"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
async function updateUser(id, field, value) {
    if (!value) return;
    try {
        const res = await fetch('<?= base_url('api/admin/users/') ?>' + id, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + localStorage.getItem('token')
            },
            body: JSON.stringify({ role: value })
        });
        const data = await res.json();
        if (data.success) location.reload();
        else alert(data.message || 'Gagal');
    } catch(e) { alert('Terjadi kesalahan'); }
}

async function toggleUser(id, active) {
    try {
        const res = await fetch('<?= base_url('api/admin/users/') ?>' + id, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + localStorage.getItem('token')
            },
            body: JSON.stringify({ is_active: active })
        });
        const data = await res.json();
        if (data.success) location.reload();
        else alert(data.message || 'Gagal');
    } catch(e) { alert('Terjadi kesalahan'); }
}
</script>