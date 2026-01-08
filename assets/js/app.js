/**
 * SIG Desa Pengkol - Main Application JavaScript
 * Leaflet.js Map with Interactive Features
 */

// =====================================================
// Configuration
// =====================================================
const CONFIG = {
    apiBase: 'api',
    mapCenter: [-6.58800, 110.67777], // Kelurahan Pengkol, Kec. Jepara (OpenStreetMap)
    mapZoom: 15,
    minZoom: 10,
    maxZoom: 19
};

// =====================================================
// State Management
// =====================================================
const state = {
    map: null,
    layers: {
        facilities: null,
        roads: null,
        areas: null,
        boundary: null
    },
    markers: new Map(),
    categories: [],
    facilities: [],
    roads: [],
    areas: [],
    profile: null,
    activeFilters: new Set(),
    layerVisibility: {
        facilities: true,
        roads: true,
        areas: true,
        boundary: true
    },
    currentBaseLayer: 'osm'
};

// =====================================================
// Base Layers
// =====================================================
const baseLayers = {
    osm: L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
    }),
    satellite: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution: '&copy; Esri, Maxar, Earthstar Geographics',
        maxZoom: 19
    }),
    terrain: L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenTopoMap contributors',
        maxZoom: 17
    }),
    dark: L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; CartoDB',
        maxZoom: 19
    })
};

// =====================================================
// Icon Definitions
// =====================================================
const categoryIcons = {
    'building': 'fa-building',
    'graduation-cap': 'fa-graduation-cap',
    'hospital': 'fa-hospital',
    'mosque': 'fa-mosque',
    'store': 'fa-store',
    'futbol': 'fa-futbol',
    'camera': 'fa-camera',
    'seedling': 'fa-seedling',
    'industry': 'fa-industry',
    'map-marker': 'fa-map-marker-alt'
};

// =====================================================
// Initialize Application
// =====================================================
document.addEventListener('DOMContentLoaded', () => {
    initMap();
    loadData();
    initEventListeners();
    initScrollHeader();
});

// =====================================================
// Map Initialization
// =====================================================
function initMap() {
    // Create map instance
    state.map = L.map('map', {
        center: CONFIG.mapCenter,
        zoom: CONFIG.mapZoom,
        minZoom: CONFIG.minZoom,
        maxZoom: CONFIG.maxZoom,
        zoomControl: true,
        fullscreenControl: true
    });

    // Add default base layer
    baseLayers.osm.addTo(state.map);

    // Initialize layer groups
    state.layers.areas = L.layerGroup().addTo(state.map);
    state.layers.boundary = L.layerGroup().addTo(state.map);
    state.layers.roads = L.layerGroup().addTo(state.map);
    state.layers.facilities = L.markerClusterGroup({
        maxClusterRadius: 50,
        spiderfyOnMaxZoom: true,
        showCoverageOnHover: false,
        zoomToBoundsOnClick: true,
        iconCreateFunction: function (cluster) {
            const count = cluster.getChildCount();
            let size = 'small';
            if (count > 10) size = 'medium';
            if (count > 50) size = 'large';

            return L.divIcon({
                html: `<div>${count}</div>`,
                className: `marker-cluster marker-cluster-${size}`,
                iconSize: L.point(40, 40)
            });
        }
    }).addTo(state.map);

    // Add scale control
    L.control.scale({
        metric: true,
        imperial: false,
        position: 'bottomright'
    }).addTo(state.map);

    console.log('Map initialized successfully');
}

// =====================================================
// Data Loading
// =====================================================
async function loadData() {
    try {
        showLoading();

        // Load all data in parallel
        const [categoriesRes, facilitiesRes, roadsRes, areasRes, profileRes, statsRes] = await Promise.all([
            fetch(`${CONFIG.apiBase}/categories.php`),
            fetch(`${CONFIG.apiBase}/facilities.php`),
            fetch(`${CONFIG.apiBase}/roads.php`),
            fetch(`${CONFIG.apiBase}/areas.php`),
            fetch(`${CONFIG.apiBase}/profile.php`),
            fetch(`${CONFIG.apiBase}/statistics.php`)
        ]);

        const categories = await categoriesRes.json();
        const facilities = await facilitiesRes.json();
        const roads = await roadsRes.json();
        const areas = await areasRes.json();
        const profile = await profileRes.json();
        const stats = await statsRes.json();

        if (categories.success) {
            state.categories = categories.data;
            // Initialize all categories as active
            state.categories.forEach(cat => state.activeFilters.add(cat.id));
            renderLegend();
        }

        if (facilities.success) {
            state.facilities = facilities.data;
            renderFacilities();
        }

        if (roads.success) {
            state.roads = roads.data;
            renderRoads();
        }

        if (areas.success) {
            state.areas = areas.data;
            renderAreas();
        }

        if (profile.success) {
            state.profile = profile.data;
            renderVillageInfo();
        }

        if (stats.success) {
            renderStatistics(stats.data);
        }

        hideLoading();
        showToast('Data berhasil dimuat', 'success');

    } catch (error) {
        console.error('Error loading data:', error);
        hideLoading();
        showToast('Gagal memuat data. Silakan refresh halaman.', 'error');
    }
}

// =====================================================
// Render Functions
// =====================================================

// Render Facilities on Map
function renderFacilities() {
    state.layers.facilities.clearLayers();

    state.facilities.forEach(facility => {
        if (!state.activeFilters.has(parseInt(facility.kategori_id))) {
            return;
        }

        const marker = createMarker(facility);
        state.markers.set(facility.id, marker);
        state.layers.facilities.addLayer(marker);
    });
}

// Create Custom Marker
function createMarker(facility) {
    const iconClass = categoryIcons[facility.icon] || 'fa-map-marker-alt';
    const color = facility.warna || '#3388ff';

    const markerIcon = L.divIcon({
        className: 'custom-marker-wrapper',
        html: `
            <div class="custom-marker" style="background-color: ${color};">
                <i class="fas ${iconClass}"></i>
            </div>
        `,
        iconSize: [36, 42],
        iconAnchor: [18, 42],
        popupAnchor: [0, -42]
    });

    const marker = L.marker([facility.latitude, facility.longitude], {
        icon: markerIcon,
        title: facility.nama
    });

    // Bind popup
    marker.bindPopup(() => createPopupContent(facility), {
        maxWidth: 320,
        minWidth: 280,
        className: 'custom-popup'
    });

    return marker;
}

// Create Popup Content
function createPopupContent(facility) {
    const iconClass = categoryIcons[facility.icon] || 'fa-map-marker-alt';
    const color = facility.warna || '#3388ff';

    let content = `
        <div class="popup-content">
            <div class="popup-header">
                <div class="popup-icon" style="background-color: ${color}20; color: ${color};">
                    <i class="fas ${iconClass}"></i>
                </div>
                <div>
                    <div class="popup-title">${escapeHtml(facility.nama)}</div>
                    <div class="popup-category">
                        <i class="fas fa-tag"></i>
                        ${escapeHtml(facility.kategori_nama)}
                    </div>
                </div>
            </div>
            <div class="popup-body">
    `;

    if (facility.deskripsi) {
        content += `
            <div class="popup-info-row">
                <i class="fas fa-info-circle"></i>
                <span>${escapeHtml(facility.deskripsi)}</span>
            </div>
        `;
    }

    if (facility.alamat) {
        content += `
            <div class="popup-info-row">
                <i class="fas fa-map-marker-alt"></i>
                <span>${escapeHtml(facility.alamat)}</span>
            </div>
        `;
    }

    if (facility.telepon) {
        content += `
            <div class="popup-info-row">
                <i class="fas fa-phone"></i>
                <span>${escapeHtml(facility.telepon)}</span>
            </div>
        `;
    }

    if (facility.jam_operasional) {
        content += `
            <div class="popup-info-row">
                <i class="fas fa-clock"></i>
                <span>${escapeHtml(facility.jam_operasional)}</span>
            </div>
        `;
    }

    content += `
            </div>
            <div class="popup-actions">
                <button class="popup-btn popup-btn-primary" onclick="getDirections(${facility.latitude}, ${facility.longitude})">
                    <i class="fas fa-directions"></i>
                    Rute
                </button>
                <button class="popup-btn popup-btn-secondary" onclick="shareLocation(${facility.latitude}, ${facility.longitude}, '${escapeHtml(facility.nama)}')">
                    <i class="fas fa-share-alt"></i>
                    Bagikan
                </button>
            </div>
        </div>
    `;

    return content;
}

// Render Roads on Map
function renderRoads() {
    state.layers.roads.clearLayers();

    state.roads.forEach(road => {
        if (!road.coordinates || road.coordinates.length < 2) return;

        const polyline = L.polyline(road.coordinates, {
            color: road.warna || '#3388ff',
            weight: getLineWeight(road.jenis),
            opacity: 0.8,
            dashArray: road.jenis === 'gang' || road.jenis === 'setapak' ? '5, 10' : null
        });

        polyline.bindPopup(`
            <div class="popup-content">
                <div class="popup-header">
                    <div class="popup-icon" style="background-color: ${road.warna}20; color: ${road.warna};">
                        <i class="fas fa-road"></i>
                    </div>
                    <div>
                        <div class="popup-title">${escapeHtml(road.nama)}</div>
                        <div class="popup-category">
                            <i class="fas fa-tag"></i>
                            ${formatRoadType(road.jenis)}
                        </div>
                    </div>
                </div>
                <div class="popup-body">
                    ${road.panjang ? `<div class="popup-info-row"><i class="fas fa-ruler"></i><span>Panjang: ${road.panjang} m</span></div>` : ''}
                    ${road.lebar ? `<div class="popup-info-row"><i class="fas fa-arrows-alt-h"></i><span>Lebar: ${road.lebar} m</span></div>` : ''}
                    ${road.kondisi ? `<div class="popup-info-row"><i class="fas fa-clipboard-check"></i><span>Kondisi: ${formatCondition(road.kondisi)}</span></div>` : ''}
                    ${road.material ? `<div class="popup-info-row"><i class="fas fa-layer-group"></i><span>Material: ${road.material}</span></div>` : ''}
                    ${road.deskripsi ? `<div class="popup-info-row"><i class="fas fa-info-circle"></i><span>${escapeHtml(road.deskripsi)}</span></div>` : ''}
                </div>
            </div>
        `, { maxWidth: 300 });

        state.layers.roads.addLayer(polyline);
    });
}

// Render Areas on Map
function renderAreas() {
    state.layers.areas.clearLayers();
    state.layers.boundary.clearLayers();

    state.areas.forEach(area => {
        if (!area.coordinates || area.coordinates.length < 3) return;

        const polygon = L.polygon(area.coordinates, {
            color: area.warna || '#3388ff',
            fillColor: area.warna || '#3388ff',
            fillOpacity: area.opacity || 0.3,
            weight: area.jenis === 'batas_desa' ? 3 : 2
        });

        polygon.bindPopup(`
            <div class="popup-content">
                <div class="popup-header">
                    <div class="popup-icon" style="background-color: ${area.warna}20; color: ${area.warna};">
                        <i class="fas fa-draw-polygon"></i>
                    </div>
                    <div>
                        <div class="popup-title">${escapeHtml(area.nama)}</div>
                        <div class="popup-category">
                            <i class="fas fa-tag"></i>
                            ${formatAreaType(area.jenis)}
                        </div>
                    </div>
                </div>
                <div class="popup-body">
                    ${area.luas ? `<div class="popup-info-row"><i class="fas fa-expand"></i><span>Luas: ${formatNumber(area.luas)} m²</span></div>` : ''}
                    ${area.deskripsi ? `<div class="popup-info-row"><i class="fas fa-info-circle"></i><span>${escapeHtml(area.deskripsi)}</span></div>` : ''}
                </div>
            </div>
        `, { maxWidth: 300 });

        // Add to appropriate layer
        if (area.jenis === 'batas_desa') {
            state.layers.boundary.addLayer(polygon);
        } else {
            state.layers.areas.addLayer(polygon);
        }
    });
}

// Render Legend
function renderLegend() {
    const legendList = document.getElementById('legendList');
    if (!legendList) return;

    legendList.innerHTML = state.categories.map(cat => {
        const iconClass = categoryIcons[cat.icon] || 'fa-map-marker-alt';
        const isActive = state.activeFilters.has(cat.id);
        const count = state.facilities.filter(f => parseInt(f.kategori_id) === cat.id).length;

        return `
            <li class="legend-item ${isActive ? '' : 'inactive'}" data-category="${cat.id}">
                <div class="legend-info">
                    <div class="legend-icon" style="background-color: ${cat.warna}20; color: ${cat.warna};">
                        <i class="fas ${iconClass}"></i>
                    </div>
                    <span class="legend-text">${escapeHtml(cat.nama)}</span>
                </div>
                <span class="legend-count">${count}</span>
            </li>
        `;
    }).join('');

    // Add click handlers
    legendList.querySelectorAll('.legend-item').forEach(item => {
        item.addEventListener('click', () => {
            const categoryId = parseInt(item.dataset.category);
            toggleCategory(categoryId);
        });
    });
}

// Render Village Info
function renderVillageInfo() {
    if (!state.profile) return;

    const villageName = document.getElementById('villageName');
    const villageLocation = document.getElementById('villageLocation');
    const popMale = document.getElementById('popMale');
    const popFemale = document.getElementById('popFemale');
    const popTotal = document.getElementById('popTotal');

    if (villageName) villageName.textContent = `Desa ${state.profile.nama_desa}`;
    if (villageLocation) villageLocation.textContent = `${state.profile.kecamatan}, ${state.profile.kabupaten}`;
    if (popMale) popMale.textContent = formatNumber(state.profile.jumlah_penduduk_laki);
    if (popFemale) popFemale.textContent = formatNumber(state.profile.jumlah_penduduk_perempuan);
    if (popTotal) popTotal.textContent = formatNumber(state.profile.jumlah_penduduk_total);

    // Update map center if profile has coordinates
    if (state.profile.peta_center_lat && state.profile.peta_center_lng) {
        CONFIG.mapCenter = [state.profile.peta_center_lat, state.profile.peta_center_lng];
        CONFIG.mapZoom = state.profile.peta_zoom || 15;
    }
}

// Render Statistics
function renderStatistics(stats) {
    const statsGrid = document.getElementById('statsGrid');
    const totalFacilities = document.getElementById('totalFacilities');

    if (totalFacilities) {
        totalFacilities.textContent = stats.facilities.total;
    }

    if (statsGrid) {
        statsGrid.innerHTML = `
            <div class="stat-item">
                <div class="stat-icon blue">
                    <i class="fas fa-building"></i>
                </div>
                <div class="stat-value">${stats.facilities.total}</div>
                <div class="stat-label">Fasilitas</div>
            </div>
            <div class="stat-item">
                <div class="stat-icon green">
                    <i class="fas fa-road"></i>
                </div>
                <div class="stat-value">${stats.roads.total}</div>
                <div class="stat-label">Jalan</div>
            </div>
            <div class="stat-item">
                <div class="stat-icon purple">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value">${formatNumber(stats.population.total)}</div>
                <div class="stat-label">Penduduk</div>
            </div>
            <div class="stat-item">
                <div class="stat-icon orange">
                    <i class="fas fa-home"></i>
                </div>
                <div class="stat-value">${formatNumber(stats.population.households)}</div>
                <div class="stat-label">KK</div>
            </div>
        `;
    }
}

// =====================================================
// Interactive Functions
// =====================================================

// Toggle Category Filter
function toggleCategory(categoryId) {
    if (state.activeFilters.has(categoryId)) {
        state.activeFilters.delete(categoryId);
    } else {
        state.activeFilters.add(categoryId);
    }

    renderLegend();
    renderFacilities();
}

// Toggle All Categories
function toggleAllCategories() {
    const allActive = state.categories.every(cat => state.activeFilters.has(cat.id));

    if (allActive) {
        state.activeFilters.clear();
    } else {
        state.categories.forEach(cat => state.activeFilters.add(cat.id));
    }

    renderLegend();
    renderFacilities();
}

// Toggle Layer Visibility
function toggleLayer(layerName) {
    state.layerVisibility[layerName] = !state.layerVisibility[layerName];

    if (state.layerVisibility[layerName]) {
        state.map.addLayer(state.layers[layerName]);
    } else {
        state.map.removeLayer(state.layers[layerName]);
    }

    // Update toggle switch appearance
    const toggle = document.getElementById(`toggle${layerName.charAt(0).toUpperCase() + layerName.slice(1)}`);
    if (toggle) {
        toggle.classList.toggle('active', state.layerVisibility[layerName]);
    }
}

// Change Base Layer
function changeBaseLayer(layerName) {
    // Remove current base layer
    state.map.removeLayer(baseLayers[state.currentBaseLayer]);

    // Add new base layer
    baseLayers[layerName].addTo(state.map);
    state.currentBaseLayer = layerName;

    // Update button states
    document.querySelectorAll('.base-layer-btn').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.layer === layerName);
    });
}

// Search Functionality
function handleSearch(query) {
    const searchResults = document.getElementById('searchResults');
    if (!searchResults) return;

    if (query.length < 2) {
        searchResults.classList.remove('active');
        return;
    }

    const lowerQuery = query.toLowerCase();
    const results = state.facilities.filter(f =>
        f.nama.toLowerCase().includes(lowerQuery) ||
        (f.alamat && f.alamat.toLowerCase().includes(lowerQuery)) ||
        f.kategori_nama.toLowerCase().includes(lowerQuery)
    ).slice(0, 10);

    if (results.length === 0) {
        // Try Nominatim search
        searchNominatim(query);
        return;
    }

    searchResults.innerHTML = results.map(f => {
        const iconClass = categoryIcons[f.icon] || 'fa-map-marker-alt';
        return `
            <div class="search-result-item" onclick="goToFacility(${f.id})">
                <div class="search-result-icon" style="background-color: ${f.warna}20; color: ${f.warna};">
                    <i class="fas ${iconClass}"></i>
                </div>
                <div class="search-result-info">
                    <div class="search-result-name">${escapeHtml(f.nama)}</div>
                    <div class="search-result-category">${escapeHtml(f.kategori_nama)}</div>
                </div>
            </div>
        `;
    }).join('');

    searchResults.classList.add('active');
}

// Search using Nominatim (OpenStreetMap)
async function searchNominatim(query) {
    const searchResults = document.getElementById('searchResults');

    try {
        const response = await fetch(
            `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query + ', Jepara, Jawa Tengah, Indonesia')}&limit=5`
        );
        const results = await response.json();

        if (results.length > 0) {
            searchResults.innerHTML = results.map(r => `
                <div class="search-result-item" onclick="goToLocation(${r.lat}, ${r.lon}, '${escapeHtml(r.display_name)}')">
                    <div class="search-result-icon" style="background-color: #64748b20; color: #64748b;">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="search-result-info">
                        <div class="search-result-name">${escapeHtml(r.display_name.split(',')[0])}</div>
                        <div class="search-result-category">OpenStreetMap</div>
                    </div>
                </div>
            `).join('');
            searchResults.classList.add('active');
        } else {
            searchResults.innerHTML = '<div class="search-result-item"><span>Tidak ditemukan hasil</span></div>';
            searchResults.classList.add('active');
        }
    } catch (error) {
        console.error('Nominatim search error:', error);
    }
}

// Go to Facility
function goToFacility(facilityId) {
    const facility = state.facilities.find(f => f.id == facilityId);
    if (!facility) return;

    // Close search results
    document.getElementById('searchResults').classList.remove('active');
    document.getElementById('searchInput').value = facility.nama;

    // Fly to location and open popup
    state.map.flyTo([facility.latitude, facility.longitude], 17, {
        duration: 1
    });

    // Find and open marker popup
    const marker = state.markers.get(facilityId);
    if (marker) {
        setTimeout(() => marker.openPopup(), 1000);
    }
}

// Go to Location (from Nominatim)
function goToLocation(lat, lng, name) {
    document.getElementById('searchResults').classList.remove('active');
    document.getElementById('searchInput').value = name.split(',')[0];

    state.map.flyTo([lat, lng], 17, {
        duration: 1
    });

    // Add temporary marker
    const tempMarker = L.marker([lat, lng]).addTo(state.map);
    tempMarker.bindPopup(`<b>${escapeHtml(name.split(',')[0])}</b>`).openPopup();

    setTimeout(() => {
        state.map.removeLayer(tempMarker);
    }, 10000);
}

// Get Directions (opens Google Maps)
function getDirections(lat, lng) {
    window.open(`https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}`, '_blank');
}

// Share Location
function shareLocation(lat, lng, name) {
    const url = `https://www.google.com/maps?q=${lat},${lng}`;

    if (navigator.share) {
        navigator.share({
            title: name,
            text: `Lokasi ${name} di Desa Pengkol`,
            url: url
        });
    } else {
        // Fallback to clipboard
        navigator.clipboard.writeText(url).then(() => {
            showToast('Link lokasi disalin ke clipboard', 'success');
        });
    }
}

// Fullscreen Toggle
function toggleFullscreen() {
    const mapWrapper = document.getElementById('mapWrapper');

    if (!document.fullscreenElement) {
        mapWrapper.requestFullscreen().catch(err => {
            console.error('Fullscreen error:', err);
        });
    } else {
        document.exitFullscreen();
    }
}

// Print Map
function printMap() {
    window.print();
}

// Locate User
function locateUser() {
    if (!navigator.geolocation) {
        showToast('Geolokasi tidak didukung browser Anda', 'error');
        return;
    }

    state.map.locate({ setView: true, maxZoom: 16 });

    state.map.on('locationfound', (e) => {
        L.marker(e.latlng, {
            icon: L.divIcon({
                className: 'custom-marker-wrapper',
                html: '<div class="custom-marker" style="background-color: #22c55e;"><i class="fas fa-user"></i></div>',
                iconSize: [36, 42],
                iconAnchor: [18, 42]
            })
        }).addTo(state.map).bindPopup('Lokasi Anda').openPopup();

        showToast('Lokasi Anda ditemukan', 'success');
    });

    state.map.on('locationerror', () => {
        showToast('Tidak dapat menemukan lokasi Anda', 'error');
    });
}

// Reset Map View
function resetMapView() {
    state.map.flyTo(CONFIG.mapCenter, CONFIG.mapZoom, {
        duration: 1
    });
}

// Show Village Profile Modal
function showVillageProfile() {
    if (!state.profile) return;

    const modal = document.getElementById('villageModal');
    const modalBody = document.getElementById('villageModalBody');

    if (!modal || !modalBody) return;

    modalBody.innerHTML = `
        <div class="profile-section">
            <h3>Informasi Umum</h3>
            <table class="profile-table">
                <tr><td>Nama Desa</td><td>: ${state.profile.nama_desa}</td></tr>
                <tr><td>Kecamatan</td><td>: ${state.profile.kecamatan}</td></tr>
                <tr><td>Kabupaten</td><td>: ${state.profile.kabupaten}</td></tr>
                <tr><td>Provinsi</td><td>: ${state.profile.provinsi}</td></tr>
                <tr><td>Kode Pos</td><td>: ${state.profile.kode_pos || '-'}</td></tr>
                <tr><td>Luas Wilayah</td><td>: ${state.profile.luas_wilayah || '-'} Ha</td></tr>
            </table>
        </div>
        
        <div class="profile-section">
            <h3>Data Kependudukan</h3>
            <div class="profile-stats">
                <div class="profile-stat">
                    <div class="profile-stat-value">${formatNumber(state.profile.jumlah_penduduk_laki)}</div>
                    <div class="profile-stat-label">Laki-laki</div>
                </div>
                <div class="profile-stat">
                    <div class="profile-stat-value">${formatNumber(state.profile.jumlah_penduduk_perempuan)}</div>
                    <div class="profile-stat-label">Perempuan</div>
                </div>
                <div class="profile-stat">
                    <div class="profile-stat-value">${formatNumber(state.profile.jumlah_penduduk_total)}</div>
                    <div class="profile-stat-label">Total</div>
                </div>
                <div class="profile-stat">
                    <div class="profile-stat-value">${formatNumber(state.profile.jumlah_kk)}</div>
                    <div class="profile-stat-label">KK</div>
                </div>
            </div>
            <table class="profile-table">
                <tr><td>Jumlah RT</td><td>: ${state.profile.jumlah_rt || '-'}</td></tr>
                <tr><td>Jumlah RW</td><td>: ${state.profile.jumlah_rw || '-'}</td></tr>
                <tr><td>Jumlah Dusun</td><td>: ${state.profile.jumlah_dusun || '-'}</td></tr>
            </table>
        </div>
        
        ${state.profile.deskripsi ? `
        <div class="profile-section">
            <h3>Deskripsi</h3>
            <p>${state.profile.deskripsi}</p>
        </div>
        ` : ''}
        
        ${state.profile.visi ? `
        <div class="profile-section">
            <h3>Visi</h3>
            <p>${state.profile.visi}</p>
        </div>
        ` : ''}
        
        ${state.profile.misi ? `
        <div class="profile-section">
            <h3>Misi</h3>
            <p>${state.profile.misi.replace(/\n/g, '<br>')}</p>
        </div>
        ` : ''}
        
        <div class="profile-section">
            <h3>Kontak</h3>
            <table class="profile-table">
                <tr><td>Alamat</td><td>: ${state.profile.alamat_kantor || '-'}</td></tr>
                <tr><td>Telepon</td><td>: ${state.profile.telepon || '-'}</td></tr>
                <tr><td>Email</td><td>: ${state.profile.email || '-'}</td></tr>
            </table>
        </div>
    `;

    modal.style.display = 'flex';
}

// Close Modal
function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'none';
    }
}

// =====================================================
// Event Listeners
// =====================================================
function initEventListeners() {
    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const nav = document.getElementById('nav');
    if (mobileMenuBtn && nav) {
        mobileMenuBtn.addEventListener('click', () => {
            nav.classList.toggle('active');
        });
    }

    // Sidebar toggle (mobile)
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
            const icon = sidebarToggle.querySelector('i');
            if (sidebar.classList.contains('active')) {
                icon.classList.replace('fa-sliders-h', 'fa-times');
            } else {
                icon.classList.replace('fa-times', 'fa-sliders-h');
            }
        });
    }

    // Search input
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                handleSearch(e.target.value);
            }, 300);
        });

        searchInput.addEventListener('focus', () => {
            if (searchInput.value.length >= 2) {
                handleSearch(searchInput.value);
            }
        });

        // Close search results on outside click
        document.addEventListener('click', (e) => {
            const searchResults = document.getElementById('searchResults');
            if (!e.target.closest('.search-box') && searchResults) {
                searchResults.classList.remove('active');
            }
        });
    }

    // Map control buttons
    document.getElementById('btnFullscreen')?.addEventListener('click', toggleFullscreen);
    document.getElementById('btnPrint')?.addEventListener('click', printMap);
    document.getElementById('btnLocate')?.addEventListener('click', locateUser);
    document.getElementById('btnReset')?.addEventListener('click', resetMapView);

    // Toggle all categories button
    document.getElementById('toggleAllCategories')?.addEventListener('click', toggleAllCategories);

    // Base layer selector
    document.querySelectorAll('.base-layer-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            changeBaseLayer(btn.dataset.layer);
        });
    });

    // Layer toggles
    document.querySelectorAll('.layer-toggle').forEach(toggle => {
        toggle.addEventListener('click', () => {
            const layerName = toggle.dataset.layer;
            toggleLayer(layerName);
        });
    });

    // Handle fullscreen change
    document.addEventListener('fullscreenchange', () => {
        const btn = document.getElementById('btnFullscreen');
        const icon = btn?.querySelector('i');
        if (icon) {
            if (document.fullscreenElement) {
                icon.classList.replace('fa-expand', 'fa-compress');
            } else {
                icon.classList.replace('fa-compress', 'fa-expand');
            }
        }
        // Invalidate map size after fullscreen change
        setTimeout(() => state.map.invalidateSize(), 100);
    });
}

// Header scroll effect
function initScrollHeader() {
    const header = document.getElementById('header');
    if (!header) return;

    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });
}

// =====================================================
// Utility Functions
// =====================================================

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function formatNumber(num) {
    if (!num) return '0';
    return new Intl.NumberFormat('id-ID').format(num);
}

function formatRoadType(type) {
    const types = {
        'jalan_desa': 'Jalan Desa',
        'jalan_kabupaten': 'Jalan Kabupaten',
        'jalan_provinsi': 'Jalan Provinsi',
        'gang': 'Gang',
        'setapak': 'Jalan Setapak'
    };
    return types[type] || type;
}

function formatAreaType(type) {
    const types = {
        'batas_desa': 'Batas Desa',
        'batas_dusun': 'Batas Dusun',
        'pemukiman': 'Pemukiman',
        'persawahan': 'Persawahan',
        'perkebunan': 'Perkebunan',
        'hutan': 'Hutan',
        'sungai': 'Sungai',
        'lainnya': 'Lainnya'
    };
    return types[type] || type;
}

function formatCondition(condition) {
    const conditions = {
        'baik': 'Baik',
        'sedang': 'Sedang',
        'rusak_ringan': 'Rusak Ringan',
        'rusak_berat': 'Rusak Berat'
    };
    return conditions[condition] || condition;
}

function getLineWeight(type) {
    const weights = {
        'jalan_provinsi': 6,
        'jalan_kabupaten': 5,
        'jalan_desa': 4,
        'gang': 3,
        'setapak': 2
    };
    return weights[type] || 3;
}

// Loading indicator
function showLoading() {
    // Could add a loading overlay
    console.log('Loading...');
}

function hideLoading() {
    console.log('Loading complete');
}

// Toast notification
function showToast(message, type = 'info') {
    const container = document.getElementById('toastContainer');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
        <span>${message}</span>
    `;

    container.appendChild(toast);

    setTimeout(() => {
        toast.style.animation = 'slideUp 0.3s ease reverse';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Show statistics modal
function showStatistics() {
    // For now, just scroll to stats section or show a modal
    showToast('Lihat statistik pada panel samping', 'info');

    // On mobile, open sidebar
    const sidebar = document.getElementById('sidebar');
    if (sidebar && window.innerWidth <= 1024) {
        sidebar.classList.add('active');
    }
}
