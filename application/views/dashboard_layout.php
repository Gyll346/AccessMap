<?php $this->load->view('components/header', ['title' => $title, 'use_map' => $use_map ?? false, 'use_chart' => $use_chart ?? false]); ?>
<div class="dashboard-wrapper">
    <?php $this->load->view('components/sidebar', ['page' => $page, 'role' => $role]); ?>
    
    <main class="main-content">
        <!-- Navbar -->
        <nav class="dashboard-navbar">
            <div class="left">
                <button class="toggle-sidebar" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="page-title"><?= str_replace('_', ' ', ucfirst($page)) ?></span>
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
                    <div class="avatar"><?= strtoupper(substr($this->session->userdata('name') ?? 'U', 0, 1)) ?></div>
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

<script>
function toggleNotif(e) {
    e.stopPropagation();
    document.getElementById('notifDropdown').classList.toggle('show');
}
document.addEventListener('click', () => document.getElementById('notifDropdown').classList.remove('show'));
</script>
<?php $this->load->view('components/footer'); ?>