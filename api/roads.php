<?php
/**
 * Roads API
 * CRUD operations for roads (polylines)
 */

require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'OPTIONS') {
    http_response_code(200);
    exit;
}

try {
    switch ($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                getRoad($_GET['id']);
            } else {
                getAllRoads();
            }
            break;

        case 'POST':
            requireLogin();
            createRoad();
            break;

        case 'PUT':
            requireLogin();
            updateRoad();
            break;

        case 'DELETE':
            requireLogin();
            deleteRoad();
            break;

        default:
            jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}

/**
 * Get all roads
 */
function getAllRoads()
{
    $jenis = isset($_GET['jenis']) ? sanitize($_GET['jenis']) : null;

    $sql = "SELECT * FROM roads";
    $params = [];

    if ($jenis) {
        $sql .= " WHERE jenis = ?";
        $params[] = $jenis;
    }

    $sql .= " ORDER BY nama";

    $roads = fetchAll($sql, $params);

    // Parse coordinates JSON
    foreach ($roads as &$road) {
        $road['coordinates'] = json_decode($road['coordinates'], true);
    }

    jsonResponse([
        'success' => true,
        'data' => $roads,
        'count' => count($roads)
    ]);
}

/**
 * Get single road
 */
function getRoad($id)
{
    $road = fetchOne("SELECT * FROM roads WHERE id = ?", [$id]);

    if (!$road) {
        jsonResponse(['success' => false, 'message' => 'Road not found'], 404);
    }

    $road['coordinates'] = json_decode($road['coordinates'], true);

    jsonResponse(['success' => true, 'data' => $road]);
}

/**
 * Create new road
 */
function createRoad()
{
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        jsonResponse(['success' => false, 'message' => 'Invalid JSON data'], 400);
    }

    // Validate required fields
    if (empty($data['nama']) || empty($data['coordinates'])) {
        jsonResponse(['success' => false, 'message' => 'Name and coordinates are required'], 400);
    }

    // Validate coordinates
    $coordinates = $data['coordinates'];
    if (!is_array($coordinates) || count($coordinates) < 2) {
        jsonResponse(['success' => false, 'message' => 'At least 2 coordinate points are required'], 400);
    }

    $sql = "INSERT INTO roads (nama, jenis, panjang, lebar, kondisi, material, coordinates, warna, deskripsi, created_by) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $id = insertAndGetId($sql, [
        sanitize($data['nama']),
        $data['jenis'] ?? 'jalan_desa',
        $data['panjang'] ?? null,
        $data['lebar'] ?? null,
        $data['kondisi'] ?? 'baik',
        $data['material'] ?? 'aspal',
        json_encode($coordinates),
        $data['warna'] ?? '#3388ff',
        sanitize($data['deskripsi'] ?? ''),
        $_SESSION['user_id']
    ]);

    logActivity('create', 'roads', $id, null, $data);

    jsonResponse([
        'success' => true,
        'message' => 'Road created successfully',
        'id' => $id
    ], 201);
}

/**
 * Update road
 */
function updateRoad()
{
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || empty($data['id'])) {
        jsonResponse(['success' => false, 'message' => 'Invalid data'], 400);
    }

    $id = (int) $data['id'];

    $oldData = fetchOne("SELECT * FROM roads WHERE id = ?", [$id]);
    if (!$oldData) {
        jsonResponse(['success' => false, 'message' => 'Road not found'], 404);
    }

    $sql = "UPDATE roads SET 
            nama = ?, 
            jenis = ?, 
            panjang = ?, 
            lebar = ?, 
            kondisi = ?,
            material = ?,
            coordinates = ?,
            warna = ?,
            deskripsi = ?,
            updated_at = NOW()
            WHERE id = ?";

    executeQuery($sql, [
        sanitize($data['nama']),
        $data['jenis'] ?? 'jalan_desa',
        $data['panjang'] ?? null,
        $data['lebar'] ?? null,
        $data['kondisi'] ?? 'baik',
        $data['material'] ?? 'aspal',
        json_encode($data['coordinates']),
        $data['warna'] ?? '#3388ff',
        sanitize($data['deskripsi'] ?? ''),
        $id
    ]);

    logActivity('update', 'roads', $id, $oldData, $data);

    jsonResponse(['success' => true, 'message' => 'Road updated successfully']);
}

/**
 * Delete road
 */
function deleteRoad()
{
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || empty($data['id'])) {
        jsonResponse(['success' => false, 'message' => 'Invalid data'], 400);
    }

    $id = (int) $data['id'];

    $oldData = fetchOne("SELECT * FROM roads WHERE id = ?", [$id]);
    if (!$oldData) {
        jsonResponse(['success' => false, 'message' => 'Road not found'], 404);
    }

    executeQuery("DELETE FROM roads WHERE id = ?", [$id]);

    logActivity('delete', 'roads', $id, $oldData, null);

    jsonResponse(['success' => true, 'message' => 'Road deleted successfully']);
}
