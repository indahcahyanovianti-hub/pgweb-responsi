<?php
$pageTitle = $pageTitle ?? 'SPAB MONITOR';
$activePage = $activePage ?? '';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="SPAB MONITOR menyajikan persebaran dan atribut Satuan Pendidikan Aman Bencana di Kabupaten Sleman melalui WebGIS interaktif.">
  <meta name="theme-color" content="#163f32">
  <title><?= e($pageTitle) ?> | SPAB MONITOR</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=DM+Sans:wght@400;500;600;700;800;900&family=IBM+Plex+Mono:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <?php if (($includeLeaflet ?? false) === true): ?>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css">
  <?php endif; ?>
</head>
<body>
<nav class="navbar navbar-expand-lg site-navbar sticky-top">
  <div class="container nav-container">
    <a class="navbar-brand site-brand" href="index.php" aria-label="SPAB Monitor - Beranda">
      <span class="brand-monogram">S<span>/</span></span>
      <span class="brand-lockup">
        <strong>SPAB MONITOR</strong>
        <small>FIELD ATLAS <i>·</i> SLEMAN</small>
      </span>
    </a>
    <button class="navbar-toggler site-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka navigasi">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center site-nav-list">
        <li class="nav-item"><a class="nav-link <?= $activePage === 'home' ? 'active' : '' ?>" href="index.php"><span>01</span> Beranda</a></li>
        <li class="nav-item"><a class="nav-link <?= $activePage === 'map' ? 'active' : '' ?>" href="map.php"><span>02</span> Peta</a></li>
        <li class="nav-item"><a class="nav-link <?= $activePage === 'data' ? 'active' : '' ?>" href="data.php"><span>03</span> Data sekolah</a></li>
      </ul>
    </div>
  </div>
</nav>
