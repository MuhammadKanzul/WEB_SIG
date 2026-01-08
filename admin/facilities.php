<?php
/**
 * Admin - Manage Facilities
 * CRUD with Interactive Map
 */

require_once __DIR__ . '/../config/config.php';
requireLogin();

$user = [
    'id' => $_SESSION['user_id'],
    'username' => $_SESSION['username'],
    'nama_lengkap' => $_SESSION['nama_lengkap'],
    'role' => $_SESSION['role']
];

// Get categories for dropdown
$categories = fetchAll("SELECT * FROM facility_categories ORDER BY urutan");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Fasilitas - Admin SIG Desa Pengkol</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css">
    <link rel="stylesheet" href="css/admin.css">
</head>

<body>
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <div class="logo-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <div class="logo-text">
                    <span class="logo-title">Admin Panel</span>
                    <span class="logo-subtitle">SIG Desa Pengkol</span>
                </div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="index.php" class="nav-item">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="facilities.php" class="nav-item active">
                <i class="fas fa-map-marker-alt"></i>
                <span>Fasilitas</span>
            </a>
            <a href="roads.php" class="nav-item">
                <i class="fas fa-road"></i>
                <span>Jalan</span>
            </a>
            <a href="areas.php" class="nav-item">
                <i class="fas fa-draw-polygon"></i>
                <span>Area</span>
            </a>
            <a href="profile.php" class="nav-item">
                <i class="fas fa-info-circle"></i>
                <span>Profil Desa</span>
            </a>
            <div class="nav-divider"></div>
            <a href="../index.php" class="nav-item" target="_blank">
                <i class="fas fa-external-link-alt"></i>
                <span>Lihat Peta</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar"><i class="fas fa-user"></i></div>
                <div class="user-details">
                    <span class="user-name"><?= htmlspecialchars($user['nama_lengkap']) ?></span>
                    <span class="user-role"><?= ucfirst($user['role']) ?></span>
                </div>
            </div>
            <a href="logout.php" class="btn-logout" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        <header class="admin-header">
            <button class="sidebar-toggle" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="header-title">
                <h1>Kelola Fasilitas</h1>
                <p>Tambah, edit, atau hapus titik fasilitas</p>
            </div>
            <div class="header-actions">
                <button class="btn btn-primary" onclick="showAddModal()">
                    <i class="fas fa-plus"></i>
                    Tambah Fasilitas
                </button>
            </div>
        </header>

        <div class="admin-content">
            <!-- Alert Container -->
            <div id="alertContainer"></div>

            <!-- Map Panel -->
            <div class="panel">
                <div class="panel-header">
                    <h2 class="panel-title">
                        <i class="fas fa-map"></i>
                        Peta Interaktif
                    </h2>
                    <span class="panel-action">Klik pada peta untuk menambah fasilitas baru</span>
                </div>
                <div class="panel-body no-padding">
                    <div id="map" class="map-editor"></div>
                </div>
            </div>

            <!-- Data Table Panel -->
            <div class="panel">
                <div class="panel-header">
                    <h2 class="panel-title">
                        <i class="fas fa-list"></i>
                        Daftar Fasilitas
                    </h2>
                    <div class="search-box-inline">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Cari fasilitas...">
                    </div>
                </div>
                <div class="panel-body no-padding">
                    <div class="table-container">
                        <table class="table" id="facilitiesTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Fasilitas</th>
                                    <th>Kategori</th>
                                    <th>Alamat</th>
                                    <th>Koordinat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="facilitiesBody">
                                <tr>
                                    <td colspan="6" class="loading">
                                        <div class="spinner"></div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Add/Edit Modal -->
    <div class="modal" id="facilityModal" style="display: none;">
        <div class="modal-overlay" onclick="closeModal()"></div>
        <div class="modal-content" style="max-width: 800px;">
            <div class="modal-header">
                <h2 id="modalTitle">Tambah Fasilitas</h2>
                <button class="modal-close" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="facilityForm">
                <div class="modal-body">
                    <input type="hidden" id="facilityId" name="id">

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="nama">Nama Fasilitas *</label>
                            <input type="text" class="form-input" id="nama" name="nama" required
                                placeholder="Masukkan nama fasilitas">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="kategori_id">Kategori *</label>
                            <select class="form-select" id="kategori_id" name="kategori_id" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" data-color="<?= $cat['warna'] ?>">
                                        <?= htmlspecialchars($cat['nama']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="deskripsi">Deskripsi</label>
                        <textarea class="form-textarea" id="deskripsi" name="deskripsi"
                            placeholder="Deskripsi fasilitas"></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="alamat">Alamat</label>
                        <input type="text" class="form-input" id="alamat" name="alamat" placeholder="Alamat lengkap">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="telepon">Telepon</label>
                            <input type="text" class="form-input" id="telepon" name="telepon"
                                placeholder="Nomor telepon">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="jam_operasional">Jam Operasional</label>
                            <input type="text" class="form-input" id="jam_operasional" name="jam_operasional"
                                placeholder="08:00 - 17:00">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Lokasi (Klik peta atau cari alamat) *</label>
                        <div class="search-box-inline" style="max-width: 100%; margin-bottom: 0.5rem;">
                            <i class="fas fa-search"></i>
                            <input type="text" id="locationSearch" placeholder="Cari lokasi via OpenStreetMap...">
                        </div>
                        <div id="modalMap" class="map-editor-small" style="height: 250px; margin-bottom: 0.5rem;"></div>
                        <div class="coordinate-display">
                            Lat: <span id="displayLat">-</span>, Lng: <span id="displayLng">-</span>
                        </div>
                        <input type="hidden" id="latitude" name="latitude" required>
                        <input type="hidden" id="longitude" name="longitude" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-save"></i>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal" id="deleteModal" style="display: none;">
        <div class="modal-overlay" onclick="closeDeleteModal()"></div>
        <div class="modal-content" style="max-width: 400px;">
            <div class="modal-header">
                <h2>Konfirmasi Hapus</h2>
                <button class="modal-close" onclick="closeDeleteModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus fasilitas "<strong id="deleteName"></strong>"?</p>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-top: 0.5rem;">Tindakan ini tidak dapat
                    dibatalkan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="fas fa-trash"></i>
                    Hapus
                </button>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>
    <script>
        // Configuration
        const CONFIG = {
            apiBase: '../api',
            mapCenter: [-6.5894, 110.6756],
            mapZoom: 15
        };

        // State
        let mainMap, modalMap, modalMarker;
        let facilities = [];
        let markers = {};
        let editingId = null;

        // Initialize
        document.addEventListener('DOMContentLoaded', () => {
            initSidebar();
            initMainMap();
            loadFacilities();
            initSearchFilter();
        });

        // Sidebar toggle
        function initSidebar() {
            document.getElementById('sidebarToggle').addEventListener('click', () => {
                document.getElementById('sidebar').classList.toggle('active');
            });
        }

        // Initialize main map
        function initMainMap() {
            mainMap = L.map('map').setView(CONFIG.mapCenter, CONFIG.mapZoom);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(mainMap);

            // Click to add new facility
            mainMap.on('click', (e) => {
                showAddModal(e.latlng.lat, e.latlng.lng);
            });
        }

        // Load facilities
        async function loadFacilities() {
            try {
                const res = await fetch(`${CONFIG.apiBase}/facilities.php`);
                const data = await res.json();

                if (data.success) {
                    facilities = data.data;
                    renderTable();
                    renderMarkers();
                }
            } catch (error) {
                showAlert('Gagal memuat data: ' + error.message, 'error');
            }
        }

        // Render table
        function renderTable() {
            const tbody = document.getElementById('facilitiesBody');
            const searchValue = document.getElementById('searchInput').value.toLowerCase();

            const filtered = facilities.filter(f =>
                f.nama.toLowerCase().includes(searchValue) ||
                f.kategori_nama.toLowerCase().includes(searchValue) ||
                (f.alamat && f.alamat.toLowerCase().includes(searchValue))
            );

            if (filtered.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="empty-state">Tidak ada data fasilitas</td></tr>';
                return;
            }

            tbody.innerHTML = filtered.map((f, i) => `
                <tr>
                    <td>${i + 1}</td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <span style="width: 8px; height: 8px; background: ${f.warna}; border-radius: 50%;"></span>
                            ${escapeHtml(f.nama)}
                        </div>
                    </td>
                    <td>${escapeHtml(f.kategori_nama)}</td>
                    <td>${escapeHtml(f.alamat || '-')}</td>
                    <td style="font-family: monospace; font-size: 0.75rem;">
                        ${parseFloat(f.latitude).toFixed(6)}, ${parseFloat(f.longitude).toFixed(6)}
                    </td>
                    <td>
                        <div class="table-actions">
                            <button class="btn btn-secondary btn-sm btn-icon" onclick="focusMarker(${f.id})" title="Lihat di peta">
                                <i class="fas fa-map-marker-alt"></i>
                            </button>
                            <button class="btn btn-primary btn-sm btn-icon" onclick="editFacility(${f.id})" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-danger btn-sm btn-icon" onclick="deleteFacility(${f.id}, '${escapeHtml(f.nama)}')" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        // Render markers on map
        function renderMarkers() {
            // Clear existing markers
            Object.values(markers).forEach(m => mainMap.removeLayer(m));
            markers = {};

            facilities.forEach(f => {
                const marker = L.circleMarker([f.latitude, f.longitude], {
                    radius: 8,
                    fillColor: f.warna || '#3388ff',
                    color: '#fff',
                    weight: 2,
                    fillOpacity: 0.8
                }).bindPopup(`
                    <b>${escapeHtml(f.nama)}</b><br>
                    <small>${escapeHtml(f.kategori_nama)}</small><br>
                    ${f.alamat ? `<small>${escapeHtml(f.alamat)}</small>` : ''}
                `).addTo(mainMap);

                markers[f.id] = marker;
            });
        }

        // Focus on marker
        function focusMarker(id) {
            const marker = markers[id];
            if (marker) {
                mainMap.flyTo(marker.getLatLng(), 17);
                marker.openPopup();
            }
        }

        // Show add modal
        function showAddModal(lat = null, lng = null) {
            editingId = null;
            document.getElementById('modalTitle').textContent = 'Tambah Fasilitas';
            document.getElementById('facilityForm').reset();
            document.getElementById('facilityId').value = '';

            if (lat && lng) {
                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;
                document.getElementById('displayLat').textContent = lat.toFixed(6);
                document.getElementById('displayLng').textContent = lng.toFixed(6);
            } else {
                document.getElementById('displayLat').textContent = '-';
                document.getElementById('displayLng').textContent = '-';
            }

            document.getElementById('facilityModal').style.display = 'flex';

            setTimeout(() => {
                initModalMap(lat || CONFIG.mapCenter[0], lng || CONFIG.mapCenter[1], lat !== null);
            }, 100);
        }

        // Edit facility
        function editFacility(id) {
            const facility = facilities.find(f => f.id == id);
            if (!facility) return;

            editingId = id;
            document.getElementById('modalTitle').textContent = 'Edit Fasilitas';
            document.getElementById('facilityId').value = id;
            document.getElementById('nama').value = facility.nama;
            document.getElementById('kategori_id').value = facility.kategori_id;
            document.getElementById('deskripsi').value = facility.deskripsi || '';
            document.getElementById('alamat').value = facility.alamat || '';
            document.getElementById('telepon').value = facility.telepon || '';
            document.getElementById('jam_operasional').value = facility.jam_operasional || '';
            document.getElementById('latitude').value = facility.latitude;
            document.getElementById('longitude').value = facility.longitude;
            document.getElementById('displayLat').textContent = parseFloat(facility.latitude).toFixed(6);
            document.getElementById('displayLng').textContent = parseFloat(facility.longitude).toFixed(6);

            document.getElementById('facilityModal').style.display = 'flex';

            setTimeout(() => {
                initModalMap(facility.latitude, facility.longitude, true);
            }, 100);
        }

        // Initialize modal map
        function initModalMap(lat, lng, hasMarker) {
            if (modalMap) {
                modalMap.remove();
            }

            modalMap = L.map('modalMap').setView([lat, lng], 16);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OSM'
            }).addTo(modalMap);

            if (hasMarker) {
                modalMarker = L.marker([lat, lng], { draggable: true }).addTo(modalMap);
                modalMarker.on('dragend', updateCoordinates);
            }

            modalMap.on('click', (e) => {
                if (modalMarker) {
                    modalMarker.setLatLng(e.latlng);
                } else {
                    modalMarker = L.marker(e.latlng, { draggable: true }).addTo(modalMap);
                    modalMarker.on('dragend', updateCoordinates);
                }
                updateCoordinates();
            });

            // Location search
            document.getElementById('locationSearch').addEventListener('keypress', async (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const query = e.target.value;
                    if (query.length < 3) return;

                    try {
                        const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=1`);
                        const results = await res.json();

                        if (results.length > 0) {
                            const { lat, lon } = results[0];
                            modalMap.flyTo([lat, lon], 17);

                            if (modalMarker) {
                                modalMarker.setLatLng([lat, lon]);
                            } else {
                                modalMarker = L.marker([lat, lon], { draggable: true }).addTo(modalMap);
                                modalMarker.on('dragend', updateCoordinates);
                            }
                            updateCoordinates();
                        } else {
                            showAlert('Lokasi tidak ditemukan', 'warning');
                        }
                    } catch (err) {
                        console.error('Search error:', err);
                    }
                }
            });
        }

        // Update coordinate display
        function updateCoordinates() {
            if (modalMarker) {
                const latlng = modalMarker.getLatLng();
                document.getElementById('latitude').value = latlng.lat;
                document.getElementById('longitude').value = latlng.lng;
                document.getElementById('displayLat').textContent = latlng.lat.toFixed(6);
                document.getElementById('displayLng').textContent = latlng.lng.toFixed(6);
            }
        }

        // Close modal
        function closeModal() {
            document.getElementById('facilityModal').style.display = 'none';
            if (modalMap) {
                modalMap.remove();
                modalMap = null;
            }
            modalMarker = null;
        }

        // Form submission
        document.getElementById('facilityForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = {
                nama: document.getElementById('nama').value,
                kategori_id: document.getElementById('kategori_id').value,
                deskripsi: document.getElementById('deskripsi').value,
                alamat: document.getElementById('alamat').value,
                telepon: document.getElementById('telepon').value,
                jam_operasional: document.getElementById('jam_operasional').value,
                latitude: document.getElementById('latitude').value,
                longitude: document.getElementById('longitude').value
            };

            if (!formData.latitude || !formData.longitude) {
                showAlert('Silakan pilih lokasi pada peta', 'warning');
                return;
            }

            const isEdit = editingId !== null;
            if (isEdit) {
                formData.id = editingId;
            }

            try {
                const res = await fetch(`${CONFIG.apiBase}/facilities.php`, {
                    method: isEdit ? 'PUT' : 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(formData)
                });

                const result = await res.json();

                if (result.success) {
                    showAlert(isEdit ? 'Fasilitas berhasil diperbarui' : 'Fasilitas berhasil ditambahkan', 'success');
                    closeModal();
                    loadFacilities();
                } else {
                    showAlert(result.message || 'Gagal menyimpan data', 'error');
                }
            } catch (error) {
                showAlert('Error: ' + error.message, 'error');
            }
        });

        // Delete facility
        let deleteId = null;
        function deleteFacility(id, name) {
            deleteId = id;
            document.getElementById('deleteName').textContent = name;
            document.getElementById('deleteModal').style.display = 'flex';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
            deleteId = null;
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', async () => {
            if (!deleteId) return;

            try {
                const res = await fetch(`${CONFIG.apiBase}/facilities.php`, {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: deleteId })
                });

                const result = await res.json();

                if (result.success) {
                    showAlert('Fasilitas berhasil dihapus', 'success');
                    closeDeleteModal();
                    loadFacilities();
                } else {
                    showAlert(result.message || 'Gagal menghapus data', 'error');
                }
            } catch (error) {
                showAlert('Error: ' + error.message, 'error');
            }
        });

        // Search filter
        function initSearchFilter() {
            document.getElementById('searchInput').addEventListener('input', renderTable);
        }

        // Show alert
        function showAlert(message, type = 'info') {
            const container = document.getElementById('alertContainer');
            const alert = document.createElement('div');
            alert.className = `alert alert-${type}`;
            alert.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                <span>${message}</span>
            `;
            container.appendChild(alert);

            setTimeout(() => alert.remove(), 5000);
        }

        // Escape HTML
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</body>

</html>