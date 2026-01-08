<?php
/**
 * Statistics API
 * Get statistics for dashboard
 */

require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

try {
    // Facilities count by category
    $facilitiesByCategory = fetchAll("
        SELECT c.id, c.nama, c.icon, c.warna, COUNT(f.id) as jumlah 
        FROM facility_categories c 
        LEFT JOIN facilities f ON c.id = f.kategori_id 
        GROUP BY c.id 
        ORDER BY c.urutan
    ");

    // Total facilities
    $totalFacilities = fetchOne("SELECT COUNT(*) as total FROM facilities")['total'];

    // Total roads
    $totalRoads = fetchOne("SELECT COUNT(*) as total FROM roads")['total'];

    // Total road length
    $totalRoadLength = fetchOne("SELECT COALESCE(SUM(panjang), 0) as total FROM roads")['total'];

    // Total areas
    $totalAreas = fetchOne("SELECT COUNT(*) as total FROM areas")['total'];

    // Roads by type
    $roadsByType = fetchAll("
        SELECT jenis, COUNT(*) as jumlah, COALESCE(SUM(panjang), 0) as total_panjang 
        FROM roads 
        GROUP BY jenis
    ");

    // Areas by type
    $areasByType = fetchAll("
        SELECT jenis, COUNT(*) as jumlah, COALESCE(SUM(luas), 0) as total_luas 
        FROM areas 
        GROUP BY jenis
    ");

    // Village profile summary
    $profile = fetchOne("SELECT nama_desa, jumlah_penduduk_laki, jumlah_penduduk_perempuan, jumlah_kk FROM village_profile LIMIT 1");

    jsonResponse([
        'success' => true,
        'data' => [
            'facilities' => [
                'total' => (int) $totalFacilities,
                'by_category' => $facilitiesByCategory
            ],
            'roads' => [
                'total' => (int) $totalRoads,
                'total_length' => (float) $totalRoadLength,
                'by_type' => $roadsByType
            ],
            'areas' => [
                'total' => (int) $totalAreas,
                'by_type' => $areasByType
            ],
            'population' => [
                'male' => (int) ($profile['jumlah_penduduk_laki'] ?? 0),
                'female' => (int) ($profile['jumlah_penduduk_perempuan'] ?? 0),
                'total' => (int) (($profile['jumlah_penduduk_laki'] ?? 0) + ($profile['jumlah_penduduk_perempuan'] ?? 0)),
                'households' => (int) ($profile['jumlah_kk'] ?? 0)
            ]
        ]
    ]);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}
