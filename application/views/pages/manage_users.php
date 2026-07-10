<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
        <h3><i class="fas fa-users"></i> Kelola Pengguna</h3>
        <button class="btn btn-success btn-sm" onclick="openAddModal()">
            <i class="fas fa-plus"></i> Tambah Pengguna
        </button>
    </div>
    <div class="card-body">
        <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <!-- Search Form -->
        <form method="GET" action="<?= site_url('admin/manage-users') ?>" style="display:flex;gap:0.5rem;margin-bottom:1.5rem;">
            <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama atau email..." value="<?= htmlspecialchars($this->input->get('search') ?? '') ?>" style="flex:1;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Cari</button>
            <?php if ($this->input->get('search')): ?>
            <a href="<?= site_url('admin/manage-users') ?>" class="btn btn-outline"><i class="fas fa-undo"></i> Reset</a>
            <?php endif; ?>
        </form>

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
                    <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted" style="padding:2rem;">Tidak ada pengguna ditemukan.</td>
                    </tr>
                    <?php else: ?>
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
                            <!-- Edit Button -->
                            <button type="button" class="btn btn-sm btn-primary edit-user-btn" 
                                    data-id="<?= $u['id'] ?>" 
                                    data-name="<?= htmlspecialchars($u['name']) ?>" 
                                    data-email="<?= htmlspecialchars($u['email']) ?>" 
                                    data-role="<?= $u['role'] ?>" 
                                    data-disability="<?= htmlspecialchars($u['disability_type'] ?? '') ?>" 
                                    data-active="<?= $u['is_active'] ?>" 
                                    data-verified="<?= $u['is_verified'] ?>"
                                    title="Edit Pengguna">
                                <i class="fas fa-edit"></i>
                            </button>
                            <!-- Toggle Active/Block Button -->
                            <form method="POST" action="<?= site_url('admin/manage-users') ?>" style="display:inline;">
                                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                <input type="hidden" name="toggle_active" value="1">
                                <button type="submit" class="btn btn-sm <?= $u['is_active'] ? 'btn-danger' : 'btn-success' ?>" title="<?= $u['is_active'] ? 'Blokir Pengguna' : 'Aktifkan Pengguna' ?>">
                                    <i class="fas <?= $u['is_active'] ? 'fa-ban' : 'fa-check' ?>"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal-overlay" id="addUserModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-user-plus"></i> Tambah Pengguna Baru</h3>
            <button class="modal-close" onclick="closeAddModal()">&times;</button>
        </div>
        <form method="POST" action="<?= site_url('admin/manage-users') ?>">
            <input type="hidden" name="action" value="add">
            <div class="modal-body">
                <div class="form-group mb-2">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="name" class="form-control" required maxlength="100">
                </div>
                <div class="form-group mb-2">
                    <label>Email *</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group mb-2">
                    <label>Password *</label>
                    <input type="password" name="password" class="form-control" required minlength="6" placeholder="Minimal 6 karakter">
                </div>
                <div class="form-group mb-2">
                    <label>Role *</label>
                    <select name="role" class="form-control" required>
                        <option value="user">User</option>
                        <option value="manager">Manager</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="form-group mb-2">
                    <label>Tipe Disabilitas (Opsional)</label>
                    <input type="text" name="disability_type" class="form-control" placeholder="Contoh: tunanetra, kursi_roda">
                </div>
                <div class="form-group mb-2">
                    <label>Status Akun</label>
                    <select name="is_active" class="form-control">
                        <option value="1">Aktif</option>
                        <option value="0">Blokir</option>
                    </select>
                </div>
                <div class="form-group mb-2">
                    <label>Verifikasi Email</label>
                    <select name="is_verified" class="form-control">
                        <option value="1">Ya</option>
                        <option value="0">Tidak</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeAddModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal-overlay" id="editUserModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-user-edit"></i> Edit Pengguna</h3>
            <button class="modal-close" onclick="closeEditModal()">&times;</button>
        </div>
        <form method="POST" action="<?= site_url('admin/manage-users') ?>" id="editUserForm">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="user_id" id="edit_user_id">
            <div class="modal-body">
                <div class="form-group mb-2">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="name" id="edit_name" class="form-control" required maxlength="100">
                </div>
                <div class="form-group mb-2">
                    <label>Email *</label>
                    <input type="email" name="email" id="edit_email" class="form-control" required>
                </div>
                <div class="form-group mb-2">
                    <label>Password (Kosongkan jika tidak diubah)</label>
                    <input type="password" name="password" class="form-control" minlength="6" placeholder="Minimal 6 karakter">
                </div>
                <div class="form-group mb-2">
                    <label>Role *</label>
                    <select name="role" id="edit_role" class="form-control" required>
                        <option value="user">User</option>
                        <option value="manager">Manager</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="form-group mb-2">
                    <label>Tipe Disabilitas (Opsional)</label>
                    <input type="text" name="disability_type" id="edit_disability_type" class="form-control">
                </div>
                <div class="form-group mb-2">
                    <label>Status Akun</label>
                    <select name="is_active" id="edit_is_active" class="form-control">
                        <option value="1">Aktif</option>
                        <option value="0">Blokir</option>
                    </select>
                </div>
                <div class="form-group mb-2">
                    <label>Verifikasi Email</label>
                    <select name="is_verified" id="edit_is_verified" class="form-control">
                        <option value="1">Ya</option>
                        <option value="0">Tidak</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddModal() {
    document.getElementById('addUserModal').classList.add('show');
}
function closeAddModal() {
    document.getElementById('addUserModal').classList.remove('show');
}
function closeEditModal() {
    document.getElementById('editUserModal').classList.remove('show');
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.edit-user-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const name = this.dataset.name;
            const email = this.dataset.email;
            const role = this.dataset.role;
            const disability = this.dataset.disability;
            const active = this.dataset.active;
            const verified = this.dataset.verified;
            
            document.getElementById('edit_user_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_role').value = role;
            document.getElementById('edit_disability_type').value = disability;
            document.getElementById('edit_is_active').value = active;
            document.getElementById('edit_is_verified').value = verified;
            
            document.getElementById('editUserModal').classList.add('show');
        });
    });
});
</script>