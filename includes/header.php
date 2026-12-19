<?php
$pageTitle = $pageTitle ?? 'SPAB MONITOR';
$activePage = $activePage ?? '';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="WebGIS persebaran Satuan Pendidikan Aman Bencana di Kabupaten Sleman.">
  <title><?= e($pageTitle) ?> | SPAB MONITOR</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <?php if (($includeLeaflet ?? false) === true): ?>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css">
  <?php endif; ?>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
  <div class="container py-1">
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
      <span class="brand-mark">PS</span>
      <span class="brand-name">SPAB <span>MONITOR</span></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link <?= $activePage === 'home' ? 'active' : '' ?>" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link <?= $activePage === 'map' ? 'active' : '' ?>" href="map.php">Peta Interaktif</a></li>
        <li class="nav-item"><a class="nav-link <?= $activePage === 'data' ? 'active' : '' ?>" href="data.php">Data Sekolah</a></li>
        <li class="nav-item ms-lg-2"><a class="btn btn-dark btn-sm px-3 rounded-pill" href="map.php">Jelajahi Peta <span aria-hidden="true">↗</span></a></li>
      </ul>
    </div>
  </div>
</nav>
