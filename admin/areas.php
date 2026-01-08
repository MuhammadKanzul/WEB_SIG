<?php
/**
 * Admin - Manage Areas (Polygons)
 */
require_once __DIR__ . '/../config/config.php';
requireLogin();
$user = ['nama_lengkap' => $_SESSION['nama_lengkap'], 'role' => $_SESSION['role']];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Area - Admin SIG</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css">
    <link rel="stylesheet" href="css/admin.css">
</head>

<body>
    <aside class="admin-sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <div class="logo-icon"><i class="fas fa-map-marked-alt"></i></div>
                <div class="logo-text"><span class="logo-title">Admin Panel</span></div>
            </div>
        </div>
        <nav class="sidebar-nav">
            <a href="index.php" class="nav-item"><i class="fas fa-home"></i><span>Dashboard</span></a>
            <a href="facilities.php" class="nav-item"><i class="fas fa-map-marker-alt"></i><span>Fasilitas</span></a>
            <a href="roads.php" class="nav-item"><i class="fas fa-road"></i><span>Jalan</span></a>
            <a href="areas.php" class="nav-item active"><i class="fas fa-draw-polygon"></i><span>Area</span></a>
            <a href="profile.php" class="nav-item"><i class="fas fa-info-circle"></i><span>Profil</span></a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar"><i class="fas fa-user"></i></div><span
                    class="user-name"><?= htmlspecialchars($user['nama_lengkap']) ?></span>
            </div><a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </aside>
    <main class="admin-main">
        <header class="admin-header">
            <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
            <div class="header-title">
                <h1>Kelola Area</h1>
            </div>
            <button class="btn btn-primary" onclick="showAddModal()"><i class="fas fa-plus"></i> Tambah</button>
        </header>
        <div class="admin-content">
            <div id="alertContainer"></div>
            <div class="panel">
                <div class="panel-header">
                    <h2 class="panel-title"><i class="fas fa-map"></i> Peta</h2>
                </div>
                <div class="panel-body no-padding">
                    <div id="map" class="map-editor"></div>
                </div>
            </div>
            <div class="panel">
                <div class="panel-header">
                    <h2 class="panel-title"><i class="fas fa-list"></i> Daftar Area</h2>
                </div>
                <div class="panel-body no-padding">
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Jenis</th>
                                    <th>Luas</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="areasBody">
                                <tr>
                                    <td colspan="5" class="loading">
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
    <div class="modal" id="areaModal" style="display:none;">
        <div class="modal-overlay" onclick="closeModal()"></div>
        <div class="modal-content" style="max-width:800px;">
            <div class="modal-header">
                <h2 id="modalTitle">Tambah Area</h2><button class="modal-close" onclick="closeModal()"><i
                        class="fas fa-times"></i></button>
            </div>
            <form id="areaForm">
                <div class="modal-body"><input type="hidden" id="areaId">
                    <div class="form-row">
                        <div class="form-group"><label class="form-label">Nama *</label><input type="text"
                                class="form-input" id="nama" required></div>
                        <div class="form-group"><label class="form-label">Jenis</label><select class="form-select"
                                id="jenis">
                                <option value="batas_desa">Batas Desa</option>
                                <option value="batas_dusun">Batas Dusun</option>
                                <option value="pemukiman">Pemukiman</option>
                                <option value="persawahan">Persawahan</option>
                                <option value="lainnya">Lainnya</option>
                            </select></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label class="form-label">Warna</label><input type="color"
                                class="form-input" id="warna" value="#3388ff" style="height:42px;"></div>
                        <div class="form-group"><label class="form-label">Opacity</label><input type="number"
                                class="form-input" id="opacity" value="0.3" min="0" max="1" step="0.1"></div>
                    </div>
                    <div class="form-group"><label class="form-label">Deskripsi</label><textarea class="form-textarea"
                            id="deskripsi"></textarea></div>
                    <div class="form-group"><label class="form-label">Gambar Polygon *</label>
                        <div id="modalMap" style="height:280px;border-radius:8px;"></div><input type="hidden"
                            id="coordinates">
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary"
                        onclick="closeModal()">Batal</button><button type="submit"
                        class="btn btn-primary">Simpan</button></div>
            </form>
        </div>
    </div>
    <div class="modal" id="deleteModal" style="display:none;">
        <div class="modal-overlay" onclick="closeDeleteModal()"></div>
        <div class="modal-content" style="max-width:400px;">
            <div class="modal-header">
                <h2>Hapus?</h2>
            </div>
            <div class="modal-body">
                <p>Hapus "<strong id="deleteName"></strong>"?</p>
            </div>
            <div class="modal-footer"><button class="btn btn-secondary"
                    onclick="closeDeleteModal()">Batal</button><button class="btn btn-danger"
                    id="confirmDeleteBtn">Hapus</button></div>
        </div>
    </div>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>
    <script>
        const API = '../api', CENTER = [-6.5894, 110.6756]; let mainMap, modalMap, modalDrawn, areas = [], polys = {}, editId = null;
        document.addEventListener('DOMContentLoaded', () => { document.getElementById('sidebarToggle').onclick = () => document.getElementById('sidebar').classList.toggle('active'); initMap(); loadData(); });
        function initMap() { mainMap = L.map('map').setView(CENTER, 14); L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(mainMap); }
        async function loadData() { const r = await fetch(API + '/areas.php'), d = await r.json(); if (d.success) { areas = d.data; renderTable(); renderPolys(); } }
        function renderTable() { const t = document.getElementById('areasBody'); t.innerHTML = areas.length ? areas.map((a, i) => `<tr><td>${i + 1}</td><td>${a.nama}</td><td>${a.jenis}</td><td>${a.luas || '-'}</td><td><div class="table-actions"><button class="btn btn-sm btn-icon btn-secondary" onclick="focus(${a.id})"><i class="fas fa-eye"></i></button><button class="btn btn-sm btn-icon btn-primary" onclick="edit(${a.id})"><i class="fas fa-edit"></i></button><button class="btn btn-sm btn-icon btn-danger" onclick="del(${a.id},'${a.nama}')"><i class="fas fa-trash"></i></button></div></td></tr>`).join('') : '<tr><td colspan="5">Tidak ada data</td></tr>'; }
        function renderPolys() { Object.values(polys).forEach(p => mainMap.removeLayer(p)); polys = {}; areas.forEach(a => { if (a.coordinates?.length >= 3) { const p = L.polygon(a.coordinates, { color: a.warna, fillOpacity: a.opacity || 0.3 }).bindPopup(a.nama).addTo(mainMap); polys[a.id] = p; } }); }
        function focus(id) { const p = polys[id]; if (p) { mainMap.fitBounds(p.getBounds()); p.openPopup(); } }
        function showAddModal() { editId = null; document.getElementById('modalTitle').textContent = 'Tambah'; document.getElementById('areaForm').reset(); document.getElementById('warna').value = '#3388ff'; document.getElementById('opacity').value = '0.3'; document.getElementById('coordinates').value = ''; document.getElementById('areaModal').style.display = 'flex'; setTimeout(initModalMap, 100); }
        function edit(id) { const a = areas.find(x => x.id == id); if (!a) return; editId = id; document.getElementById('modalTitle').textContent = 'Edit'; document.getElementById('areaId').value = id; document.getElementById('nama').value = a.nama; document.getElementById('jenis').value = a.jenis; document.getElementById('warna').value = a.warna; document.getElementById('opacity').value = a.opacity || 0.3; document.getElementById('deskripsi').value = a.deskripsi || ''; document.getElementById('coordinates').value = JSON.stringify(a.coordinates); document.getElementById('areaModal').style.display = 'flex'; setTimeout(() => initModalMap(a.coordinates), 100); }
        function initModalMap(coords = null) { if (modalMap) modalMap.remove(); modalMap = L.map('modalMap').setView(CENTER, 14); L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(modalMap); modalDrawn = new L.FeatureGroup(); modalMap.addLayer(modalDrawn); if (coords?.length >= 3) { const p = L.polygon(coords, { color: document.getElementById('warna').value }); modalDrawn.addLayer(p); modalMap.fitBounds(p.getBounds()); } const dc = new L.Control.Draw({ edit: { featureGroup: modalDrawn }, draw: { polyline: false, rectangle: true, circle: false, circlemarker: false, marker: false, polygon: { shapeOptions: { color: document.getElementById('warna').value } } } }); modalMap.addControl(dc); modalMap.on(L.Draw.Event.CREATED, e => { modalDrawn.clearLayers(); modalDrawn.addLayer(e.layer); updateCoords(); }); modalMap.on(L.Draw.Event.EDITED, updateCoords); }
        function updateCoords() { let c = []; modalDrawn.eachLayer(l => { c = l.getLatLngs()[0].map(ll => [ll.lat, ll.lng]); }); document.getElementById('coordinates').value = JSON.stringify(c); }
        function closeModal() { document.getElementById('areaModal').style.display = 'none'; if (modalMap) { modalMap.remove(); modalMap = null; } }
        document.getElementById('areaForm').onsubmit = async e => { e.preventDefault(); const c = document.getElementById('coordinates').value; if (!c) { alert('Gambar area dulu'); return; } const d = { nama: document.getElementById('nama').value, jenis: document.getElementById('jenis').value, warna: document.getElementById('warna').value, opacity: parseFloat(document.getElementById('opacity').value), deskripsi: document.getElementById('deskripsi').value, coordinates: JSON.parse(c) }; if (editId) d.id = editId; const r = await fetch(API + '/areas.php', { method: editId ? 'PUT' : 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(d) }), res = await r.json(); if (res.success) { closeModal(); loadData(); } else alert(res.message); };
        let delId; function del(id, n) { delId = id; document.getElementById('deleteName').textContent = n; document.getElementById('deleteModal').style.display = 'flex'; } function closeDeleteModal() { document.getElementById('deleteModal').style.display = 'none'; } document.getElementById('confirmDeleteBtn').onclick = async () => { await fetch(API + '/areas.php', { method: 'DELETE', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id: delId }) }); closeDeleteModal(); loadData(); };
    </script>
</body>

</html>