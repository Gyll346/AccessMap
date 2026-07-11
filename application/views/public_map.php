<?php $this->load->view('components/header', ['title' => $title, 'use_map' => true]); ?>
<div class="landing-page" style="padding-top:0;">
    <nav class="landing-nav">
        <a href="<?= site_url() ?>" class="logo">
            <i class="fas fa-map-location-dot"></i> AccessMap
        </a>
        <div class="nav-links">
            <a href="<?= site_url() ?>">Beranda</a>
            <a href="<?= site_url('pages/about') ?>">Tentang Kami</a>
            <a href="<?= site_url('pages/contact') ?>">Kontak</a>
            <a href="<?= site_url('login') ?>" class="btn btn-primary btn-sm" style="justify-content:center;text-align:center;">Masuk</a>
            <a href="<?= site_url('register') ?>" class="btn btn-secondary btn-sm" style="justify-content:center;text-align:center;">Daftar</a>
        </div>
    </nav>

    <section class="hero" style="padding:3rem 2rem 2rem;">
        <div class="hero-content">
            <i class="fas fa-map" style="font-size:2.5rem;margin-bottom:1rem;opacity:0.9;"></i>
            <h1>Peta Aksesibilitas</h1>
            <p>Lihat kondisi aksesibilitas di ruang publik secara real-time</p>
        </div>
    </section>
</div>

<div class="filter-panel">
    <select class="form-control" id="filterCategory">
        <option value="">Semua Kategori</option>
        <?php foreach ($categories as $cat): ?>
        <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
        <?php endforeach; ?>
    </select>
    <select class="form-control" id="filterStatus">
        <option value="active">Aktif</option>
        <option value="">Semua Status</option>
        <option value="investigating">Investigasi</option>
        <option value="resolved">Selesai</option>
    </select>
    <button class="btn btn-primary btn-sm" onclick="applyFilters()"><i class="fas fa-filter"></i> Terapkan</button>
    <button class="btn btn-outline btn-sm" onclick="resetFilters()"><i class="fas fa-undo"></i> Reset</button>
</div>
<div class="map-container" style="height:calc(100vh);">
    <div id="accessMap" style="width:100%;height:100%;"></div>
</div>

<script>
let map, markers;

function initMap() {
    map = L.map('accessMap').setView([-6.2088, 106.8456], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    markers = L.markerClusterGroup({
        maxClusterRadius: 50,
        spiderfyOnMaxZoom: true,
        showCoverageOnHover: false,
        zoomToBoundsOnClick: true
    });
    map.addLayer(markers);

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(p => {
            L.marker([p.coords.latitude, p.coords.longitude], {
                icon: L.divIcon({className: 'user-location', html: '<i class="fas fa-circle" style="color:#3182CE;font-size:1rem;"></i>', iconSize: [20, 20]})
            }).addTo(map).bindPopup('<b>Lokasi Saya</b>');
            map.setView([p.coords.latitude, p.coords.longitude], 13);
        });
    }

    loadReports();
}

const categoryColors = {
    <?php foreach ($categories as $cat): ?>"<?= $cat['id'] ?>": "<?= $cat['color'] ?>",<?php endforeach; ?>
};

function loadReports() {
    const cat = document.getElementById('filterCategory').value;
    const status = document.getElementById('filterStatus').value;
    let url = '<?= base_url('api/reports') ?>?limit=200';
    if (cat) url += '&category_id=' + cat;
    if (status) url += '&status=' + status;

    fetch(url)
        .then(r => r.json())
        .then(data => {
            markers.clearLayers();
            if (!data.success || !data.data.data) return;

            data.data.data.forEach(r => {
                const color = categoryColors[r.category_id] || '#718096';
                const icon = L.divIcon({
                    html: `<div style="background:${color};width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:0.9rem;border:3px solid white;box-shadow:0 2px 5px rgba(0,0,0,0.3);"><i class="fas ${r.category_icon || 'fa-circle-exclamation'}"></i></div>`,
                    className: '',
                    iconSize: [32, 32],
                    iconAnchor: [16, 16]
                });

                const m = L.marker([r.latitude, r.longitude], {icon});
                m.bindPopup(`
                    <div style="font-family:'Inter',sans-serif;min-width:200px;">
                        <div style="font-weight:600;margin-bottom:0.25rem;">${r.title}</div>
                        <div style="font-size:0.85rem;color:#718096;margin-bottom:0.5rem;">
                            <span style="display:inline-block;background:${color}20;color:${color};padding:0.1rem 0.5rem;border-radius:4px;font-size:0.75rem;">${r.category_name}</span>
                            <span style="margin-left:0.5rem;">• ${r.status}</span>
                        </div>
                        <p style="font-size:0.85rem;margin-bottom:0.5rem;">${r.description ? r.description.substring(0, 100) + '...' : ''}</p>
                        <a href="<?= site_url('login') ?>" style="color:#2B6CB0;font-size:0.85rem;text-decoration:none;">Login untuk detail →</a>
                    </div>
                `, {maxWidth: 300});
                markers.addLayer(m);
            });
        })
        .catch(console.error);
}

function applyFilters() { loadReports(); }
function resetFilters() {
    document.getElementById('filterCategory').value = '';
    document.getElementById('filterStatus').value = 'active';
    loadReports();
}

initMap();
</script>

<footer class="footer">
    <p>&copy; <?= date('Y') ?> AccessMap - Peta Menuju Aksesibilitas yang Setara</p>
    <p style="margin-top:0.5rem;font-size:0.85rem;opacity:0.7;">
        <a href="<?= site_url() ?>" style="color:inherit;">Beranda</a> &middot;
        <a href="<?= site_url('pages/about') ?>" style="color:inherit;">Tentang Kami</a> &middot;
        <a href="<?= site_url('pages/contact') ?>" style="color:inherit;">Kontak</a> &middot;
        <a href="#" style="color:inherit;">Kebijakan Privasi</a>
    </p>
</footer>
<?php $this->load->view('components/footer'); ?>