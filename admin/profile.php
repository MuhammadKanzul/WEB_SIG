<?php
/**
 * Admin - Edit Village Profile
 */
require_once __DIR__ . '/../config/config.php';
requireLogin();

$user = ['nama_lengkap' => $_SESSION['nama_lengkap'], 'role' => $_SESSION['role']];
$profile = fetchOne("SELECT * FROM village_profile LIMIT 1");

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $sql = "UPDATE village_profile SET 
            nama_desa = ?, kecamatan = ?, kabupaten = ?, provinsi = ?, kode_pos = ?,
            luas_wilayah = ?, jumlah_penduduk_laki = ?, jumlah_penduduk_perempuan = ?,
            jumlah_kk = ?, jumlah_rt = ?, jumlah_rw = ?, jumlah_dusun = ?,
            sejarah = ?, visi = ?, misi = ?, deskripsi = ?,
            alamat_kantor = ?, telepon = ?, email = ?, website = ?,
            peta_center_lat = ?, peta_center_lng = ?, peta_zoom = ?
            WHERE id = ?";

        executeQuery($sql, [
            sanitize($_POST['nama_desa']),
            sanitize($_POST['kecamatan']),
            sanitize($_POST['kabupaten']),
            sanitize($_POST['provinsi']),
            sanitize($_POST['kode_pos']),
            $_POST['luas_wilayah'] ?: null,
            (int) $_POST['jumlah_penduduk_laki'],
            (int) $_POST['jumlah_penduduk_perempuan'],
            (int) $_POST['jumlah_kk'],
            (int) $_POST['jumlah_rt'],
            (int) $_POST['jumlah_rw'],
            (int) $_POST['jumlah_dusun'],
            sanitize($_POST['sejarah']),
            sanitize($_POST['visi']),
            sanitize($_POST['misi']),
            sanitize($_POST['deskripsi']),
            sanitize($_POST['alamat_kantor']),
            sanitize($_POST['telepon']),
            sanitize($_POST['email']),
            sanitize($_POST['website']),
            (float) $_POST['peta_center_lat'],
            (float) $_POST['peta_center_lng'],
            (int) $_POST['peta_zoom'],
            $profile['id']
        ]);

        logActivity('update', 'village_profile', $profile['id']);
        $success = 'Profil desa berhasil diperbarui';
        $profile = fetchOne("SELECT * FROM village_profile LIMIT 1");
    } catch (Exception $e) {
        $error = 'Gagal memperbarui: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Desa - Admin SIG</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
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
            <a href="areas.php" class="nav-item"><i class="fas fa-draw-polygon"></i><span>Area</span></a>
            <a href="profile.php" class="nav-item active"><i class="fas fa-info-circle"></i><span>Profil Desa</span></a>
            <div class="nav-divider"></div>
            <a href="../index.php" class="nav-item" target="_blank"><i class="fas fa-external-link-alt"></i><span>Lihat
                    Peta</span></a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar"><i class="fas fa-user"></i></div>
                <span class="user-name"><?= htmlspecialchars($user['nama_lengkap']) ?></span>
            </div>
            <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </aside>

    <main class="admin-main">
        <header class="admin-header">
            <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
            <div class="header-title">
                <h1>Profil Desa</h1>
                <p>Edit informasi Desa Pengkol</p>
            </div>
        </header>

        <div class="admin-content">
            <?php if ($success): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="grid-2">
                    <!-- Informasi Umum -->
                    <div class="panel">
                        <div class="panel-header">
                            <h2 class="panel-title"><i class="fas fa-info-circle"></i> Informasi Umum</h2>
                        </div>
                        <div class="panel-body">
                            <div class="form-group">
                                <label class="form-label">Nama Desa</label>
                                <input type="text" class="form-input" name="nama_desa"
                                    value="<?= htmlspecialchars($profile['nama_desa']) ?>" required>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Kecamatan</label>
                                    <input type="text" class="form-input" name="kecamatan"
                                        value="<?= htmlspecialchars($profile['kecamatan']) ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Kabupaten</label>
                                    <input type="text" class="form-input" name="kabupaten"
                                        value="<?= htmlspecialchars($profile['kabupaten']) ?>">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Provinsi</label>
                                    <input type="text" class="form-input" name="provinsi"
                                        value="<?= htmlspecialchars($profile['provinsi']) ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Kode Pos</label>
                                    <input type="text" class="form-input" name="kode_pos"
                                        value="<?= htmlspecialchars($profile['kode_pos']) ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Luas Wilayah (Ha)</label>
                                <input type="number" class="form-input" name="luas_wilayah" step="0.01"
                                    value="<?= $profile['luas_wilayah'] ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Kependudukan -->
                    <div class="panel">
                        <div class="panel-header">
                            <h2 class="panel-title"><i class="fas fa-users"></i> Data Kependudukan</h2>
                        </div>
                        <div class="panel-body">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Laki-laki</label>
                                    <input type="number" class="form-input" name="jumlah_penduduk_laki"
                                        value="<?= $profile['jumlah_penduduk_laki'] ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Perempuan</label>
                                    <input type="number" class="form-input" name="jumlah_penduduk_perempuan"
                                        value="<?= $profile['jumlah_penduduk_perempuan'] ?>">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Jumlah KK</label>
                                    <input type="number" class="form-input" name="jumlah_kk"
                                        value="<?= $profile['jumlah_kk'] ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Jumlah RT</label>
                                    <input type="number" class="form-input" name="jumlah_rt"
                                        value="<?= $profile['jumlah_rt'] ?>">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Jumlah RW</label>
                                    <input type="number" class="form-input" name="jumlah_rw"
                                        value="<?= $profile['jumlah_rw'] ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Jumlah Dusun</label>
                                    <input type="number" class="form-input" name="jumlah_dusun"
                                        value="<?= $profile['jumlah_dusun'] ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="panel">
                    <div class="panel-header">
                        <h2 class="panel-title"><i class="fas fa-align-left"></i> Deskripsi & Visi Misi</h2>
                    </div>
                    <div class="panel-body">
                        <div class="form-group">
                            <label class="form-label">Deskripsi Desa</label>
                            <textarea class="form-textarea" name="deskripsi"
                                rows="3"><?= htmlspecialchars($profile['deskripsi']) ?></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Sejarah</label>
                            <textarea class="form-textarea" name="sejarah"
                                rows="3"><?= htmlspecialchars($profile['sejarah']) ?></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Visi</label>
                            <textarea class="form-textarea" name="visi"
                                rows="2"><?= htmlspecialchars($profile['visi']) ?></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Misi</label>
                            <textarea class="form-textarea" name="misi"
                                rows="4"><?= htmlspecialchars($profile['misi']) ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="grid-2">
                    <!-- Kontak -->
                    <div class="panel">
                        <div class="panel-header">
                            <h2 class="panel-title"><i class="fas fa-phone"></i> Kontak</h2>
                        </div>
                        <div class="panel-body">
                            <div class="form-group">
                                <label class="form-label">Alamat Kantor</label>
                                <input type="text" class="form-input" name="alamat_kantor"
                                    value="<?= htmlspecialchars($profile['alamat_kantor']) ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Telepon</label>
                                <input type="text" class="form-input" name="telepon"
                                    value="<?= htmlspecialchars($profile['telepon']) ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-input" name="email"
                                    value="<?= htmlspecialchars($profile['email']) ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Website</label>
                                <input type="text" class="form-input" name="website"
                                    value="<?= htmlspecialchars($profile['website']) ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Pengaturan Peta -->
                    <div class="panel">
                        <div class="panel-header">
                            <h2 class="panel-title"><i class="fas fa-map"></i> Pengaturan Peta</h2>
                        </div>
                        <div class="panel-body">
                            <div class="form-group">
                                <label class="form-label">Klik peta untuk set pusat</label>
                                <div id="map" style="height: 200px; border-radius: 8px; margin-bottom: 1rem;"></div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Latitude</label>
                                    <input type="number" class="form-input" name="peta_center_lat" id="lat" step="any"
                                        value="<?= $profile['peta_center_lat'] ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Longitude</label>
                                    <input type="number" class="form-input" name="peta_center_lng" id="lng" step="any"
                                        value="<?= $profile['peta_center_lng'] ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Zoom Level (10-18)</label>
                                <input type="number" class="form-input" name="peta_zoom" min="10" max="18"
                                    value="<?= $profile['peta_zoom'] ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-body" style="text-align: right;">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.getElementById('sidebarToggle').onclick = () => {
            document.getElementById('sidebar').classList.toggle('active');
        };

        const lat = <?= $profile['peta_center_lat'] ?>;
        const lng = <?= $profile['peta_center_lng'] ?>;

        const map = L.map('map').setView([lat, lng], 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        let marker = L.marker([lat, lng]).addTo(map);

        map.on('click', (e) => {
            marker.setLatLng(e.latlng);
            document.getElementById('lat').value = e.latlng.lat.toFixed(8);
            document.getElementById('lng').value = e.latlng.lng.toFixed(8);
        });
    </script>
</body>

</html>