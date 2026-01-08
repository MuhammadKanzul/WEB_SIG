<?php
/**
 * Facilities API
 * CRUD operations for facilities (points)
 */

require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

$method = $_SERVER['REQUEST_METHOD'];

// Handle preflight
if ($method === 'OPTIONS') {
    http_response_code(200);
    exit;
}

try {
    switch ($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                getFacility($_GET['id']);
            } else {
                getAllFacilities();
            }
            break;

        case 'POST':
            requireLogin();
            createFacility();
            break;

        case 'PUT':
            requireLogin();
            updateFacility();
            break;

        case 'DELETE':
            requireLogin();
            deleteFacility();
            break;

        default:
            jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}

/**
 * Get all facilities with category info
 */
function getAllFacilities()
{
    $kategori = isset($_GET['kategori']) ? (int) $_GET['kategori'] : null;

    $sql = "SELECT f.*, c.nama as kategori_nama, c.icon, c.warna 
            FROM facilities f 
            JOIN facility_categories c ON f.kategori_id = c.id";

    $params = [];
    if ($kategori) {
        $sql .= " WHERE f.kategori_id = ?";
        $params[] = $kategori;
    }

    $sql .= " ORDER BY c.urutan, f.nama";

    $facilities = fetchAll($sql, $params);

    jsonResponse([
        'success' => true,
        'data' => $facilities,
        'count' => count($facilities)
    ]);
}

/**
 * Get single facility
 */
function getFacility($id)
{
    $sql = "SELECT f.*, c.nama as kategori_nama, c.icon, c.warna 
            FROM facilities f 
            JOIN facility_categories c ON f.kategori_id = c.id 
            WHERE f.id = ?";

    $facility = fetchOne($sql, [$id]);

    if (!$facility) {
        jsonResponse(['success' => false, 'message' => 'Facility not found'], 404);
    }

    jsonResponse(['success' => true, 'data' => $facility]);
}

/**
 * Create new facility
 */
function createFacility()
{
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        $data = $_POST;
    }

    // Validate required fields
    $required = ['nama', 'kategori_id', 'latitude', 'longitude'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            jsonResponse(['success' => false, 'message' => "Field '$field' is required"], 400);
        }
    }

    // Handle file upload
    $foto = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadFile($_FILES['foto'], 'facilities');
        if ($upload['success']) {
            $foto = $upload['filename'];
        }
    }

    $sql = "INSERT INTO facilities (nama, kategori_id, deskripsi, alamat, latitude, longitude, foto, telepon, jam_operasional, created_by) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $id = insertAndGetId($sql, [
        sanitize($data['nama']),
        (int) $data['kategori_id'],
        sanitize($data['deskripsi'] ?? ''),
        sanitize($data['alamat'] ?? ''),
        (float) $data['latitude'],
        (float) $data['longitude'],
        $foto,
        sanitize($data['telepon'] ?? ''),
        sanitize($data['jam_operasional'] ?? ''),
        $_SESSION['user_id']
    ]);

    logActivity('create', 'facilities', $id, null, $data);

    jsonResponse([
        'success' => true,
        'message' => 'Facility created successfully',
        'id' => $id
    ], 201);
}

/**
 * Update facility
 */
function updateFacility()
{
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || empty($data['id'])) {
        jsonResponse(['success' => false, 'message' => 'Invalid data'], 400);
    }

    $id = (int) $data['id'];

    // Get old data for logging
    $oldData = fetchOne("SELECT * FROM facilities WHERE id = ?", [$id]);
    if (!$oldData) {
        jsonResponse(['success' => false, 'message' => 'Facility not found'], 404);
    }

    $sql = "UPDATE facilities SET 
            nama = ?, 
            kategori_id = ?, 
            deskripsi = ?, 
            alamat = ?, 
            latitude = ?, 
            longitude = ?,
            telepon = ?,
            jam_operasional = ?,
            updated_at = NOW()
            WHERE id = ?";

    executeQuery($sql, [
        sanitize($data['nama']),
        (int) $data['kategori_id'],
        sanitize($data['deskripsi'] ?? ''),
        sanitize($data['alamat'] ?? ''),
        (float) $data['latitude'],
        (float) $data['longitude'],
        sanitize($data['telepon'] ?? ''),
        sanitize($data['jam_operasional'] ?? ''),
        $id
    ]);

    logActivity('update', 'facilities', $id, $oldData, $data);

    jsonResponse(['success' => true, 'message' => 'Facility updated successfully']);
}

/**
 * Delete facility
 */
function deleteFacility()
{
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || empty($data['id'])) {
        jsonResponse(['success' => false, 'message' => 'Invalid data'], 400);
    }

    $id = (int) $data['id'];

    // Get old data for logging
    $oldData = fetchOne("SELECT * FROM facilities WHERE id = ?", [$id]);
    if (!$oldData) {
        jsonResponse(['success' => false, 'message' => 'Facility not found'], 404);
    }

    // Delete photo if exists
    if ($oldData['foto'] && file_exists(UPLOAD_DIR . $oldData['foto'])) {
        unlink(UPLOAD_DIR . $oldData['foto']);
    }

    executeQuery("DELETE FROM facilities WHERE id = ?", [$id]);

    logActivity('delete', 'facilities', $id, $oldData, null);

    jsonResponse(['success' => true, 'message' => 'Facility deleted successfully']);
}
