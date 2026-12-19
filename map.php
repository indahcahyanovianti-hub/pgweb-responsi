<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Peta Interaktif';
$activePage = 'map';
$includeLeaflet = true;
require __DIR__ . '/includes/header.php';
?>
<main class="container page-container">
  <div class="page-intro"><div class="eyebrow">EKSPLORASI SPASIAL</div><h1>Peta interaktif SPAB</h1><p>Telusuri lokasi satuan pendidikan, pilih wilayah, dan buka informasi setiap titik pada peta.</p></div>
  <div class="map-toolbar card-panel mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-lg-5"><label for="searchSchool" class="form-label">Cari sekolah</label><input type="search" id="searchSchool" class="form-control" placeholder="Ketik nama sekolah..."></div>
      <div class="col-sm-6 col-lg-3"><label for="filterKapanewon" class="form-label">Kapanewon</label><select id="filterKapanewon" class="form-select"><option value="">Semua kapanewon</option></select></div>
      <div class="col-sm-6 col-lg-2"><label for="filterJenjang" class="form-label">Jenjang</label><select id="filterJenjang" class="form-select"><option value="">Semua jenjang</option></select></div>
      <div class="col-lg-2"><button type="button" id="resetFilters" class="btn btn-outline-dark w-100">Reset filter</button></div>
    </div>
  </div>
  <div class="map-meta d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2"><span id="mapStatus">Memuat data sekolah...</span><span class="small text-secondary">Sumber titik: MySQL · Layer pembanding: GeoServer WMS</span></div>
  <div id="schoolMap" class="school-map" aria-label="Peta interaktif persebaran SPAB"></div>
  <div class="map-note mt-3"><strong>Catatan:</strong> Layer WMS resmi dapat diaktifkan melalui kontrol layer di kanan atas peta. Titik sekolah utama ditampilkan dari tabel MySQL agar informasi pada peta dan tabel aplikasi berasal dari basis data yang sama.</div>
</main>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<script src="assets/js/map.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
