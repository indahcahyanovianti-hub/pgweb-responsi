<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Peta Interaktif';
$activePage = 'map';
$includeLeaflet = true;
require __DIR__ . '/includes/header.php';
?>
<main class="map-page-shell map-page-v4">
  <div class="container map-page-container">
    <header class="map-v4-heading">
      <div class="map-v4-topline"><span>02 / SPATIAL EXPLORER</span><span>SPAB MONITOR · SLEMAN</span></div>
      <div class="map-v4-title-grid">
        <div><div class="map-v4-kicker"><span></span> PETA TEMATIK · DATA 2014—2024</div><h1>Setiap titik punya<br><em>cerita data.</em></h1><p>Telusuri lokasi sekolah, baca simbol berdasarkan kategori ancaman yang tercatat, lalu gunakan legenda sebagai filter langsung pada peta.</p></div>
        <div class="map-v4-stats"><strong>102</strong><span>REKAMAN LOKASI<br>DALAM DATABASE</span><i>WGS 84 · LEAFLET JS</i></div>
      </div>
    </header>

    <section class="map-filter-panel map-filter-panel-v4" aria-label="Pencarian dan filter peta">
      <div class="filter-panel-top"><span>ATUR EKSPLORASI</span><span>FILTER AKAN MEMPERBARUI TITIK DAN LEGENDA</span></div>
      <div class="map-filter-grid">
        <div class="filter-control filter-search"><label for="searchSchool">Cari sekolah</label><input type="search" id="searchSchool" class="form-control" placeholder="Ketik nama sekolah..."></div>
        <div class="filter-control"><label for="filterKapanewon">Kapanewon</label><select id="filterKapanewon" class="form-select"><option value="">Semua kapanewon</option></select></div>
        <div class="filter-control"><label for="filterJenjang">Jenjang</label><select id="filterJenjang" class="form-select"><option value="">Semua jenjang</option></select></div>
        <div class="filter-control"><label for="filterAncaman">Ancaman tercatat</label><select id="filterAncaman" class="form-select"><option value="">Semua kategori</option></select></div>
        <div class="filter-control filter-reset-wrap"><label>&nbsp;</label><button type="button" id="resetFilters" class="btn-filter-reset">Reset filter <span>↺</span></button></div>
      </div>
      <div class="active-filter-row" id="activeFilterChips"><span class="filter-hint">Belum ada filter aktif.</span></div>
    </section>

    <div class="map-workspace-head map-workspace-head-v4">
      <div class="map-live-status"><span class="live-indicator"></span><span id="mapStatus">Memuat data sekolah...</span></div>
      <div class="map-actions"><button type="button" id="fitVisibleSchools" class="map-action-button">Fokus ke hasil <span>⌖</span></button><button type="button" id="resetMapView" class="map-action-button map-action-secondary">Tampilkan semua <span>⤢</span></button></div>
    </div>

    <div class="map-workspace map-workspace-v4">
      <section class="map-main-panel map-main-panel-v4">
        <div class="map-main-topline"><span><b>MAP / 01</b> · PERSEBARAN SEKOLAH SPAB</span><span>OPENSTREETMAP <i>·</i> GEO SERVER WMS</span></div>
        <div id="schoolMap" class="school-map" aria-label="Peta interaktif persebaran SPAB"></div>
        <div class="map-coordinate-bar"><span id="mapCoordinates">KOORDINAT KURSOR: —</span><span>ARAHKAN KURSOR · KLIK MARKER · GUNAKAN ZOOM</span></div>
      </section>

      <aside class="map-inspector map-inspector-v4" aria-label="Legenda simbol dan ringkasan peta">
        <section class="inspector-summary inspector-summary-v4">
          <div class="inspector-label">LOKASI YANG SEDANG TERLIHAT</div>
          <div class="inspector-big-number"><strong id="mapVisibleCount">—</strong><span>/ <b id="mapTotalCount">102</b><small>lokasi sekolah</small></span></div>
          <div class="inspector-summary-bottom"><span id="mapThreatKinds">— kategori ancaman</span><span>MYSQL DATA</span></div>
        </section>

        <section class="inspector-legend inspector-legend-v4" aria-live="polite">
          <div class="inspector-section-head"><div><span class="inspector-label">LEGENDA SIMBOL PETA</span><h2>Warna marker</h2></div><span class="legend-total" id="threatLegendSummary">Memuat...</span></div>
          <p class="legend-instruction">Simbol di bawah sama dengan marker pada peta. Klik satu kategori untuk menyorot lokasinya.</p>
          <div class="legend-marker-key"><span class="legend-key-pin"></span><span>Pin berwarna = kategori pada atribut ancaman</span></div>
          <div class="legend-marker-key legend-cluster-key"><span class="legend-key-cluster">12</span><span>Lingkaran bernomor = kumpulan beberapa lokasi</span></div>
          <div id="threatLegendList" class="threat-legend-list"><div class="threat-legend-empty">Menyiapkan legenda dari data sekolah...</div></div>
          <button type="button" class="legend-clear-button" id="clearThreatLegend">Tampilkan semua kategori <span>↗</span></button>
          <div class="legend-footnote">Warna membedakan nilai kategori pada atribut sumber, bukan menunjukkan tingkat risiko.</div>
        </section>

        <section class="inspector-layers inspector-layers-v4">
          <div class="inspector-label">PENGATURAN LAYER</div>
          <div class="layer-guide-row"><span class="layer-guide-mark layer-mark-school"></span><div><strong>Titik sekolah</strong><small>Rekaman dari MySQL</small></div><span class="layer-guide-state">DATA</span></div>
          <div class="layer-guide-row"><span class="layer-guide-mark layer-mark-boundary"></span><div><strong>Batas administrasi</strong><small>Overlay GeoServer WMS</small></div><span class="layer-guide-state">WMS</span></div>
          <div class="layer-guide-row"><span class="layer-guide-mark layer-mark-official"></span><div><strong>Sebaran SPAB resmi</strong><small>Layer pembanding GeoServer</small></div><span class="layer-guide-state">WMS</span></div>
          <p class="layer-control-hint">Pilih atau matikan layer melalui kontrol di kanan atas peta.</p>
        </section>
      </aside>
    </div>

    <div class="map-interpretation-note map-interpretation-note-v4"><span class="note-mark">i</span><p><strong>Cara membaca legenda.</strong> Bentuk marker pada setiap baris sama dengan simbol yang digunakan di peta. Warna dan huruf membedakan nilai kategori ancaman yang tercatat pada sumber data; keduanya bukan kelas bahaya atau tingkat risiko sekolah.</p></div>
  </div>
</main>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<script src="assets/js/map.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
