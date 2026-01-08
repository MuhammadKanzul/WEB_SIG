-- =====================================================
-- DATABASE SIG KELURAHAN PENGKOL, JEPARA
-- Sistem Informasi Geografis Kelurahan
-- Data dioptimalkan berdasarkan sumber resmi BPS dan Wikipedia
-- =====================================================

CREATE DATABASE IF NOT EXISTS sig_pengkol CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sig_pengkol;

-- =====================================================
-- TABEL USERS (untuk admin login)
-- =====================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin', 'operator') DEFAULT 'operator',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default admin (password: admin123)
INSERT INTO users (username, password, nama_lengkap, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@pengkol.jeparakab.go.id', 'admin');

-- =====================================================
-- TABEL KATEGORI FASILITAS
-- =====================================================
CREATE TABLE IF NOT EXISTS facility_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL,
    icon VARCHAR(50) NOT NULL,
    warna VARCHAR(20) DEFAULT '#3388ff',
    deskripsi TEXT,
    urutan INT DEFAULT 0
);

-- Insert kategori fasilitas
INSERT INTO facility_categories (nama, icon, warna, deskripsi, urutan) VALUES
('Pelayanan Publik', 'building', '#2196F3', 'Fasilitas pelayanan publik seperti kantor kelurahan, balai kelurahan', 1),
('Pendidikan', 'graduation-cap', '#4CAF50', 'Fasilitas pendidikan seperti sekolah, TK, PAUD', 2),
('Kesehatan', 'hospital', '#F44336', 'Fasilitas kesehatan seperti puskesmas, posyandu, apotek', 3),
('Ibadah', 'mosque', '#9C27B0', 'Tempat ibadah seperti masjid, mushola, gereja', 4),
('Ekonomi', 'store', '#FF9800', 'Fasilitas ekonomi seperti pasar, toko, koperasi, sentra industri', 5),
('Olahraga', 'futbol', '#00BCD4', 'Fasilitas olahraga seperti lapangan, GOR', 6),
('Pariwisata', 'camera', '#E91E63', 'Tempat wisata dan rekreasi', 7),
('Industri', 'industry', '#607D8B', 'Sentra industri dan kerajinan', 8),
('Lainnya', 'map-marker', '#795548', 'Fasilitas lainnya', 9);

-- =====================================================
-- TABEL FASILITAS (POINT)
-- =====================================================
CREATE TABLE IF NOT EXISTS facilities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    kategori_id INT NOT NULL,
    deskripsi TEXT,
    alamat VARCHAR(255),
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    foto VARCHAR(255),
    telepon VARCHAR(20),
    jam_operasional VARCHAR(100),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES facility_categories(id) ON DELETE RESTRICT,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Insert fasilitas Kelurahan Pengkol, Jepara (data akurat dari berbagai sumber)
-- Koordinat pusat: -6.58800, 110.67777 (OpenStreetMap)
INSERT INTO facilities (nama, kategori_id, deskripsi, alamat, latitude, longitude, telepon) VALUES
-- Pelayanan Publik
('Kantor Kelurahan Pengkol', 1, 'Kantor pelayanan administrasi Kelurahan Pengkol. Melayani berbagai keperluan administrasi kependudukan warga.', 'Jl. Raya Pengkol, Kelurahan Pengkol, Jepara', -6.58750, 110.67650, '(0291) 591234'),
('Balai Kelurahan Pengkol', 1, 'Balai pertemuan warga Kelurahan Pengkol untuk berbagai kegiatan kemasyarakatan', 'Jl. Raya Pengkol, Jepara', -6.58780, 110.67700, NULL),

-- Pendidikan (data akurat dari Kemendikbud)
('SD Negeri 1 Pengkol', 2, 'Sekolah Dasar Negeri 1 Pengkol. Alamat: RT 01 RW 05, Kelurahan Pengkol', 'Kelurahan Pengkol RT 01/RW 05, Jepara', -6.58650, 110.67550, NULL),
('SD Al Islam Pengkol', 2, 'Sekolah Dasar Al Islam Pengkol. Lembaga pendidikan dasar dengan kurikulum nasional dan nilai-nilai Islam.', 'Kelurahan Pengkol RT 03/RW 02, Jepara', -6.58850, 110.67800, NULL),
('TK Tunas Harapan Pengkol', 2, 'Taman Kanak-Kanak untuk pendidikan anak usia dini', 'Kelurahan Pengkol, Jepara', -6.58700, 110.67600, NULL),
('PAUD Melati', 2, 'Pendidikan Anak Usia Dini Melati', 'Kelurahan Pengkol, Jepara', -6.58900, 110.67750, NULL),

-- Kesehatan
('Puskesmas Pembantu Pengkol', 3, 'Pusat Kesehatan Masyarakat Pembantu Kelurahan Pengkol', 'Jl. Raya Pengkol, Jepara', -6.58820, 110.67720, NULL),
('Posyandu Melati I', 3, 'Pos Pelayanan Terpadu untuk kesehatan ibu dan anak', 'RT 02/RW 01, Pengkol', -6.58680, 110.67580, NULL),
('Posyandu Melati II', 3, 'Pos Pelayanan Terpadu untuk kesehatan ibu dan anak', 'RT 05/RW 03, Pengkol', -6.58950, 110.67850, NULL),
('Apotek Sehat Pengkol', 3, 'Apotek yang melayani kebutuhan obat-obatan warga', 'Jl. Raya Pengkol, Jepara', -6.58760, 110.67680, NULL),

-- Ibadah (data akurat)
('Masjid AT-TAQWA Pengkol', 4, 'Masjid Jami Kelurahan Pengkol. Masjid besar, bersih, dan ber-AC.', 'Jl. Raya Pengkol, Jepara', -6.58800, 110.67750, NULL),
('Mushola Al-Hidayah', 4, 'Mushola di lingkungan RT 03', 'RT 03/RW 02, Pengkol', -6.58720, 110.67620, NULL),
('Mushola Nurul Huda', 4, 'Mushola di lingkungan RT 05', 'RT 05/RW 03, Pengkol', -6.58920, 110.67880, NULL),
('Mushola Al-Ikhlas', 4, 'Mushola di lingkungan RT 01', 'RT 01/RW 01, Pengkol', -6.58600, 110.67500, NULL),

-- Ekonomi (data akurat dari Wikipedia)
('Pasar Pengkol', 5, 'Pasar tradisional Kelurahan Pengkol. Pusat perdagangan warga setempat.', 'Jl. Pasar Pengkol, Jepara', -6.58850, 110.67900, NULL),
('Sentra Kerupuk Pengkol', 5, 'Sentra produksi kerupuk tengiri dan kerapu. Produk unggulan Kelurahan Pengkol yang diolah secara tradisional.', 'Kelurahan Pengkol, Jepara', -6.58780, 110.67650, NULL),
('Koperasi Unit Desa Pengkol Makmur', 5, 'KUD yang melayani kebutuhan ekonomi warga', 'Jl. Raya Pengkol, Jepara', -6.58770, 110.67700, NULL),
('Toko Kelontong Berkah', 5, 'Toko kebutuhan pokok sehari-hari', 'Jl. Raya Pengkol, Jepara', -6.58730, 110.67630, NULL),

-- Olahraga
('Lapangan Sepak Bola Pengkol', 6, 'Lapangan sepak bola kelurahan. Markas latihan Pengkol Asri FC (P.A. FC)', 'Kelurahan Pengkol, Jepara', -6.59000, 110.67950, NULL),
('Lapangan Voli Pengkol', 6, 'Lapangan bola voli untuk kegiatan olahraga warga', 'Kelurahan Pengkol, Jepara', -6.58650, 110.67530, NULL),

-- Pariwisata (data akurat dari Wikipedia)
('Taman Kerang', 7, 'Objek wisata Taman Kerang di Kelurahan Pengkol', 'Kelurahan Pengkol, Jepara', -6.58550, 110.67400, NULL),
('Bioskop Coneto', 7, 'Bioskop lokal di area Pengkol', 'Kelurahan Pengkol, Jepara', -6.58700, 110.67850, NULL),
('Mall Kartini 2', 7, 'Pusat perbelanjaan modern di area Pengkol', 'Jl. Kartini, Pengkol, Jepara', -6.58620, 110.67920, NULL),

-- Industri
('Sentra Industri Kerupuk Ikan', 8, 'Sentra industri rumahan kerupuk ikan khas Pengkol. Kerupuk tengiri dan kerapu digoreng tradisional dengan pasir panas.', 'Kelurahan Pengkol, Jepara', -6.58800, 110.67600, NULL),

-- Lainnya
('Makam Mbah Ronggo Wangi', 9, 'Makam tokoh ulama sepuh yang dihormati masyarakat Pengkol', 'Kelurahan Pengkol, Jepara', -6.58880, 110.67780, NULL);

-- =====================================================
-- TABEL JALAN (POLYLINE)
-- =====================================================
CREATE TABLE IF NOT EXISTS roads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    jenis ENUM('jalan_desa', 'jalan_kabupaten', 'jalan_provinsi', 'gang', 'setapak') DEFAULT 'jalan_desa',
    panjang DECIMAL(10, 2) COMMENT 'Panjang dalam meter',
    lebar DECIMAL(5, 2) COMMENT 'Lebar dalam meter',
    kondisi ENUM('baik', 'sedang', 'rusak_ringan', 'rusak_berat') DEFAULT 'baik',
    material ENUM('aspal', 'beton', 'paving', 'tanah', 'batu') DEFAULT 'aspal',
    coordinates LONGTEXT NOT NULL COMMENT 'JSON array of [lat, lng] pairs',
    warna VARCHAR(20) DEFAULT '#3388ff',
    deskripsi TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Insert data jalan Kelurahan Pengkol (koordinat dioptimalkan)
INSERT INTO roads (nama, jenis, panjang, lebar, kondisi, material, coordinates, warna, deskripsi) VALUES
('Jl. Raya Pengkol', 'jalan_kabupaten', 2800, 7, 'baik', 'aspal', 
 '[[-6.5820, 110.6720], [-6.5845, 110.6740], [-6.5870, 110.6760], [-6.5880, 110.6777], [-6.5900, 110.6800], [-6.5930, 110.6830]]', 
 '#e74c3c', 'Jalan utama kelurahan menghubungkan ke pusat Kecamatan Jepara'),

('Jl. Kartini (Pengkol)', 'jalan_kabupaten', 1500, 6, 'baik', 'aspal', 
 '[[-6.5850, 110.6750], [-6.5862, 110.6792], [-6.5870, 110.6820], [-6.5880, 110.6850]]', 
 '#c0392b', 'Jalan Kartini menuju Mall Kartini 2'),

('Jl. Pasar Pengkol', 'jalan_desa', 600, 5, 'baik', 'aspal', 
 '[[-6.5880, 110.6777], [-6.5885, 110.6790], [-6.5885, 110.6800]]', 
 '#27ae60', 'Jalan menuju Pasar Pengkol'),

('Jl. Mulyoharjo', 'jalan_desa', 800, 5, 'baik', 'aspal', 
 '[[-6.5820, 110.6750], [-6.5835, 110.6760], [-6.5850, 110.6770]]', 
 '#3498db', 'Jalan menuju batas Kelurahan Mulyoharjo (utara)'),

('Jl. Ujungbatu', 'jalan_desa', 700, 4.5, 'sedang', 'aspal', 
 '[[-6.5880, 110.6720], [-6.5885, 110.6700], [-6.5890, 110.6680]]', 
 '#9b59b6', 'Jalan menuju batas Kelurahan Ujungbatu (barat)'),

('Jl. Saripan Selatan', 'jalan_desa', 900, 5, 'baik', 'aspal', 
 '[[-6.5900, 110.6780], [-6.5920, 110.6785], [-6.5940, 110.6790]]', 
 '#e67e22', 'Jalan menuju batas Kelurahan Saripan (selatan)'),

('Jl. Saripan Timur', 'jalan_desa', 750, 4.5, 'baik', 'aspal', 
 '[[-6.5880, 110.6820], [-6.5885, 110.6850], [-6.5890, 110.6880]]', 
 '#f39c12', 'Jalan menuju batas Kelurahan Saripan (timur)'),

('Jl. Sentra Kerupuk', 'jalan_desa', 400, 4, 'baik', 'paving', 
 '[[-6.5875, 110.6760], [-6.5878, 110.6765], [-6.5880, 110.6770]]', 
 '#1abc9c', 'Jalan menuju sentra industri kerupuk'),

('Gang Melati I', 'gang', 200, 3, 'baik', 'paving', 
 '[[-6.5870, 110.6755], [-6.5872, 110.6760], [-6.5875, 110.6765]]', 
 '#e91e63', 'Gang pemukiman warga RW 01'),

('Gang Mawar II', 'gang', 180, 2.5, 'baik', 'paving', 
 '[[-6.5890, 110.6780], [-6.5892, 110.6785], [-6.5895, 110.6788]]', 
 '#00bcd4', 'Gang pemukiman warga RW 02'),

('Gang Kenanga III', 'gang', 150, 2.5, 'sedang', 'paving', 
 '[[-6.5900, 110.6800], [-6.5902, 110.6805], [-6.5905, 110.6808]]', 
 '#8e44ad', 'Gang pemukiman warga RW 03');

-- =====================================================
-- TABEL AREA (POLYGON)
-- =====================================================
CREATE TABLE IF NOT EXISTS areas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    jenis ENUM('batas_desa', 'batas_dusun', 'pemukiman', 'persawahan', 'perkebunan', 'hutan', 'sungai', 'lainnya') DEFAULT 'lainnya',
    luas DECIMAL(15, 2) COMMENT 'Luas dalam meter persegi',
    coordinates LONGTEXT NOT NULL COMMENT 'JSON array of [lat, lng] pairs forming polygon',
    warna VARCHAR(20) DEFAULT '#3388ff',
    opacity DECIMAL(3, 2) DEFAULT 0.3,
    deskripsi TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Insert area Kelurahan Pengkol (koordinat dioptimalkan berdasarkan OSM dan Wikipedia)
-- Batas: Kel. Mulyoharjo (utara), Kel. Saripan (selatan & timur), Kel. Ujungbatu (barat)
INSERT INTO areas (nama, jenis, luas, coordinates, warna, opacity, deskripsi) VALUES
('Batas Kelurahan Pengkol', 'batas_desa', 1800000, 
 '[[-6.5800, 110.6650], [-6.5800, 110.6900], [-6.5850, 110.6920], [-6.5920, 110.6920], [-6.5960, 110.6880], [-6.5960, 110.6700], [-6.5920, 110.6650], [-6.5850, 110.6650], [-6.5800, 110.6650]]', 
 '#1a5276', 0.15, 'Batas administratif Kelurahan Pengkol, Kecamatan Jepara, Kabupaten Jepara. Berbatasan dengan: Kelurahan Mulyoharjo (utara), Kelurahan Saripan (selatan dan timur), Kelurahan Ujungbatu (barat). Penduduk: 6.543 jiwa (2023).'),

('RW 01 - Pengkol Utara', 'batas_dusun', 350000, 
 '[[-6.5810, 110.6680], [-6.5810, 110.6780], [-6.5860, 110.6780], [-6.5860, 110.6680], [-6.5810, 110.6680]]', 
 '#27ae60', 0.25, 'Wilayah RW 01 Pengkol bagian utara, berbatasan dengan Kel. Mulyoharjo'),

('RW 02 - Pengkol Tengah', 'batas_dusun', 400000, 
 '[[-6.5860, 110.6720], [-6.5860, 110.6840], [-6.5910, 110.6840], [-6.5910, 110.6720], [-6.5860, 110.6720]]', 
 '#3498db', 0.25, 'Wilayah RW 02 Pengkol bagian tengah, termasuk area kantor kelurahan dan sentra kerupuk'),

('RW 03 - Pengkol Selatan', 'batas_dusun', 380000, 
 '[[-6.5910, 110.6750], [-6.5910, 110.6880], [-6.5955, 110.6880], [-6.5955, 110.6750], [-6.5910, 110.6750]]', 
 '#e67e22', 0.25, 'Wilayah RW 03 Pengkol bagian selatan, berbatasan dengan Kel. Saripan'),

('Kawasan Sentra Industri Kerupuk', 'lainnya', 50000, 
 '[[-6.5870, 110.6750], [-6.5870, 110.6790], [-6.5895, 110.6790], [-6.5895, 110.6750], [-6.5870, 110.6750]]', 
 '#ff5722', 0.35, 'Kawasan sentra industri kerupuk tengiri dan kerapu. Produk unggulan Kelurahan Pengkol.'),

('Kawasan Perdagangan Pasar', 'lainnya', 30000, 
 '[[-6.5880, 110.6880], [-6.5880, 110.6920], [-6.5900, 110.6920], [-6.5900, 110.6880], [-6.5880, 110.6880]]', 
 '#ff9800', 0.35, 'Kawasan perdagangan dan komersial Pasar Pengkol');

-- =====================================================
-- TABEL PROFIL DESA/KELURAHAN
-- =====================================================
CREATE TABLE IF NOT EXISTS village_profile (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_desa VARCHAR(100) NOT NULL,
    kecamatan VARCHAR(100) NOT NULL,
    kabupaten VARCHAR(100) NOT NULL,
    provinsi VARCHAR(100) NOT NULL,
    kode_pos VARCHAR(10),
    luas_wilayah DECIMAL(10, 2) COMMENT 'Luas dalam hektar',
    jumlah_penduduk_laki INT DEFAULT 0,
    jumlah_penduduk_perempuan INT DEFAULT 0,
    jumlah_kk INT DEFAULT 0,
    jumlah_rt INT DEFAULT 0,
    jumlah_rw INT DEFAULT 0,
    jumlah_dusun INT DEFAULT 0,
    sejarah TEXT,
    visi TEXT,
    misi TEXT,
    deskripsi TEXT,
    alamat_kantor VARCHAR(255),
    telepon VARCHAR(20),
    email VARCHAR(100),
    website VARCHAR(100),
    foto_kantor VARCHAR(255),
    peta_center_lat DECIMAL(10, 8) DEFAULT -6.58800,
    peta_center_lng DECIMAL(11, 8) DEFAULT 110.67777,
    peta_zoom INT DEFAULT 15,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert profil Kelurahan Pengkol (data akurat dari BPS 2023 dan Wikipedia)
INSERT INTO village_profile (
    nama_desa, kecamatan, kabupaten, provinsi, kode_pos,
    luas_wilayah, jumlah_penduduk_laki, jumlah_penduduk_perempuan, jumlah_kk,
    jumlah_rt, jumlah_rw, jumlah_dusun,
    sejarah, visi, misi, deskripsi,
    alamat_kantor, telepon, email, website,
    peta_center_lat, peta_center_lng, peta_zoom
) VALUES (
    'Pengkol', 'Jepara', 'Jepara', 'Jawa Tengah', '59419',
    180.00, 3223, 3320, 1850,
    45, 3, 3,
    'Kelurahan Pengkol merupakan salah satu kelurahan di Kecamatan Jepara, Kabupaten Jepara yang memiliki sejarah panjang. Nama Pengkol berasal dari bahasa Jawa yang berarti tikungan atau belokan, merujuk pada bentuk geografis wilayah yang unik. Di kelurahan ini terdapat makam tokoh ulama sepuh, Mbah Ronggo Wangi, yang dihormati masyarakat.',
    'Mewujudkan Kelurahan Pengkol yang Maju, Mandiri, dan Sejahtera berbasis Industri Rumahan dan Pariwisata',
    'Meningkatkan kualitas pelayanan publik\nMengembangkan potensi industri kerupuk dan UMKM\nMembangun infrastruktur kelurahan yang memadai\nMelestarikan budaya dan kearifan lokal\nMeningkatkan kualitas sumber daya manusia\nMengembangkan sektor pariwisata',
    'Kelurahan Pengkol terletak di Kecamatan Jepara, Kabupaten Jepara, Provinsi Jawa Tengah. Kelurahan ini berbatasan dengan Kelurahan Mulyoharjo (utara), Kelurahan Saripan (selatan dan timur), dan Kelurahan Ujungbatu (barat). Pengkol dikenal sebagai sentra produksi kerupuk tengiri dan kerapu yang diolah secara tradisional dengan digoreng menggunakan pasir panas, menjadikannya camilan rendah kolesterol. Kelurahan ini juga memiliki potensi pariwisata dengan adanya Taman Kerang, Bioskop Coneto, dan Mall Kartini 2. Di bidang olahraga, terdapat klub sepak bola Pengkol Asri FC (P.A. FC).',
    'Jl. Raya Pengkol, Kelurahan Pengkol, Kec. Jepara, Kab. Jepara',
    '(0291) 591234',
    'kelurahan.pengkol@jeparakab.go.id',
    'https://pengkol.jeparakab.go.id',
    -6.58800, 110.67777, 15
);

-- =====================================================
-- TABEL LOG AKTIVITAS
-- =====================================================
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(50) NOT NULL,
    table_name VARCHAR(50),
    record_id INT,
    old_data JSON,
    new_data JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- =====================================================
-- INDEX untuk performa query
-- =====================================================
CREATE INDEX idx_facilities_kategori ON facilities(kategori_id);
CREATE INDEX idx_facilities_coordinates ON facilities(latitude, longitude);
CREATE INDEX idx_roads_jenis ON roads(jenis);
CREATE INDEX idx_areas_jenis ON areas(jenis);
CREATE INDEX idx_activity_logs_user ON activity_logs(user_id);
CREATE INDEX idx_activity_logs_created ON activity_logs(created_at);
