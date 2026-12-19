<?php
/**
 * Import data SPAB dari WFS Geoportal Sleman ke MySQL.
 * Jalankan melalui localhost sekali setelah database.sql diimpor.
 * Hapus/nonaktifkan file ini setelah proses impor selesai.
 */
ini_set('max_execution_time', '300');
require_once __DIR__ . '/includes/functions.php';

if (PHP_SAPI !== 'cli') {
    $remote = $_SERVER['REMOTE_ADDR'] ?? '';
    if (!in_array($remote, ['127.0.0.1', '::1'], true)) {
        http_response_code(403);
        exit('Akses hanya diperbolehkan dari komputer lokal.');
    }
}

$db = appPdo();
if (!$db) {
    http_response_code(500);
    exit('Koneksi MySQL gagal. Periksa config/database.php dan pastikan database.sql sudah diimpor.');
}

$wfsUrl = 'https://geoportal.slemankab.go.id/geoserver/ows?' . http_build_query([
    'service' => 'WFS',
    'version' => '1.0.0',
    'request' => 'GetFeature',
    'typeName' => 'geonode:spab_sleman_2024',
    'outputFormat' => 'application/json',
    'srsName' => 'EPSG:9489',
]);

function fetchRemoteJson(string $url): array
{
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_CONNECTTIMEOUT => 20,
            CURLOPT_TIMEOUT => 90,
            CURLOPT_USERAGENT => 'PetaSPABSleman/1.0 (educational WebGIS project)',
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $body = curl_exec($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        if ($body === false || $status >= 400) {
            throw new RuntimeException('Gagal mengambil WFS. HTTP ' . $status . '. ' . $error);
        }
    } else {
        $context = stream_context_create(['http' => [
            'timeout' => 90,
            'header' => "User-Agent: PetaSPABSleman/1.0\r\n",
        ]]);
        $body = @file_get_contents($url, false, $context);
        if ($body === false) throw new RuntimeException('Tidak dapat menghubungi layanan WFS. Aktifkan ekstensi cURL atau periksa koneksi internet.');
    }

    $json = json_decode($body, true);
    if (!is_array($json) || !isset($json['features']) || !is_array($json['features'])) {
        throw new RuntimeException('Respons WFS bukan GeoJSON FeatureCollection yang valid. Respons awal: ' . substr(strip_tags($body), 0, 250));
    }
    return $json;
}

/** Konversi koordinat UTM zona 49S (EPSG:9489) menjadi longitude/latitude. */
function utm49sToLonLat(float $easting, float $northing): array
{
    $a = 6378137.0;
    $eccSquared = 0.0066943799901413165;
    $eccPrimeSquared = $eccSquared / (1 - $eccSquared);
    $k0 = 0.9996;
    $x = $easting - 500000.0;
    $y = $northing - 10000000.0;
    $m = $y / $k0;
    $mu = $m / ($a * (1 - $eccSquared / 4 - 3 * $eccSquared ** 2 / 64 - 5 * $eccSquared ** 3 / 256));
    $e1 = (1 - sqrt(1 - $eccSquared)) / (1 + sqrt(1 - $eccSquared));
    $j1 = 3 * $e1 / 2 - 27 * $e1 ** 3 / 32;
    $j2 = 21 * $e1 ** 2 / 16 - 55 * $e1 ** 4 / 32;
    $j3 = 151 * $e1 ** 3 / 96;
    $j4 = 1097 * $e1 ** 4 / 512;
    $fp = $mu + $j1 * sin(2 * $mu) + $j2 * sin(4 * $mu) + $j3 * sin(6 * $mu) + $j4 * sin(8 * $mu);
    $sinFp = sin($fp);
    $cosFp = cos($fp);
    $tanFp = tan($fp);
    $c1 = $eccPrimeSquared * $cosFp ** 2;
    $t1 = $tanFp ** 2;
    $n1 = $a / sqrt(1 - $eccSquared * $sinFp ** 2);
    $r1 = $a * (1 - $eccSquared) / (1 - $eccSquared * $sinFp ** 2) ** 1.5;
    $d = $x / ($n1 * $k0);
    $latitude = $fp - ($n1 * $tanFp / $r1) * (
        $d ** 2 / 2
        - (5 + 3 * $t1 + 10 * $c1 - 4 * $c1 ** 2 - 9 * $eccPrimeSquared) * $d ** 4 / 24
        + (61 + 90 * $t1 + 298 * $c1 + 45 * $t1 ** 2 - 252 * $eccPrimeSquared - 3 * $c1 ** 2) * $d ** 6 / 720
    );
    $centralMeridian = deg2rad(111.0);
    $longitude = $centralMeridian + (
        $d - (1 + 2 * $t1 + $c1) * $d ** 3 / 6
        + (5 - 2 * $c1 + 28 * $t1 - 3 * $c1 ** 2 + 8 * $eccPrimeSquared + 24 * $t1 ** 2) * $d ** 5 / 120
    ) / $cosFp;
    return [rad2deg($longitude), rad2deg($latitude)];
}

try {
    $collection = fetchRemoteJson($wfsUrl);
    $features = $collection['features'];
    if (count($features) === 0) throw new RuntimeException('WFS berhasil diakses, tetapi tidak mengembalikan fitur.');

    $sql = "INSERT INTO spab_schools
      (source_id, school_name, kapanewon, kalurahan, dusun, jenjang, status_sekolah, tahun, sumber_dana, ancaman, sumber_data, longitude, latitude, raw_properties)
      VALUES (:source_id, :school_name, :kapanewon, :kalurahan, :dusun, :jenjang, :status_sekolah, :tahun, :sumber_dana, :ancaman, :sumber_data, :longitude, :latitude, :raw_properties)
      ON DUPLICATE KEY UPDATE
        school_name=VALUES(school_name), kapanewon=VALUES(kapanewon), kalurahan=VALUES(kalurahan), dusun=VALUES(dusun),
        jenjang=VALUES(jenjang), status_sekolah=VALUES(status_sekolah), tahun=VALUES(tahun), sumber_dana=VALUES(sumber_dana),
        ancaman=VALUES(ancaman), sumber_data=VALUES(sumber_data), longitude=VALUES(longitude), latitude=VALUES(latitude), raw_properties=VALUES(raw_properties)";
    $stmt = $db->prepare($sql);
    $db->beginTransaction();
    $imported = 0;

    foreach ($features as $feature) {
        $properties = $feature['properties'] ?? [];
        $coordinates = $feature['geometry']['coordinates'] ?? null;
        if (!is_array($coordinates) || count($coordinates) < 2) continue;
        $x = (float)$coordinates[0];
        $y = (float)$coordinates[1];

        // Jika WFS sewaktu-waktu mengembalikan koordinat geografis, gunakan langsung.
        if (abs($x) <= 180 && abs($y) <= 90) {
            $longitude = $x;
            $latitude = $y;
        } else {
            [$longitude, $latitude] = utm49sToLonLat($x, $y);
        }

        if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) continue;
        $sourceId = (string)($feature['id'] ?? ($properties['ogc_fid'] ?? ''));
        if ($sourceId === '') $sourceId = 'spab-' . md5(json_encode($properties));
        $schoolName = trim((string)($properties['namobj'] ?? ''));
        if ($schoolName === '') $schoolName = 'Nama sekolah tidak tersedia';

        $stmt->execute([
            ':source_id' => $sourceId,
            ':school_name' => $schoolName,
            ':kapanewon' => trim((string)($properties['wadmkc'] ?? '')),
            ':kalurahan' => trim((string)($properties['wadmkd'] ?? '')),
            ':dusun' => trim((string)($properties['dusun'] ?? '')),
            ':jenjang' => trim((string)($properties['bentuk_pen'] ?? '')),
            ':status_sekolah' => trim((string)($properties['status_pen'] ?? '')),
            ':tahun' => trim((string)($properties['tahun'] ?? '')),
            ':sumber_dana' => trim((string)($properties['sbr_dana'] ?? '')),
            ':ancaman' => trim((string)($properties['ancaman'] ?? '')),
            ':sumber_data' => trim((string)($properties['sumber'] ?? '')),
            ':longitude' => $longitude,
            ':latitude' => $latitude,
            ':raw_properties' => json_encode($properties, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE),
        ]);
        $imported++;
    }
    $db->commit();

    $total = (int)$db->query('SELECT COUNT(*) FROM spab_schools')->fetchColumn();
    $message = "Impor selesai. {$imported} fitur diproses. Total rekaman dalam tabel: {$total}.";
} catch (Throwable $exception) {
    if ($db->inTransaction()) $db->rollBack();
    http_response_code(500);
    $message = 'Impor gagal: ' . $exception->getMessage();
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Impor Data SPAB</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="bg-light"><main class="container py-5"><div class="card border-0 shadow-sm rounded-4"><div class="card-body p-4"><h1 class="h4">Impor Data SPAB Sleman</h1><p><?= e($message) ?></p><a href="index.php" class="btn btn-success">Kembali ke aplikasi</a><p class="small text-secondary mt-3 mb-0">Setelah impor selesai, hapus atau nonaktifkan file import_spab.php untuk mencegah impor ulang oleh pengguna lain.</p></div></div></main></body></html>
