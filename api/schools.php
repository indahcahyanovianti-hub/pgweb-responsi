<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
require_once __DIR__ . '/../includes/functions.php';
$db = appPdo();
if (!$db) {
    http_response_code(503);
    echo json_encode(['success' => false, 'message' => 'Database belum terhubung. Periksa config/database.php.']);
    exit;
}
try {
    $stmt = $db->query(
        "SELECT id, school_name, kapanewon, kalurahan, dusun, jenjang, status_sekolah,
                tahun, sumber_dana, ancaman, sumber_data, latitude, longitude
         FROM spab_schools
         WHERE latitude IS NOT NULL AND longitude IS NOT NULL
         ORDER BY school_name ASC"
    );
    $rows = $stmt->fetchAll();
    foreach ($rows as &$row) {
        $row['latitude'] = (float)$row['latitude'];
        $row['longitude'] = (float)$row['longitude'];
    }
    unset($row);
    echo json_encode(['success' => true, 'count' => count($rows), 'data' => $rows], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
} catch (PDOException $exception) {
    error_log('API schools error: ' . $exception->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Gagal membaca data sekolah.']);
}
