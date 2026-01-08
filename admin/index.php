<?php
/**
 * Admin Dashboard - Main Page
 * SIG Desa Pengkol
 */

require_once __DIR__ . '/../config/config.php';
requireLogin();

// Get user info
$user = [
    'id' => $_SESSION['user_id'],
    'username' => $_SESSION['username'],
    'nama_lengkap' => $_SESSION['nama_lengkap'],
    'role' => $_SESSION['role']
];

// Get statistics
$stats = [
    'facilities' => fetchOne("SELECT COUNT(*) as total FROM facilities")['total'],
    'roads' => fetchOne("SELECT COUNT(*) as total FROM roads")['total'],
    'areas' => fetchOne("SELECT COUNT(*) as total FROM areas")['total'],
    'categories' => fetchOne("SELECT COUNT(*) as total FROM facility_categories")['total']
];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SIG Desa Pengkol</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <!-- Leaflet Draw CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css">

    <!-- Admin CSS -->
    <link rel="stylesheet" href="css/admin.css">
</head>

<body>
    <!-- Sidebar Navigation -->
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
            <a href="index.php" class="nav-item active">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="facilities.php" class="nav-item">
                <i class="fas fa-map-marker-alt"></i>
                <span>Fasilitas</span>
                <span class="nav-badge"><?= $stats['facilities'] ?></span>
            </a>
            <a href="roads.php" class="nav-item">
                <i class="fas fa-road"></i>
                <span>Jalan</span>
                <span class="nav-badge"><?= $stats['roads'] ?></span>
            </a>
            <a href="areas.php" class="nav-item">
                <i class="fas fa-draw-polygon"></i>
                <span>Area</span>
                <span class="nav-badge"><?= $stats['areas'] ?></span>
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
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="user-details">
                    <span class="user-name"><?= htmlspecialchars($user['nama_lengkap']) ?></span>
                    <span class="user-role"><?= ucfirst($user['role']) ?></span>
                </div>
            </div>
            <a href="logout.php" class="btn-logout" title="Logout">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        <!-- Header -->
        <header class="admin-header">
            <button class="sidebar-toggle" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>

            <div class="header-title">
                <h1>Dashboard</h1>
                <p>Selamat datang, <?= htmlspecialchars($user['nama_lengkap']) ?></p>
            </div>

            <div class="header-actions">
                <span class="current-time" id="currentTime"></span>
            </div>
        </header>

        <!-- Dashboard Content -->
        <div class="admin-content">
            <!-- Stats Cards -->
            <div class="stats-row">
                <div class="stat-card blue">
                    <div class="stat-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-value"><?= $stats['facilities'] ?></span>
                        <span class="stat-label">Fasilitas</span>
                    </div>
                    <a href="facilities.php" class="stat-link">
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="stat-card green">
                    <div class="stat-icon">
                        <i class="fas fa-road"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-value"><?= $stats['roads'] ?></span>
                        <span class="stat-label">Jalan</span>
                    </div>
                    <a href="roads.php" class="stat-link">
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="stat-card purple">
                    <div class="stat-icon">
                        <i class="fas fa-draw-polygon"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-value"><?= $stats['areas'] ?></span>
                        <span class="stat-label">Area</span>
                    </div>
                    <a href="areas.php" class="stat-link">
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="stat-card orange">
                    <div class="stat-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-value"><?= $stats['categories'] ?></span>
                        <span class="stat-label">Kategori</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="panel">
                <div class="panel-header">
                    <h2 class="panel-title">
                        <i class="fas fa-bolt"></i>
                        Aksi Cepat
                    </h2>
                </div>
                <div class="panel-body">
                    <div class="quick-actions">
                        <a href="facilities.php?action=add" class="quick-action-btn">
                            <i class="fas fa-plus-circle"></i>
                            <span>Tambah Fasilitas</span>
                        </a>
                        <a href="roads.php?action=add" class="quick-action-btn">
                            <i class="fas fa-road"></i>
                            <span>Tambah Jalan</span>
                        </a>
                        <a href="areas.php?action=add" class="quick-action-btn">
                            <i class="fas fa-draw-polygon"></i>
                            <span>Tambah Area</span>
                        </a>
                        <a href="profile.php" class="quick-action-btn">
                            <i class="fas fa-edit"></i>
                            <span>Edit Profil Desa</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Map Preview -->
            <div class="panel">
                <div class="panel-header">
                    <h2 class="panel-title">
                        <i class="fas fa-map"></i>
                        Peta Overview
                    </h2>
                    <a href="../index.php" target="_blank" class="panel-action">
                        <i class="fas fa-external-link-alt"></i>
                        Buka Fullscreen
                    </a>
                </div>
                <div class="panel-body no-padding">
                    <div id="map" style="height: 400px; border-radius: 0 0 12px 12px;"></div>
                </div>
            </div>

            <!-- Recent Data -->
            <div class="grid-2">
                <!-- Recent Facilities -->
                <div class="panel">
                    <div class="panel-header">
                        <h2 class="panel-title">
                            <i class="fas fa-clock"></i>
                            Fasilitas Terbaru
                        </h2>
                        <a href="facilities.php" class="panel-action">Lihat Semua</a>
                    </div>
                    <div class="panel-body">
                        <div class="data-list" id="recentFacilities">
                            <div class="loading">
                                <div class="spinner"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Category Stats -->
                <div class="panel">
                    <div class="panel-header">
                        <h2 class="panel-title">
                            <i class="fas fa-chart-pie"></i>
                            Fasilitas per Kategori
                        </h2>
                    </div>
                    <div class="panel-body">
                        <div class="category-stats" id="categoryStats">
                            <div class="loading">
                                <div class="spinner"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Scripts -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Configuration
        const CONFIG = {
            apiBase: '../api',
            mapCenter: [-6.5894, 110.6756],
            mapZoom: 14
        };

        // Initialize
        document.addEventListener('DOMContentLoaded', () => {
            initSidebar();
            initClock();
            initMap();
            loadDashboardData();
        });

        // Sidebar toggle
        function initSidebar() {
            const toggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');

            toggle.addEventListener('click', () => {
                sidebar.classList.toggle('collapsed');
                document.body.classList.toggle('sidebar-collapsed');
            });
        }

        // Clock
        function initClock() {
            const updateTime = () => {
                const now = new Date();
                const options = {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                };
                document.getElementById('currentTime').textContent = now.toLocaleDateString('id-ID', options);
            };
            updateTime();
            setInterval(updateTime, 1000);
        }

        // Initialize Map
        function initMap() {
            const map = L.map('map').setView(CONFIG.mapCenter, CONFIG.mapZoom);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // Load data on map
            fetch(`${CONFIG.apiBase}/facilities.php`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        data.data.forEach(f => {
                            L.circleMarker([f.latitude, f.longitude], {
                                radius: 6,
                                fillColor: f.warna || '#3388ff',
                                color: '#fff',
                                weight: 2,
                                fillOpacity: 0.8
                            }).bindPopup(`<b>${f.nama}</b><br>${f.kategori_nama}`).addTo(map);
                        });
                    }
                });

            // Load areas
            fetch(`${CONFIG.apiBase}/areas.php`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        data.data.forEach(a => {
                            if (a.coordinates && a.coordinates.length >= 3) {
                                L.polygon(a.coordinates, {
                                    color: a.warna || '#3388ff',
                                    fillOpacity: a.opacity || 0.3,
                                    weight: 2
                                }).bindPopup(`<b>${a.nama}</b>`).addTo(map);
                            }
                        });
                    }
                });

            // Load roads
            fetch(`${CONFIG.apiBase}/roads.php`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        data.data.forEach(r => {
                            if (r.coordinates && r.coordinates.length >= 2) {
                                L.polyline(r.coordinates, {
                                    color: r.warna || '#3388ff',
                                    weight: 3
                                }).bindPopup(`<b>${r.nama}</b>`).addTo(map);
                            }
                        });
                    }
                });
        }

        // Load dashboard data
        function loadDashboardData() {
            // Recent facilities
            fetch(`${CONFIG.apiBase}/facilities.php`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const recent = data.data.slice(0, 5);
                        const container = document.getElementById('recentFacilities');

                        if (recent.length === 0) {
                            container.innerHTML = '<p class="empty-state">Belum ada data fasilitas</p>';
                            return;
                        }

                        container.innerHTML = recent.map(f => `
                            <div class="data-item">
                                <div class="data-icon" style="background: ${f.warna}20; color: ${f.warna};">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="data-info">
                                    <span class="data-name">${escapeHtml(f.nama)}</span>
                                    <span class="data-meta">${escapeHtml(f.kategori_nama)}</span>
                                </div>
                            </div>
                        `).join('');
                    }
                });

            // Category stats
            fetch(`${CONFIG.apiBase}/statistics.php`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const categories = data.data.facilities.by_category;
                        const container = document.getElementById('categoryStats');

                        container.innerHTML = categories.map(c => `
                            <div class="category-stat-item">
                                <div class="cat-info">
                                    <div class="cat-icon" style="background: ${c.warna}20; color: ${c.warna};">
                                        <i class="fas fa-${getIcon(c.icon)}"></i>
                                    </div>
                                    <span class="cat-name">${escapeHtml(c.nama)}</span>
                                </div>
                                <span class="cat-count">${c.jumlah}</span>
                            </div>
                        `).join('');
                    }
                });
        }

        // Helper functions
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function getIcon(icon) {
            const icons = {
                'building': 'building',
                'graduation-cap': 'graduation-cap',
                'hospital': 'hospital',
                'mosque': 'mosque',
                'store': 'store',
                'futbol': 'futbol',
                'camera': 'camera',
                'seedling': 'seedling',
                'map-marker': 'map-marker-alt'
            };
            return icons[icon] || 'map-marker-alt';
        }
    </script>
</body>

</html>