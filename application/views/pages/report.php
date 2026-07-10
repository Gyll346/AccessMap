<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-flag"></i> Laporkan Hambatan Aksesibilitas</h3>
    </div>
    <div class="card-body">
        <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= site_url('dashboard/report') ?>" enctype="multipart/form-data">
            <div class="form-group">
                <label>Judul Laporan *</label>
                <input type="text" name="title" class="form-control" placeholder="Contoh: Guiding block rusak di depan Stasiun" required maxlength="200">
            </div>
            <div class="form-group">
                <label>Kategori *</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Pilih Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Deskripsi *</label>
                <textarea name="description" class="form-control" placeholder="Jelaskan kondisi hambatan secara detail..." required></textarea>
            </div>
            <div class="form-group">
                <label>Lokasi *</label>
                <p class="form-text">Klik pada peta untuk memilih lokasi, atau gunakan tombol deteksi lokasi.</p>
                <div id="reportMap" style="height:300px;border-radius:8px;margin-bottom:0.5rem;"></div>
                <div class="d-flex gap-2 align-center">
                    <input type="hidden" name="lat" id="reportLat" value="<?= set_value('lat') ?>">
                    <input type="hidden" name="lng" id="reportLng" value="<?= set_value('lng') ?>">
                    <input type="text" name="address" class="form-control" placeholder="Alamat (opsional)" style="flex:1;" value="<?= set_value('address') ?>">
                    <button type="button" class="btn btn-outline btn-sm" onclick="detectLocation()">
                        <i class="fas fa-location-dot"></i> Lokasi Saya
                    </button>
                </div>
                <p class="form-text" id="locationStatus">Belum ada lokasi dipilih</p>
            </div>
            <div class="form-group">
                <label>Tingkat Keparahan</label>
                <div class="d-flex gap-2">
                    <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;">
                        <input type="radio" name="severity" value="minor"> Ringan
                    </label>
                    <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;">
                        <input type="radio" name="severity" value="moderate" checked> Sedang
                    </label>
                    <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;">
                        <input type="radio" name="severity" value="severe"> Berat
                    </label>
                    <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;">
                        <input type="radio" name="severity" value="hazardous"> Berbahaya
                    </label>
                </div>
            </div>
            <div class="form-group">
                <label>Upload Foto (Opsional)</label>
                <div class="file-upload" onclick="document.getElementById('photoInput').click()">
                    <i class="fas fa-camera"></i>
                    <p>Klik untuk upload foto (max 5MB, JPG/PNG/WEBP)</p>
                    <input type="file" name="photo" id="photoInput" accept="image/jpeg,image/png,image/webp">
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-full">
                <i class="fas fa-paper-plane"></i> Kirim Laporan
            </button>
        </form>
    </div>
</div>

<script>
let reportMap, reportMarker;

function initReportMap() {
    reportMap = L.map('reportMap').setView([-6.2088, 106.8456], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(reportMap);

    reportMap.on('click', function(e) {
        setLocation(e.latlng.lat, e.latlng.lng);
    });
}

function setLocation(lat, lng) {
    if (reportMarker) reportMarker.setLatLng([lat, lng]);
    else reportMarker = L.marker([lat, lng], {draggable: true}).addTo(reportMap);
    
    document.getElementById('reportLat').value = lat;
    document.getElementById('reportLng').value = lng;
    document.getElementById('locationStatus').textContent = 'Lokasi: ' + lat.toFixed(6) + ', ' + lng.toFixed(6);
    
    reportMarker.on('dragend', function(e) {
        const pos = e.target.getLatLng();
        document.getElementById('reportLat').value = pos.lat;
        document.getElementById('reportLng').value = pos.lng;
        document.getElementById('locationStatus').textContent = 'Lokasi: ' + pos.lat.toFixed(6) + ', ' + pos.lng.toFixed(6);
    });
}

function detectLocation() {
    if (!navigator.geolocation) {
        alert('Geolokasi tidak didukung browser Anda');
        return;
    }
    navigator.geolocation.getCurrentPosition(
        p => {
            setLocation(p.coords.latitude, p.coords.longitude);
            reportMap.setView([p.coords.latitude, p.coords.longitude], 15);
        },
        () => alert('Gagal mendapatkan lokasi. Silakan klik di peta.')
    );
}

initReportMap();
</script>