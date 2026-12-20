<?php
require_once __DIR__ . '/../config/database.php';

function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function appPdo(): ?PDO
{
    global $pdo;
    return $pdo instanceof PDO ? $pdo : null;
}

function getDashboardStats(): array
{
    $db = appPdo();
    $empty = ['total' => 0, 'kapanewon' => 0, 'years' => 0, 'latest' => [], 'byKapanewon' => [], 'byAncaman' => []];
    if (!$db) return $empty;

    try {
        $stats = $db->query(
            "SELECT COUNT(*) AS total,
                    COUNT(DISTINCT NULLIF(kapanewon, '')) AS kapanewon,
                    COUNT(DISTINCT NULLIF(tahun, '')) AS years
             FROM spab_schools"
        )->fetch() ?: [];

        $latest = $db->query(
            "SELECT school_name, kapanewon, jenjang, tahun
             FROM spab_schools
             ORDER BY CAST(NULLIF(tahun, '') AS UNSIGNED) DESC, school_name ASC
             LIMIT 5"
        )->fetchAll();

        $byKapanewon = $db->query(
            "SELECT COALESCE(NULLIF(TRIM(kapanewon), ''), 'Tidak diketahui') AS kapanewon,
                    COUNT(*) AS total
             FROM spab_schools
             GROUP BY COALESCE(NULLIF(TRIM(kapanewon), ''), 'Tidak diketahui')
             ORDER BY total DESC, kapanewon ASC
             LIMIT 8"
        )->fetchAll();

        // Kategori ditampilkan sesuai nilai asli pada kolom ancaman, tanpa klasifikasi tambahan.
        $byAncaman = $db->query(
            "SELECT COALESCE(NULLIF(TRIM(ancaman), ''), 'Tidak dicantumkan') AS ancaman,
                    COUNT(*) AS total
             FROM spab_schools
             GROUP BY COALESCE(NULLIF(TRIM(ancaman), ''), 'Tidak dicantumkan')
             ORDER BY total DESC, ancaman ASC
             LIMIT 8"
        )->fetchAll();

        return [
            'total' => (int)($stats['total'] ?? 0),
            'kapanewon' => (int)($stats['kapanewon'] ?? 0),
            'years' => (int)($stats['years'] ?? 0),
            'latest' => $latest,
            'byKapanewon' => $byKapanewon,
            'byAncaman' => $byAncaman,
        ];
    } catch (PDOException $exception) {
        error_log('Dashboard query failed: ' . $exception->getMessage());
        return $empty;
    }
}
