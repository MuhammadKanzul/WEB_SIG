<?php
/**
 * Village Profile API
 * Get and update village profile
 */

require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, PUT');
header('Access-Control-Allow-Headers: Content-Type');

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'OPTIONS') {
    http_response_code(200);
    exit;
}

try {
    switch ($method) {
        case 'GET':
            getProfile();
            break;

        case 'PUT':
            requireLogin();
            updateProfile();
            break;

        default:
            jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}

/**
 * Get village profile
 */
function getProfile()
{
    $profile = fetchOne("SELECT * FROM village_profile LIMIT 1");

    if (!$profile) {
        jsonResponse(['success' => false, 'message' => 'Profile not found'], 404);
    }

    // Calculate total population
    $profile['jumlah_penduduk_total'] = $profile['jumlah_penduduk_laki'] + $profile['jumlah_penduduk_perempuan'];

    jsonResponse(['success' => true, 'data' => $profile]);
}

/**
 * Update village profile
 */
function updateProfile()
{
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        jsonResponse(['success' => false, 'message' => 'Invalid data'], 400);
    }

    $profile = fetchOne("SELECT * FROM village_profile LIMIT 1");

    if (!$profile) {
        jsonResponse(['success' => false, 'message' => 'Profile not found'], 404);
    }

    $sql = "UPDATE village_profile SET 
            nama_desa = ?,
            kecamatan = ?,
            kabupaten = ?,
            provinsi = ?,
            kode_pos = ?,
            luas_wilayah = ?,
            jumlah_penduduk_laki = ?,
            jumlah_penduduk_perempuan = ?,
            jumlah_kk = ?,
            jumlah_rt = ?,
            jumlah_rw = ?,
            jumlah_dusun = ?,
            sejarah = ?,
            visi = ?,
            misi = ?,
            deskripsi = ?,
            alamat_kantor = ?,
            telepon = ?,
            email = ?,
            website = ?,
            peta_center_lat = ?,
            peta_center_lng = ?,
            peta_zoom = ?
            WHERE id = ?";

    executeQuery($sql, [
        sanitize($data['nama_desa'] ?? $profile['nama_desa']),
        sanitize($data['kecamatan'] ?? $profile['kecamatan']),
        sanitize($data['kabupaten'] ?? $profile['kabupaten']),
        sanitize($data['provinsi'] ?? $profile['provinsi']),
        sanitize($data['kode_pos'] ?? $profile['kode_pos']),
        $data['luas_wilayah'] ?? $profile['luas_wilayah'],
        (int) ($data['jumlah_penduduk_laki'] ?? $profile['jumlah_penduduk_laki']),
        (int) ($data['jumlah_penduduk_perempuan'] ?? $profile['jumlah_penduduk_perempuan']),
        (int) ($data['jumlah_kk'] ?? $profile['jumlah_kk']),
        (int) ($data['jumlah_rt'] ?? $profile['jumlah_rt']),
        (int) ($data['jumlah_rw'] ?? $profile['jumlah_rw']),
        (int) ($data['jumlah_dusun'] ?? $profile['jumlah_dusun']),
        sanitize($data['sejarah'] ?? $profile['sejarah']),
        sanitize($data['visi'] ?? $profile['visi']),
        sanitize($data['misi'] ?? $profile['misi']),
        sanitize($data['deskripsi'] ?? $profile['deskripsi']),
        sanitize($data['alamat_kantor'] ?? $profile['alamat_kantor']),
        sanitize($data['telepon'] ?? $profile['telepon']),
        sanitize($data['email'] ?? $profile['email']),
        sanitize($data['website'] ?? $profile['website']),
        (float) ($data['peta_center_lat'] ?? $profile['peta_center_lat']),
        (float) ($data['peta_center_lng'] ?? $profile['peta_center_lng']),
        (int) ($data['peta_zoom'] ?? $profile['peta_zoom']),
        $profile['id']
    ]);

    logActivity('update', 'village_profile', $profile['id'], $profile, $data);

    jsonResponse(['success' => true, 'message' => 'Profile updated successfully']);
}
