# SIG Desa Pengkol 🗺️

Sistem Informasi Geografis (SIG) berbasis web untuk Desa Pengkol, Kecamatan Jepara, Kabupaten Jepara, Jawa Tengah.

## 📋 Fitur Utama

### Halaman Pengunjung (Public)
- ✅ Peta interaktif dengan Leaflet.js
- ✅ Marker dengan icon sesuai jenis fasilitas
- ✅ Filter & legenda kategori fasilitas
- ✅ Toggle layer (batas desa, jalan, area, fasilitas)
- ✅ Statistik jumlah fasilitas per kategori
- ✅ Profil desa (data penduduk laki-laki, perempuan, total)
- ✅ Pencarian lokasi via OpenStreetMap/Nominatim
- ✅ Multiple base layer (OSM, Satelit, Terrain, Dark)
- ✅ Fullscreen mode
- ✅ Cetak peta
- ✅ Responsif untuk mobile

### Panel Admin
- ✅ Login dengan autentikasi
- ✅ Dashboard dengan statistik
- ✅ CRUD Fasilitas (Point) dengan klik peta
- ✅ CRUD Jalan (Polyline) dengan Leaflet.draw
- ✅ CRUD Area (Polygon) dengan Leaflet.draw
- ✅ Edit profil desa
- ✅ Pencarian lokasi via Nominatim

## 🛠️ Teknologi

| Komponen | Teknologi |
|----------|-----------|
| Backend | PHP 7.4+ |
| Database | MySQL |
| Frontend | HTML, CSS, JavaScript |
| Peta | Leaflet.js |
| Drawing | Leaflet.draw |
| Geocoding | OpenStreetMap Nominatim |
| Icons | Font Awesome |
| Server | Laragon (Apache + MySQL) |

## 📁 Struktur Folder

```
WEB_SIG/
├── admin/                  # Panel admin
│   ├── css/admin.css       # Stylesheet admin
│   ├── index.php           # Dashboard
│   ├── login.php           # Halaman login
│   ├── logout.php          # Proses logout
│   ├── facilities.php      # CRUD fasilitas
│   ├── roads.php           # CRUD jalan
│   ├── areas.php           # CRUD area
│   └── profile.php         # Edit profil desa
├── api/                    # REST API
│   ├── auth.php            # API autentikasi
│   ├── facilities.php      # API fasilitas
│   ├── roads.php           # API jalan
│   ├── areas.php           # API area
│   ├── categories.php      # API kategori
│   ├── profile.php         # API profil desa
│   └── statistics.php      # API statistik
├── assets/
│   ├── css/style.css       # Stylesheet utama
│   └── js/app.js          # JavaScript utama
├── config/
│   ├── config.php          # Konfigurasi aplikasi
│   └── database.php        # Koneksi database
├── database/
│   └── sig_pengkol.sql    # Schema database
├── uploads/                # Folder upload (auto-create)
├── index.php              # Halaman utama
└── README.md              # Dokumentasi
```

## 🚀 Instalasi

### Prasyarat
- Laragon (atau XAMPP/WAMP) dengan PHP 7.4+ dan MySQL
- Browser modern (Chrome, Firefox, Edge)

### Langkah Instalasi

1. **Clone atau copy folder ke Laragon**
   ```
   Letakkan folder WEB_SIG di: C:\laragon\www\WEB_SIG
   ```

2. **Import database**
   - Buka phpMyAdmin: http://localhost/phpmyadmin
   - Buat database baru: `sig_pengkol`
   - Import file: `database/sig_pengkol.sql`

3. **Konfigurasi database** (jika perlu)
   - Edit `config/database.php`
   - Sesuaikan DB_HOST, DB_NAME, DB_USER, DB_PASS

4. **Akses aplikasi**
   - Halaman publik: http://localhost/WEB_SIG
   - Panel admin: http://localhost/WEB_SIG/admin

### Default Login Admin
- **Username:** `admin`
- **Password:** `password`

## 📖 Penggunaan

### Menambah Fasilitas
1. Login ke admin panel
2. Klik menu "Fasilitas"
3. Klik tombol "Tambah Fasilitas" atau klik langsung pada peta
4. Isi form dan pilih lokasi pada peta
5. Simpan

### Menambah Jalan (Polyline)
1. Login ke admin panel
2. Klik menu "Jalan"
3. Klik "Tambah Jalan"
4. Gunakan toolbar polyline pada peta untuk menggambar jalan
5. Isi atribut dan simpan

### Menambah Area (Polygon)
1. Login ke admin panel
2. Klik menu "Area"
3. Klik "Tambah Area"
4. Gunakan toolbar polygon pada peta untuk menggambar area
5. Isi atribut dan simpan

## 🎨 Kategori Fasilitas

| Kategori | Icon | Warna |
|----------|------|-------|
| Pelayanan Publik | 🏢 | Biru |
| Pendidikan | 🎓 | Hijau |
| Kesehatan | 🏥 | Merah |
| Ibadah | 🕌 | Ungu |
| Ekonomi | 🏪 | Orange |
| Olahraga | ⚽ | Cyan |
| Pariwisata | 📷 | Pink |
| Pertanian | 🌱 | Hijau Muda |

## 📱 Responsif

Aplikasi ini fully responsif dan dapat diakses dari:
- Desktop (1024px+)
- Tablet (768px - 1024px)
- Mobile (< 768px)

## 🔒 Keamanan

- Password di-hash menggunakan bcrypt
- Session-based authentication
- Input sanitization
- Prepared statements untuk SQL

## 📝 License

Open Source - Bebas digunakan untuk keperluan pembelajaran dan pengembangan.

## 👨‍💻 Author

SIG Desa Pengkol - Sistem Informasi Geografis untuk Pemerintahan Desa

---

**Catatan:** Koordinat dan data dalam aplikasi ini adalah contoh/sampel. Silakan sesuaikan dengan data sebenarnya dari Desa Pengkol.
