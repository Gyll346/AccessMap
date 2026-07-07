<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-download"></i> Export Data Laporan</h3>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Export data laporan dalam format CSV yang dapat dibuka di Microsoft Excel atau Google Sheets.
        </div>
        <form method="GET" action="<?= base_url('api/admin/export') ?>" style="max-width:500px;">
            <div class="form-group">
                <label>Filter Status</label>
                <select name="status" class="form-control">
                    <option value="">Semua Status</option>
                    <option value="active">Active</option>
                    <option value="pending">Pending</option>
                    <option value="resolved">Resolved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
            <div class="form-group">
                <label>Dari Tanggal</label>
                <input type="date" name="date_from" class="form-control">
            </div>
            <div class="form-group">
                <label>Sampai Tanggal</label>
                <input type="date" name="date_to" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary" onclick="this.form.action=this.form.action+'?token='+localStorage.getItem('token')">
                <i class="fas fa-file-csv"></i> Export CSV
            </button>
        </form>
    </div>
</div>