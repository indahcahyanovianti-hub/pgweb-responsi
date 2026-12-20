<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Beranda';
$activePage = 'home';
$stats = getDashboardStats();
$dbReady = appPdo() !== null;
require __DIR__ . '/includes/header.php';
?>
<main>
  <section class="hero-section">
    <div class="container hero-inner">
      <div class="row align-items-center g-5">
        <div class="col-lg-7">
          <div class="eyebrow"><span class="eyebrow-dot"></span> WEBGIS TEMATIK · KABUPATEN SLEMAN</div>
          <h1 class="hero-title">Pantau persebaran<br><span>sekolah SPAB.</span></h1>
          <p class="hero-copy">Jelajahi persebaran Satuan Pendidikan Aman Bencana (SPAB) di Kabupaten Sleman melalui peta interaktif, ringkasan tiap kapanewon, dan tabel sekolah yang terintegrasi.</p>
          <div class="d-flex flex-wrap gap-3 mt-4">
            <a class="btn btn-primary btn-lg rounded-pill px-4" href="map.php">Jelajahi Peta <span aria-hidden="true">→</span></a>
            <a class="btn btn-outline-dark btn-lg rounded-pill px-4" href="data.php">Lihat Data</a>
          </div>
          <p class="hero-footnote mt-4">Data sumber mencakup satuan pendidikan yang dibentuk pada periode 2014–2024.</p>
          <p class="small text-secondary mt-2 mb-0">Dikembangkan oleh <strong class="text-dark">Indah Cahya Novianti</strong> · NIM 25/565798/SV/26994 · Proyek Responsi PGWEB 2026</p>
        </div>
        <div class="col-lg-5">
          <div class="hero-visual">
            <div class="visual-chip chip-one">Sleman, DIY</div>
            <div class="visual-map">
              <div class="map-grid"></div>
              <svg class="sleman-shape" viewBox="0 0 360 330" role="img" aria-label="Ilustrasi bentuk wilayah Sleman dengan titik sekolah">
                <path d="M177 14 L218 25 L232 52 L269 58 L278 89 L315 106 L302 140 L329 169 L309 200 L319 227 L282 237 L270 270 L238 280 L217 311 L181 294 L157 315 L130 289 L91 294 L78 264 L45 252 L52 219 L28 195 L49 166 L36 137 L69 118 L73 84 L108 75 L119 45 L151 51 Z" fill="#dcefe8" stroke="#458b77" stroke-width="3" stroke-linejoin="round"/>
                <path d="M177 14 L181 294 M73 84 L309 200 M49 166 L282 237 M108 75 L238 280" stroke="#a5cdbd" stroke-width="1.5" stroke-dasharray="4 6" fill="none"/>
                <g fill="#176c57" stroke="#fff" stroke-width="3">
                  <circle cx="177" cy="67" r="7"/><circle cx="136" cy="109" r="7"/><circle cx="218" cy="120" r="7"/><circle cx="91" cy="168" r="7"/><circle cx="161" cy="178" r="7"/><circle cx="248" cy="195" r="7"/><circle cx="122" cy="238" r="7"/><circle cx="205" cy="258" r="7"/><circle cx="278" cy="145" r="7"/>
                </g>
              </svg>
              <div class="map-label label-top">UTARA</div><div class="map-label label-bottom">SELATAN</div>
            </div>
            <div class="visual-chip chip-two"><span class="pulse-dot"></span> Peta persebaran SPAB</div>
            <div class="visual-caption">INFORMASI GEOSPASIAL<br><strong>KABUPATEN SLEMAN</strong></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="container stats-wrap">
    <?php if (!$dbReady): ?>
      <div class="alert alert-warning rounded-4 border-0 mb-4">Database belum terhubung. Buat database melalui `database.sql`, lalu jalankan `import_spab.php` untuk mengisi data awal.</div>
    <?php elseif ($stats['total'] === 0): ?>
      <div class="alert alert-info rounded-4 border-0 mb-4">Database sudah terhubung, tetapi belum memiliki data. Jalankan `import_spab.php` satu kali untuk mengambil data dari sumber resmi.</div>
    <?php endif; ?>
    <div class="row g-3">
      <div class="col-6 col-lg-4"><div class="stat-card"><div class="stat-icon">◎</div><div class="stat-value"><?= number_format($stats['total']) ?></div><div class="stat-label">Satuan pendidikan dalam database</div></div></div>
      <div class="col-6 col-lg-4"><div class="stat-card"><div class="stat-icon">⌖</div><div class="stat-value"><?= number_format($stats['kapanewon']) ?></div><div class="stat-label">Kapanewon tercatat</div></div></div>
      <div class="col-12 col-lg-4"><div class="stat-card"><div class="stat-icon">◷</div><div class="stat-value"><?= number_format($stats['years']) ?></div><div class="stat-label">Variasi tahun pembentukan</div></div></div>
    </div>
  </section>

  <section class="container content-section">
    <div class="section-heading d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
      <div><div class="eyebrow">RINGKASAN WILAYAH</div><h2>Bagaimana persebaran SPAB di setiap kapanewon?</h2><p>Grafik berikut merangkum jumlah satuan pendidikan SPAB yang tercatat pada dataset di setiap kapanewon.</p></div>
      <a class="text-link" href="map.php">Buka WebGIS <span>→</span></a>
    </div>
    <?php if ($stats['byKapanewon']):
      $maxByKapanewon = max(array_map(static fn($item) => (int)$item['total'], $stats['byKapanewon']));
    ?>
      <div class="distribution-card mt-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
          <div><h3 class="h5 fw-bold mb-1">Jumlah SPAB per kapanewon</h3><p class="small text-secondary mb-0">Berdasarkan rekaman yang tersedia dalam dataset sumber.</p></div>
          <span class="small text-secondary">8 wilayah teratas</span>
        </div>
        <?php foreach ($stats['byKapanewon'] as $item):
          $barWidth = $maxByKapanewon > 0 ? round(((int)$item['total'] / $maxByKapanewon) * 100, 1) : 0;
        ?>
          <div class="distribution-row">
            <div class="distribution-label"><span><?= e($item['kapanewon']) ?></span><strong><?= number_format((int)$item['total']) ?></strong></div>
            <div class="distribution-track"><div class="distribution-bar" style="width: <?= $barWidth ?>%"></div></div>
          </div>
        <?php endforeach; ?>
        <p class="small text-secondary mt-3 mb-0">Jumlah rekaman SPAB bukan persentase dari seluruh sekolah dan tidak menunjukkan tingkat risiko atau jaminan keamanan suatu wilayah.</p>
      </div>
    <?php else: ?>
      <div class="empty-state mt-4">Ringkasan persebaran per kapanewon akan muncul setelah data berhasil diimpor.</div>
    <?php endif; ?>

    <?php if ($stats['byAncaman']):
      $maxByAncaman = max(array_map(static fn($item) => (int)$item['total'], $stats['byAncaman']));
    ?>
      <div class="distribution-card mt-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
          <div>
            <div class="eyebrow">ATRIBUT DATA</div>
            <h3 class="h5 fw-bold mt-2 mb-1">Jenis ancaman yang tercatat</h3>
            <p class="small text-secondary mb-0">Pengelompokan berdasarkan nilai pada kolom ancaman di dataset sumber.</p>
          </div>
          <span class="small text-secondary">Maksimal 8 kategori terbanyak</span>
        </div>
        <?php foreach ($stats['byAncaman'] as $item):
          $barWidth = $maxByAncaman > 0 ? round(((int)$item['total'] / $maxByAncaman) * 100, 1) : 0;
        ?>
          <div class="distribution-row">
            <div class="distribution-label"><span><?= e($item['ancaman']) ?></span><strong><?= number_format((int)$item['total']) ?></strong></div>
            <div class="distribution-track"><div class="distribution-bar threat-distribution-bar" style="width: <?= $barWidth ?>%"></div></div>
          </div>
        <?php endforeach; ?>
        <p class="small text-secondary mt-3 mb-0">Kategori mengikuti pencatatan sumber data. Jumlah rekaman tidak menunjukkan tingkat risiko, intensitas ancaman, maupun jaminan keamanan sekolah.</p>
      </div>
    <?php endif; ?>

    <div class="row g-3 mt-4">
      <div class="col-md-4"><div class="feature-card"><div class="feature-number">01</div><h3>Pemetaan lokasi</h3><p>Jelajahi persebaran satuan pendidikan melalui peta interaktif berbasis LeafletJS.</p></div></div>
      <div class="col-md-4"><div class="feature-card"><div class="feature-number">02</div><h3>Perbandingan wilayah</h3><p>Lihat jumlah rekaman SPAB per kapanewon sebagai ringkasan persebaran dataset.</p></div></div>
      <div class="col-md-4"><div class="feature-card"><div class="feature-number">03</div><h3>Informasi sekolah</h3><p>Telusuri nama sekolah, wilayah administratif, jenjang, status, tahun, dan atribut yang tersedia.</p></div></div>
    </div>
  </section>

  <section class="container content-section pb-5">
    <div class="section-heading"><div class="eyebrow">DATA TERBARU</div><h2>Contoh satuan pendidikan.</h2></div>
    <?php if ($stats['latest']): ?>
      <div class="table-responsive data-preview"><table class="table align-middle mb-0"><thead><tr><th>Nama sekolah</th><th>Kapanewon</th><th>Jenjang</th><th>Tahun</th></tr></thead><tbody>
      <?php foreach ($stats['latest'] as $row): ?><tr><td class="fw-semibold"><?= e($row['school_name']) ?></td><td><?= e($row['kapanewon']) ?></td><td><?= e($row['jenjang']) ?></td><td><?= e($row['tahun']) ?></td></tr><?php endforeach; ?>
      </tbody></table></div>
    <?php else: ?>
      <div class="empty-state">Contoh data akan tampil setelah proses impor berhasil dijalankan.</div>
    <?php endif; ?>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
