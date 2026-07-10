<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-list-check"></i> Kelola Laporan</h3>
    </div>
    <div class="card-body">
        <form method="GET" action="<?= site_url('admin/manage-reports') ?>" style="margin-bottom:1.5rem;padding:1.5rem;background:var(--bg);border-radius:var(--radius);">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;align-items:end;">
                <div class="form-group" style="margin-bottom:0;">
                    <label>Cari Judul</label>
                    <input type="text" name="search" class="form-control" placeholder="Cari judul laporan..." value="<?= $this->input->get('search') ?>">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label>Pelapor</label>
                    <input type="text" name="reporter" class="form-control" placeholder="Cari nama pelapor..." value="<?= $this->input->get('reporter') ?>">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label>Kategori</label>
                    <select name="category_id" class="form-control">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $this->input->get('category_id') == $cat['id'] ? 'selected' : '' ?>><?= $cat['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="pending" <?= $this->input->get('status') == 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="active" <?= $this->input->get('status') == 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="investigating" <?= $this->input->get('status') == 'investigating' ? 'selected' : '' ?>>Investigating</option>
                        <option value="resolved" <?= $this->input->get('status') == 'resolved' ? 'selected' : '' ?>>Resolved</option>
                        <option value="rejected" <?= $this->input->get('status') == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                        <option value="archived" <?= $this->input->get('status') == 'archived' ? 'selected' : '' ?>>Archived</option>
                    </select>
                </div>
                <div style="display:flex;gap:0.5rem;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Cari
                    </button>
                    <a href="<?= site_url('admin/manage-reports') ?>" class="btn btn-outline">
                        <i class="fas fa-undo"></i> Reset
                    </a>
                </div>
            </div>
        </form>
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
                            <a href="<?= site_url('dashboard/report-detail/' . $r['id']) ?>" class="btn btn-outline btn-sm" style="margin-bottom:0.25rem;">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            <form method="POST" action="<?= site_url('admin/manage-reports') ?>" style="display:inline;">
                                <input type="hidden" name="report_id" value="<?= $r['id'] ?>">
                                <select name="status" class="form-control" style="width:auto;display:inline-block;padding:0.25rem 0.5rem;font-size:0.85rem;" onchange="this.form.submit()">
                                    <option value="">Ubah Status</option>
                                    <option value="active">Active</option>
                                    <option value="investigating">Investigating</option>
                                    <option value="resolved">Resolved</option>
                                    <option value="rejected">Rejected</option>
                                    <option value="archived">Archived</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

