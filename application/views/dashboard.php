<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />
    <link rel="stylesheet" href="<?= base_url('assets/css/accessmap.css') ?>">
</head>
<body>
    <div class="dashboard-wrapper">
        <!-- Sidebar -->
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

                <?php if (in_array($this->session->userdata('role'), ['admin', 'superadmin'])): ?>
                <div class="menu-label" style="margin-top:1rem;">Administrator</div>
                <a href="<?= site_url('admin') ?>" class="<?= $page === 'admin_dashboard' ? 'active' : '' ?>">
                    <i class="fas fa-gauge-high"></i> Admin Dashboard
                </a>
                <a href="<?= site_url('admin/duplicate-verification') ?>" class="<?= $page === 'duplicate_verification' ? 'active' : '' ?>">
                    <i class="fas fa-code-branch"></i> Verifikasi Duplikasi
                </a>
                <a href="<?= site_url('admin/manage-reports') ?>" class="<?= $page === 'manage_reports' ? 'active' : '' ?>">
                    <i class="fas fa-list-check"></i> Kelola Laporan
                </a>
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
                    <a href="<?= site_url('logout') ?>" class="btn btn-outline btn-sm w-full" style="border-color:rgba(255,255,255,0.3);color:rgba(255,255,255,0.8);justify-content:center;">
                        <i class="fas fa-right-from-bracket"></i> Keluar
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Navbar -->
            <nav class="dashboard-navbar">
                <div class="left">
                    <button class="toggle-sidebar" onclick="document.getElementById('sidebar').classList.toggle('show')">
                        <i class="fas fa-bars"></i>
                    </button>
                    <span class="page-title" id="pageTitle">Dashboard</span>
                </div>
                <div class="right">
                    <div style="position:relative;">
                        <button class="nav-notification" onclick="toggleNotif(event)">
                            <i class="fas fa-bell"></i>
                            <span class="badge" id="notifCount">0</span>
                        </button>
                        <div class="notif-dropdown" id="notifDropdown"></div>
                    </div>
                    <div class="nav-user" onclick="window.location.href='<?= site_url('dashboard/settings') ?>'">
                        <div class="avatar">
                            <?= strtoupper(substr($this->session->userdata('name') ?? 'U', 0, 1)) ?>
                        </div>
                        <span style="font-size:0.9rem;"><?= htmlspecialchars($this->session->userdata('name') ?? 'User') ?></span>
                    </div>
                </div>
            </nav>

            <!-- Content Area -->
            <div class="content">
                <?php $this->load->view('pages/' . $page); ?>
            </div>
        </main>
    </div>

    <!-- Overlay for mobile sidebar -->
    <div style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);z-index:999;" 
         id="sidebarOverlay" onclick="document.getElementById('sidebar').classList.remove('show');this.style.display='none';"></div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <script>
    // Set page title
    document.getElementById('pageTitle').textContent = '<?= str_replace('_', ' ', ucfirst($page)) ?>';

    // Toggle notifications
    function toggleNotif(e) {
        e.stopPropagation();
        const d = document.getElementById('notifDropdown');
        d.classList.toggle('show');
    }
    document.addEventListener('click', () => document.getElementById('notifDropdown').classList.remove('show'));
    </script>
</body>
</html>