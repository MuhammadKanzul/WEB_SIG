<?php
/**
 * Areas API
 * CRUD operations for areas (polygons)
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
                getArea($_GET['id']);
            } else {
                getAllAreas();
            }
            break;

        case 'POST':
            requireLogin();
            createArea();
            break;

        case 'PUT':
            requireLogin();
            updateArea();
            break;

        case 'DELETE':
            requireLogin();
            deleteArea();
            break;

        default:
            jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}

/**
 * Get all areas
 */
function getAllAreas()
{
    $jenis = isset($_GET['jenis']) ? sanitize($_GET['jenis']) : null;

    $sql = "SELECT * FROM areas";
    $params = [];

    if ($jenis) {
        $sql .= " WHERE jenis = ?";
        $params[] = $jenis;
    }

    $sql .= " ORDER BY jenis, nama";

    $areas = fetchAll($sql, $params);

    // Parse coordinates JSON
    foreach ($areas as &$area) {
        $area['coordinates'] = json_decode($area['coordinates'], true);
    }

    jsonResponse([
        'success' => true,
        'data' => $areas,
        'count' => count($areas)
    ]);
}

/**
 * Get single area
 */
function getArea($id)
{
    $area = fetchOne("SELECT * FROM areas WHERE id = ?", [$id]);

    if (!$area) {
        jsonResponse(['success' => false, 'message' => 'Area not found'], 404);
    }

    $area['coordinates'] = json_decode($area['coordinates'], true);

    jsonResponse(['success' => true, 'data' => $area]);
}

/**
 * Create new area
 */
function createArea()
{
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        jsonResponse(['success' => false, 'message' => 'Invalid JSON data'], 400);
    }

    // Validate required fields
    if (empty($data['nama']) || empty($data['coordinates'])) {
        jsonResponse(['success' => false, 'message' => 'Name and coordinates are required'], 400);
    }

    // Validate coordinates (at least 3 points for polygon)
    $coordinates = $data['coordinates'];
    if (!is_array($coordinates) || count($coordinates) < 3) {
        jsonResponse(['success' => false, 'message' => 'At least 3 coordinate points are required for polygon'], 400);
    }

    $sql = "INSERT INTO areas (nama, jenis, luas, coordinates, warna, opacity, deskripsi, created_by) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $id = insertAndGetId($sql, [
        sanitize($data['nama']),
        $data['jenis'] ?? 'lainnya',
        $data['luas'] ?? null,
        json_encode($coordinates),
        $data['warna'] ?? '#3388ff',
        $data['opacity'] ?? 0.3,
        sanitize($data['deskripsi'] ?? ''),
        $_SESSION['user_id']
    ]);

    logActivity('create', 'areas', $id, null, $data);

    jsonResponse([
        'success' => true,
        'message' => 'Area created successfully',
        'id' => $id
    ], 201);
}

/**
 * Update area
 */
function updateArea()
{
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || empty($data['id'])) {
        jsonResponse(['success' => false, 'message' => 'Invalid data'], 400);
    }

    $id = (int) $data['id'];

    $oldData = fetchOne("SELECT * FROM areas WHERE id = ?", [$id]);
    if (!$oldData) {
        jsonResponse(['success' => false, 'message' => 'Area not found'], 404);
    }

    $sql = "UPDATE areas SET 
            nama = ?, 
            jenis = ?, 
            luas = ?, 
            coordinates = ?,
            warna = ?,
            opacity = ?,
            deskripsi = ?,
            updated_at = NOW()
            WHERE id = ?";

    executeQuery($sql, [
        sanitize($data['nama']),
        $data['jenis'] ?? 'lainnya',
        $data['luas'] ?? null,
        json_encode($data['coordinates']),
        $data['warna'] ?? '#3388ff',
        $data['opacity'] ?? 0.3,
        sanitize($data['deskripsi'] ?? ''),
        $id
    ]);

    logActivity('update', 'areas', $id, $oldData, $data);

    jsonResponse(['success' => true, 'message' => 'Area updated successfully']);
}

/**
 * Delete area
 */
function deleteArea()
{
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || empty($data['id'])) {
        jsonResponse(['success' => false, 'message' => 'Invalid data'], 400);
    }

    $id = (int) $data['id'];

    $oldData = fetchOne("SELECT * FROM areas WHERE id = ?", [$id]);
    if (!$oldData) {
        jsonResponse(['success' => false, 'message' => 'Area not found'], 404);
    }

    executeQuery("DELETE FROM areas WHERE id = ?", [$id]);

    logActivity('delete', 'areas', $id, $oldData, null);

    jsonResponse(['success' => true, 'message' => 'Area deleted successfully']);
}
