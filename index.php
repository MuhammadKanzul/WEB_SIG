<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Sistem Informasi Geografis (SIG) Kelurahan Pengkol, Kecamatan Jepara, Kabupaten Jepara, Jawa Tengah - Peta interaktif fasilitas, infrastruktur, sentra kerupuk, dan pariwisata">
    <meta name="keywords"
        content="SIG, GIS, Kelurahan Pengkol, Jepara, Peta Kelurahan, Kerupuk Jepara, Taman Kerang, Mall Kartini, Pariwisata Jepara">
    <meta name="author" content="SIG Kelurahan Pengkol">

    <title>SIG Kelurahan Pengkol - Sistem Informasi Geografis | Jepara</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🗺️</text></svg>">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">

    <!-- Leaflet Fullscreen CSS -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.fullscreen/3.0.0/Control.FullScreen.min.css">

    <!-- Leaflet MarkerCluster CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <!-- Header -->
    <header class="header" id="header">
        <div class="header-content">
            <a href="index.php" class="logo">
                <div class="logo-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <div class="logo-text">
                    <span class="logo-title">SIG Kelurahan Pengkol</span>
                    <span class="logo-subtitle">Kec. Jepara, Kab. Jepara, Jawa Tengah</span>
                </div>
            </a>

            <nav class="nav" id="nav">
                <a href="index.php" class="nav-link active">
                    <i class="fas fa-map"></i>
                    <span>Peta</span>
                </a>
                <a href="#profil" class="nav-link" onclick="showVillageProfile()">
                    <i class="fas fa-info-circle"></i>
                    <span>Profil Desa</span>
                </a>
                <a href="#statistik" class="nav-link" onclick="showStatistics()">
                    <i class="fas fa-chart-bar"></i>
                    <span>Statistik</span>
                </a>
                <a href="admin/login.php" class="btn-admin">
                    <i class="fas fa-lock"></i>
                    <span>Admin</span>
                </a>
            </nav>

            <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Map Container -->
        <div class="map-wrapper" id="mapWrapper">
            <div id="map"></div>

            <!-- Map Controls -->
            <div class="map-controls">
                <button class="map-control-btn" id="btnFullscreen" title="Fullscreen">
                    <i class="fas fa-expand"></i>
                </button>
                <button class="map-control-btn" id="btnPrint" title="Cetak Peta">
                    <i class="fas fa-print"></i>
                </button>
                <button class="map-control-btn" id="btnLocate" title="Lokasi Saya">
                    <i class="fas fa-crosshairs"></i>
                </button>
                <button class="map-control-btn" id="btnReset" title="Reset View">
                    <i class="fas fa-home"></i>
                </button>
            </div>

            <!-- Base Layer Selector -->
            <div class="base-layer-selector" id="baseLayerSelector">
                <button class="base-layer-btn active" data-layer="osm">OSM</button>
                <button class="base-layer-btn" data-layer="satellite">Satelit</button>
                <button class="base-layer-btn" data-layer="terrain">Terrain</button>
                <button class="base-layer-btn" data-layer="dark">Gelap</button>
            </div>
        </div>

        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h2 class="sidebar-title">Panel Informasi</h2>
                <p class="sidebar-subtitle">Data fasilitas & infrastruktur desa</p>
            </div>

            <div class="sidebar-content">
                <!-- Search Box -->
                <div class="search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="search-input" id="searchInput"
                        placeholder="Cari fasilitas atau lokasi...">
                    <div class="search-results" id="searchResults"></div>
                </div>

                <!-- Village Info Card -->
                <div class="card village-info" id="villageInfoCard">
                <div class="village-name" id="villageName">Kelurahan Pengkol</div>
                    <div class="village-location">
                        <i class="fas fa-map-marker-alt"></i>
                        <span id="villageLocation">Kec. Jepara, Kab. Jepara</span>
                    </div>
                    </div>
                    <div class="population-grid" id="populationGrid">
                        <div class="pop-item">
                            <div class="pop-value" id="popMale">-</div>
                            <div class="pop-label">Laki-laki</div>
                        </div>
                        <div class="pop-item">
                            <div class="pop-value" id="popFemale">-</div>
                            <div class="pop-label">Perempuan</div>
                        </div>
                        <div class="pop-item">
                            <div class="pop-value" id="popTotal">-</div>
                            <div class="pop-label">Total</div>
                        </div>
                    </div>
                </div>

                <!-- Statistics Card -->
                <div class="card" id="statsCard">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-chart-pie"></i>
                            Statistik Fasilitas
                        </h3>
                        <span class="card-badge" id="totalFacilities">0</span>
                    </div>
                    <div class="stats-grid" id="statsGrid">
                        <!-- Will be populated by JavaScript -->
                    </div>
                </div>

                <!-- Legend / Filter Card -->
                <div class="card" id="legendCard">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-filter"></i>
                            Filter Kategori
                        </h3>
                        <button class="btn btn-icon btn-secondary" id="toggleAllCategories" title="Toggle Semua">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <ul class="legend-list" id="legendList">
                        <!-- Will be populated by JavaScript -->
                    </ul>
                </div>

                <!-- Layer Toggle Card -->
                <div class="card" id="layerCard">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-layer-group"></i>
                            Layer Peta
                        </h3>
                    </div>
                    <div class="layer-toggles" id="layerToggles">
                        <div class="layer-toggle" data-layer="boundary">
                            <div class="layer-info">
                                <div class="layer-color" style="color: #1a5276; background: rgba(26, 82, 118, 0.3);">
                                </div>
                                <span class="layer-name">Batas Desa</span>
                            </div>
                            <div class="toggle-switch active" id="toggleBoundary"></div>
                        </div>
                        <div class="layer-toggle" data-layer="areas">
                            <div class="layer-info">
                                <div class="layer-color" style="color: #27ae60; background: rgba(39, 174, 96, 0.3);">
                                </div>
                                <span class="layer-name">Area/Wilayah</span>
                            </div>
                            <div class="toggle-switch active" id="toggleAreas"></div>
                        </div>
                        <div class="layer-toggle" data-layer="roads">
                            <div class="layer-info">
                                <div class="layer-color"
                                    style="color: #e74c3c; background: transparent; border-style: dashed;"></div>
                                <span class="layer-name">Jalan</span>
                            </div>
                            <div class="toggle-switch active" id="toggleRoads"></div>
                        </div>
                        <div class="layer-toggle" data-layer="facilities">
                            <div class="layer-info">
                                <div class="layer-color" style="color: #3498db; background: rgba(52, 152, 219, 0.3);">
                                </div>
                                <span class="layer-name">Fasilitas</span>
                            </div>
                            <div class="toggle-switch active" id="toggleFacilities"></div>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Sidebar Toggle Button (Mobile) -->
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-sliders-h"></i>
        </button>
    </main>

    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- Village Profile Modal -->
    <div class="modal" id="villageModal" style="display: none;">
        <div class="modal-overlay" onclick="closeModal('villageModal')"></div>
        <div class="modal-content">
            <div class="modal-header">
                <h2>Profil Kelurahan Pengkol</h2>
                <button class="modal-close" onclick="closeModal('villageModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body" id="villageModalBody">
                <!-- Content loaded dynamically -->
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.fullscreen/3.0.0/Control.FullScreen.min.js"></script>
    <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
    <script src="assets/js/app.js"></script>
</body>

</html>