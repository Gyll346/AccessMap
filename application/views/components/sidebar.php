<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="<?= site_url('dashboard') ?>" class="logo">
            <i class="fas fa-map-location-dot"></i> AccessMap
        </a>
    </div>
    <nav class="sidebar-menu">
        <div class="menu-label">Menu Utama</div>
        <a href="<?= site_url('dashboard') ?>" class="<?= $page === 'dashboard' ? 'active' : '' ?>">
            <i class="fas fa-chart-pie"></i> Dashboard
        </a>
        <a href="<?= site_url('dashboard/map') ?>" class="<?= $page === 'map' ? 'active' : '' ?>">
            <i class="fas fa-map"></i> Peta Aksesibilitas
        </a>
        <a href="<?= site_url('dashboard/report') ?>" class="<?= $page === 'report' ? 'active' : '' ?>">
            <i class="fas fa-flag"></i> Laporkan
        </a>
        <a href="<?= site_url('dashboard/history') ?>" class="<?= $page === 'history' ? 'active' : '' ?>">
            <i class="fas fa-clock-rotate-left"></i> Riwayat Saya
        </a>
        <a href="<?= site_url('dashboard/settings') ?>" class="<?= $page === 'settings' ? 'active' : '' ?>">
            <i class="fas fa-user-gear"></i> Pengaturan
        </a>

        <?php if ($role === 'admin' || $role === 'superadmin' || $role === 'manager'): ?>
        <div class="menu-label" style="margin-top:1rem;"><?= $role === 'manager' ? 'Manager Menu' : 'Administrator' ?></div>
        <a href="<?= site_url('admin') ?>" class="<?= $page === 'admin_dashboard' ? 'active' : '' ?>">
            <i class="fas fa-gauge-high"></i> <?= $role === 'manager' ? 'Dashboard' : 'Admin Dashboard' ?>
        </a>
        <?php if ($role !== 'manager'): ?>
                <a href="<?= site_url('admin/duplicate-verification') ?>" class="<?= $page === 'duplicate_verification' ? 'active' : '' ?>">
                    <i class="fas fa-robot"></i> Rekomendasi AI
                </a>
        <a href="<?= site_url('admin/manage-reports') ?>" class="<?= $page === 'manage_reports' ? 'active' : '' ?>">
            <i class="fas fa-list-check"></i> Kelola Laporan
        </a>
        <?php endif; ?>
        <a href="<?= site_url('admin/manage-users') ?>" class="<?= $page === 'manage_users' ? 'active' : '' ?>">
            <i class="fas fa-users"></i> Kelola Pengguna
        </a>
        <a href="<?= site_url('admin/statistics') ?>" class="<?= $page === 'statistics' ? 'active' : '' ?>">
            <i class="fas fa-chart-line"></i> Statistik
        </a>
        <a href="<?= site_url('admin/export') ?>" class="<?= $page === 'export_data' ? 'active' : '' ?>">
            <i class="fas fa-download"></i> Export Data
        </a>
        <?php endif; ?>

        <div style="padding: 0 1.25rem; margin-top: 1rem;">
            <a href="<?= site_url('auth/logout') ?>" class="btn btn-outline btn-sm w-full" style="border-color:rgba(255,255,255,0.3);color:rgba(255,255,255,0.8);justify-content:center;">
                <i class="fas fa-right-from-bracket"></i> Keluar
            </a>
        </div>
    </nav>
</aside>

<!-- Overlay for mobile sidebar -->
<div style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);z-index:999;" 
     id="sidebarOverlay" onclick="document.getElementById('sidebar').classList.remove('show');this.style.display='none';"></div>