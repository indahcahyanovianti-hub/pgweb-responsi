<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Peta Interaktif';
$activePage = 'map';
$includeLeaflet = true;
require __DIR__ . '/includes/header.php';
?>
<main class="container page-container">
  <div class="page-intro"><div class="eyebrow">EKSPLORASI SPASIAL</div><h1>Peta interaktif SPAB</h1><p>Telusuri lokasi sekolah dan lihat perbedaan kategori ancaman melalui warna penanda serta informasi pada setiap titik.</p></div>
  <div class="map-toolbar card-panel mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-md-6 col-lg-4"><label for="searchSchool" class="form-label">Cari sekolah</label><input type="search" id="searchSchool" class="form-control" placeholder="Ketik nama sekolah..."></div>
      <div class="col-sm-6 col-lg-2"><label for="filterKapanewon" class="form-label">Kapanewon</label><select id="filterKapanewon" class="form-select"><option value="">Semua kapanewon</option></select></div>
      <div class="col-sm-6 col-lg-2"><label for="filterJenjang" class="form-label">Jenjang</label><select id="filterJenjang" class="form-select"><option value="">Semua jenjang</option></select></div>
      <div class="col-sm-6 col-lg-2"><label for="filterAncaman" class="form-label">Ancaman tercatat</label><select id="filterAncaman" class="form-select"><option value="">Semua kategori</option></select></div>
      <div class="col-sm-6 col-lg-2"><button type="button" id="resetFilters" class="btn btn-outline-dark w-100">Reset filter</button></div>
    </div>
  </div>
  <div class="small text-secondary mb-3">Warna simbol dan isi pop-up mengikuti kategori ancaman yang tercatat pada atribut sumber. Warna tidak menunjukkan tingkat risiko sekolah.</div>
  <div class="map-meta d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2"><span id="mapStatus">Memuat data sekolah...</span><span class="small text-secondary">Sumber titik: MySQL · Layer pembanding: GeoServer WMS</span></div>
  <div id="schoolMap" class="school-map" aria-label="Peta interaktif persebaran SPAB"></div>
  <section class="threat-legend-panel mt-3" aria-live="polite">
    <div class="threat-legend-heading">
      <div>
        <div class="eyebrow">LEGENDA TEMATIK</div>
        <h2 class="h5 fw-bold mt-2 mb-1">Kategori ancaman yang tercatat</h2>
        <p class="small text-secondary mb-0">Warna penanda membedakan isi atribut ancaman pada setiap rekaman.</p>
      </div>
      <span id="threatLegendSummary" class="threat-legend-summary">Memuat kategori...</span>
    </div>
    <div id="threatLegendList" class="threat-legend-list"><div class="threat-legend-empty">Menyiapkan legenda dari data sekolah...</div></div>
  </section>
  <div class="map-note mt-3"><strong>Catatan interpretasi:</strong> warna hanya berfungsi membedakan kategori ancaman yang tertulis pada dataset, bukan kelas bahaya atau tingkat risiko sekolah. Gunakan kontrol layer di kanan atas untuk mengganti peta dasar dan mengaktifkan layer GeoServer WMS.</div>
</main>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<script src="assets/js/map.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
