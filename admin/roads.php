<?php
/**
 * Admin - Manage Roads (Polylines)
 * CRUD with Leaflet.draw
 */

require_once __DIR__ . '/../config/config.php';
requireLogin();

$user = [
    'nama_lengkap' => $_SESSION['nama_lengkap'],
    'role' => $_SESSION['role']
];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Jalan - Admin SIG Desa Pengkol</title>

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
                <div class="logo-icon"><i class="fas fa-map-marked-alt"></i></div>
                <div class="logo-text">
                    <span class="logo-title">Admin Panel</span>
                    <span class="logo-subtitle">SIG Desa Pengkol</span>
                </div>
            </div>
        </div>
        <nav class="sidebar-nav">
            <a href="index.php" class="nav-item"><i class="fas fa-home"></i><span>Dashboard</span></a>
            <a href="facilities.php" class="nav-item"><i class="fas fa-map-marker-alt"></i><span>Fasilitas</span></a>
            <a href="roads.php" class="nav-item active"><i class="fas fa-road"></i><span>Jalan</span></a>
            <a href="areas.php" class="nav-item"><i class="fas fa-draw-polygon"></i><span>Area</span></a>
            <a href="profile.php" class="nav-item"><i class="fas fa-info-circle"></i><span>Profil Desa</span></a>
            <div class="nav-divider"></div>
            <a href="../index.php" class="nav-item" target="_blank"><i class="fas fa-external-link-alt"></i><span>Lihat
                    Peta</span></a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar"><i class="fas fa-user"></i></div>
                <div class="user-details">
                    <span class="user-name"><?= htmlspecialchars($user['nama_lengkap']) ?></span>
                    <span class="user-role"><?= ucfirst($user['role']) ?></span>
                </div>
            </div>
            <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        <header class="admin-header">
            <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
            <div class="header-title">
                <h1>Kelola Jalan</h1>
                <p>Gambar polyline untuk menandai jalan</p>
            </div>
            <div class="header-actions">
                <button class="btn btn-primary" onclick="showAddModal()">
                    <i class="fas fa-plus"></i> Tambah Jalan
                </button>
            </div>
        </header>

        <div class="admin-content">
            <div id="alertContainer"></div>

            <!-- Map Panel -->
            <div class="panel">
                <div class="panel-header">
                    <h2 class="panel-title"><i class="fas fa-map"></i> Peta Jalan</h2>
                    <span class="panel-action">Gunakan toolbar untuk menggambar jalan baru</span>
                </div>
                <div class="panel-body no-padding">
                    <div id="map" class="map-editor"></div>
                </div>
            </div>

            <!-- Table -->
            <div class="panel">
                <div class="panel-header">
                    <h2 class="panel-title"><i class="fas fa-list"></i> Daftar Jalan</h2>
                </div>
                <div class="panel-body no-padding">
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Jalan</th>
                                    <th>Jenis</th>
                                    <th>Panjang</th>
                                    <th>Kondisi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="roadsBody">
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
    <div class="modal" id="roadModal" style="display: none;">
        <div class="modal-overlay" onclick="closeModal()"></div>
        <div class="modal-content" style="max-width: 800px;">
            <div class="modal-header">
                <h2 id="modalTitle">Tambah Jalan</h2>
                <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></button>
            </div>
            <form id="roadForm">
                <div class="modal-body">
                    <input type="hidden" id="roadId">

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Nama Jalan *</label>
                            <input type="text" class="form-input" id="nama" required placeholder="Nama jalan">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Jenis Jalan</label>
                            <select class="form-select" id="jenis">
                                <option value="jalan_desa">Jalan Desa</option>
                                <option value="jalan_kabupaten">Jalan Kabupaten</option>
                                <option value="jalan_provinsi">Jalan Provinsi</option>
                                <option value="gang">Gang</option>
                                <option value="setapak">Jalan Setapak</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Panjang (meter)</label>
                            <input type="number" class="form-input" id="panjang" step="0.01"
                                placeholder="Panjang jalan">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Lebar (meter)</label>
                            <input type="number" class="form-input" id="lebar" step="0.01" placeholder="Lebar jalan">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Kondisi</label>
                            <select class="form-select" id="kondisi">
                                <option value="baik">Baik</option>
                                <option value="sedang">Sedang</option>
                                <option value="rusak_ringan">Rusak Ringan</option>
                                <option value="rusak_berat">Rusak Berat</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Material</label>
                            <select class="form-select" id="material">
                                <option value="aspal">Aspal</option>
                                <option value="beton">Beton</option>
                                <option value="paving">Paving</option>
                                <option value="tanah">Tanah</option>
                                <option value="batu">Batu</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Warna</label>
                        <input type="color" class="form-input" id="warna" value="#3388ff"
                            style="height: 42px; padding: 4px;">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-textarea" id="deskripsi" placeholder="Deskripsi jalan"></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Gambar Jalan (Klik toolbar polyline) *</label>
                        <div id="modalMap" class="map-editor-small" style="height: 300px;"></div>
                        <div class="coordinate-display" id="coordinateCount">Titik: 0</div>
                        <input type="hidden" id="coordinates">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal" id="deleteModal" style="display: none;">
        <div class="modal-overlay" onclick="closeDeleteModal()"></div>
        <div class="modal-content" style="max-width: 400px;">
            <div class="modal-header">
                <h2>Konfirmasi Hapus</h2>
                <button class="modal-close" onclick="closeDeleteModal()"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body">
                <p>Hapus jalan "<strong id="deleteName"></strong>"?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn"><i class="fas fa-trash"></i>
                    Hapus</button>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>
    <script>
        const CONFIG = { apiBase: '../api', mapCenter: [-6.5894, 110.6756], mapZoom: 15 };
        let mainMap, modalMap, drawnItems, modalDrawnItems;
        let roads = [];
        let polylines = {};
        let editingId = null;

        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('sidebarToggle').addEventListener('click', () => {
                document.getElementById('sidebar').classList.toggle('active');
            });
            initMainMap();
            loadRoads();
        });

        function initMainMap() {
            mainMap = L.map('map').setView(CONFIG.mapCenter, CONFIG.mapZoom);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(mainMap);
        }

        async function loadRoads() {
            try {
                const res = await fetch(`${CONFIG.apiBase}/roads.php`);
                const data = await res.json();
                if (data.success) {
                    roads = data.data;
                    renderTable();
                    renderPolylines();
                }
            } catch (e) {
                showAlert('Gagal memuat data', 'error');
            }
        }

        function renderTable() {
            const tbody = document.getElementById('roadsBody');
            if (roads.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="empty-state">Tidak ada data jalan</td></tr>';
                return;
            }
            tbody.innerHTML = roads.map((r, i) => `
                <tr>
                    <td>${i + 1}</td>
                    <td><span style="display:inline-block;width:12px;height:4px;background:${r.warna};margin-right:8px;border-radius:2px;"></span>${r.nama}</td>
                    <td>${formatJenis(r.jenis)}</td>
                    <td>${r.panjang ? r.panjang + ' m' : '-'}</td>
                    <td>${formatKondisi(r.kondisi)}</td>
                    <td>
                        <div class="table-actions">
                            <button class="btn btn-secondary btn-sm btn-icon" onclick="focusRoad(${r.id})" title="Lihat"><i class="fas fa-eye"></i></button>
                            <button class="btn btn-primary btn-sm btn-icon" onclick="editRoad(${r.id})" title="Edit"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-danger btn-sm btn-icon" onclick="deleteRoad(${r.id}, '${r.nama}')" title="Hapus"><i class="fas fa-trash"></i></button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function renderPolylines() {
            Object.values(polylines).forEach(p => mainMap.removeLayer(p));
            polylines = {};
            roads.forEach(r => {
                if (r.coordinates && r.coordinates.length >= 2) {
                    const polyline = L.polyline(r.coordinates, {
                        color: r.warna,
                        weight: 4,
                        opacity: 0.8
                    }).bindPopup(`<b>${r.nama}</b><br>${formatJenis(r.jenis)}`).addTo(mainMap);
                    polylines[r.id] = polyline;
                }
            });
        }

        function focusRoad(id) {
            const polyline = polylines[id];
            if (polyline) {
                mainMap.fitBounds(polyline.getBounds(), { padding: [50, 50] });
                polyline.openPopup();
            }
        }

        function showAddModal() {
            editingId = null;
            document.getElementById('modalTitle').textContent = 'Tambah Jalan';
            document.getElementById('roadForm').reset();
            document.getElementById('roadId').value = '';
            document.getElementById('warna').value = '#3388ff';
            document.getElementById('coordinates').value = '';
            document.getElementById('coordinateCount').textContent = 'Titik: 0';
            document.getElementById('roadModal').style.display = 'flex';
            setTimeout(() => initModalMap(), 100);
        }

        function editRoad(id) {
            const road = roads.find(r => r.id == id);
            if (!road) return;
            editingId = id;
            document.getElementById('modalTitle').textContent = 'Edit Jalan';
            document.getElementById('roadId').value = id;
            document.getElementById('nama').value = road.nama;
            document.getElementById('jenis').value = road.jenis;
            document.getElementById('panjang').value = road.panjang || '';
            document.getElementById('lebar').value = road.lebar || '';
            document.getElementById('kondisi').value = road.kondisi;
            document.getElementById('material').value = road.material;
            document.getElementById('warna').value = road.warna;
            document.getElementById('deskripsi').value = road.deskripsi || '';
            document.getElementById('coordinates').value = JSON.stringify(road.coordinates);
            document.getElementById('coordinateCount').textContent = `Titik: ${road.coordinates ? road.coordinates.length : 0}`;
            document.getElementById('roadModal').style.display = 'flex';
            setTimeout(() => initModalMap(road.coordinates), 100);
        }

        function initModalMap(existingCoords = null) {
            if (modalMap) modalMap.remove();

            modalMap = L.map('modalMap').setView(CONFIG.mapCenter, CONFIG.mapZoom);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(modalMap);

            modalDrawnItems = new L.FeatureGroup();
            modalMap.addLayer(modalDrawnItems);

            if (existingCoords && existingCoords.length >= 2) {
                const polyline = L.polyline(existingCoords, { color: document.getElementById('warna').value });
                modalDrawnItems.addLayer(polyline);
                modalMap.fitBounds(polyline.getBounds(), { padding: [30, 30] });
            }

            const drawControl = new L.Control.Draw({
                edit: { featureGroup: modalDrawnItems },
                draw: {
                    polygon: false,
                    rectangle: false,
                    circle: false,
                    circlemarker: false,
                    marker: false,
                    polyline: { shapeOptions: { color: document.getElementById('warna').value } }
                }
            });
            modalMap.addControl(drawControl);

            modalMap.on(L.Draw.Event.CREATED, (e) => {
                modalDrawnItems.clearLayers();
                modalDrawnItems.addLayer(e.layer);
                updateCoordinates();
            });

            modalMap.on(L.Draw.Event.EDITED, updateCoordinates);
            modalMap.on(L.Draw.Event.DELETED, () => {
                document.getElementById('coordinates').value = '';
                document.getElementById('coordinateCount').textContent = 'Titik: 0';
            });

            document.getElementById('warna').addEventListener('change', (e) => {
                modalDrawnItems.eachLayer(layer => {
                    layer.setStyle({ color: e.target.value });
                });
            });
        }

        function updateCoordinates() {
            let coords = [];
            modalDrawnItems.eachLayer(layer => {
                coords = layer.getLatLngs().map(ll => [ll.lat, ll.lng]);
            });
            document.getElementById('coordinates').value = JSON.stringify(coords);
            document.getElementById('coordinateCount').textContent = `Titik: ${coords.length}`;
        }

        function closeModal() {
            document.getElementById('roadModal').style.display = 'none';
            if (modalMap) { modalMap.remove(); modalMap = null; }
        }

        document.getElementById('roadForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const coords = document.getElementById('coordinates').value;
            if (!coords) {
                showAlert('Gambar jalan terlebih dahulu', 'warning');
                return;
            }

            const formData = {
                nama: document.getElementById('nama').value,
                jenis: document.getElementById('jenis').value,
                panjang: document.getElementById('panjang').value || null,
                lebar: document.getElementById('lebar').value || null,
                kondisi: document.getElementById('kondisi').value,
                material: document.getElementById('material').value,
                warna: document.getElementById('warna').value,
                deskripsi: document.getElementById('deskripsi').value,
                coordinates: JSON.parse(coords)
            };

            if (editingId) formData.id = editingId;

            try {
                const res = await fetch(`${CONFIG.apiBase}/roads.php`, {
                    method: editingId ? 'PUT' : 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(formData)
                });
                const result = await res.json();
                if (result.success) {
                    showAlert(editingId ? 'Jalan diperbarui' : 'Jalan ditambahkan', 'success');
                    closeModal();
                    loadRoads();
                } else {
                    showAlert(result.message, 'error');
                }
            } catch (err) {
                showAlert('Error: ' + err.message, 'error');
            }
        });

        let deleteId = null;
        function deleteRoad(id, name) {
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
                const res = await fetch(`${CONFIG.apiBase}/roads.php`, {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: deleteId })
                });
                const result = await res.json();
                if (result.success) {
                    showAlert('Jalan dihapus', 'success');
                    closeDeleteModal();
                    loadRoads();
                }
            } catch (err) {
                showAlert('Error', 'error');
            }
        });

        function formatJenis(j) {
            const m = { jalan_desa: 'Jalan Desa', jalan_kabupaten: 'Jalan Kabupaten', jalan_provinsi: 'Jalan Provinsi', gang: 'Gang', setapak: 'Setapak' };
            return m[j] || j;
        }
        function formatKondisi(k) {
            const m = { baik: 'Baik', sedang: 'Sedang', rusak_ringan: 'Rusak Ringan', rusak_berat: 'Rusak Berat' };
            return m[k] || k;
        }
        function showAlert(msg, type) {
            const c = document.getElementById('alertContainer');
            const a = document.createElement('div');
            a.className = `alert alert-${type}`;
            a.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i><span>${msg}</span>`;
            c.appendChild(a);
            setTimeout(() => a.remove(), 4000);
        }
    </script>
</body>

</html>