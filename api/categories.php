<?php
/**
 * Categories API
 * Get facility categories
 */

require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

try {
    $categories = fetchAll("SELECT * FROM facility_categories ORDER BY urutan");

    jsonResponse([
        'success' => true,
        'data' => $categories
    ]);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}
