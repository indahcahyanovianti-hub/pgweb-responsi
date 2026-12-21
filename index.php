<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Beranda';
$activePage = 'home';
$stats = getDashboardStats();
$dbReady = appPdo() !== null;
$topThreats = array_slice($stats['byAncaman'], 0, 5);
$maxThreat = $topThreats ? max(array_map(static fn($item) => (int)$item['total'], $topThreats)) : 0;
$topRegions = array_slice($stats['byKapanewon'], 0, 6);
$maxRegion = $topRegions ? max(array_map(static fn($item) => (int)$item['total'], $topRegions)) : 0;
require __DIR__ . '/includes/header.php';
?>
<main class="home-page home-page-v4">
  <?php if (!$dbReady): ?>
    <div class="container pt-3"><div class="alert alert-warning">Database belum terhubung. Periksa konfigurasi pada <code>config/database.php</code>.</div></div>
  <?php elseif ($stats['total'] === 0): ?>
    <div class="container pt-3"><div class="alert alert-info">Database sudah terhubung, tetapi belum memiliki data SPAB.</div></div>
  <?php endif; ?>

  <section class="v4-hero">
    <div class="container v4-container">
      <div class="v4-topline">
        <span><b>SPAB</b> MONITOR <i>/</i> ATLAS PENDIDIKAN</span>
        <span>KABUPATEN SLEMAN <b>·</b> DIY <b>·</b> DATA 2014—2024</span>
      </div>

      <div class="v4-hero-grid">
        <div class="v4-hero-copy">
          <div class="v4-kicker"><span></span> WEBGIS TEMATIK · PENDIDIKAN & KESIAPSIAGAAN</div>
          <h1>Sekolah siaga.<br><em>Data terbuka.</em></h1>
          <p class="v4-hero-lead">Menelusuri lokasi dan karakteristik Satuan Pendidikan Aman Bencana di Kabupaten Sleman melalui peta yang bisa dijelajahi, bukan sekadar dilihat.</p>
          <div class="v4-hero-actions">
            <a href="map.php" class="v4-btn v4-btn-primary">Eksplorasi peta <span>↗</span></a>
            <a href="data.php" class="v4-btn v4-btn-outline">Buka data sekolah <span>→</span></a>
          </div>
          <div class="v4-author-line"><span>DIBUAT OLEH</span><strong>Indah Cahya Novianti</strong><i></i><span>RESPONSI PGWEB · 2026</span></div>
        </div>

        <div class="v4-photo-stage">
          <figure class="v4-photo-main">
            <img src="https://bpbd.slemankab.go.id/wp-content/uploads/2024/02/IMG_20240221_144709.jpg" alt="Dokumentasi kegiatan pembentukan Satuan Pendidikan Aman Bencana di SD Negeri Soprayan" fetchpriority="high">
            <figcaption><span>DOKUMENTASI SPAB</span><b>SD N Soprayan · 2024</b></figcaption>
          </figure>
          <div class="v4-photo-aside">
            <figure class="v4-photo-secondary">
              <img src="https://bpbd.slemankab.go.id/wp-content/uploads/2024/02/WhatsApp-Image-2024-02-26-at-09.58.43.jpeg" alt="Peserta kegiatan pembentukan SPAB di SD Negeri Soprayan" loading="lazy">
            </figure>
            <div class="v4-photo-index"><span>DATASET INDEX</span><strong><?= number_format($stats['total']) ?></strong><small>REKAMAN LOKASI</small><i>SPAB / SLEMAN</i></div>
          </div>
          <div class="v4-photo-credit">FOTO: BPBD KABUPATEN SLEMAN · KEGIATAN 24 FEBRUARI 2024</div>
        </div>
      </div>

      <div class="v4-stat-rail">
        <div class="v4-stat-lead"><span>DATA DALAM ANGKA</span><strong>01—03</strong></div>
        <div class="v4-stat"><strong><?= number_format($stats['total']) ?></strong><span>Rekaman lokasi</span></div>
        <div class="v4-stat"><strong><?= number_format($stats['kapanewon']) ?></strong><span>Kapanewon tercatat</span></div>
        <div class="v4-stat"><strong><?= number_format($stats['years']) ?></strong><span>Variasi tahun pembentukan</span></div>
        <div class="v4-stat-note">JUMLAH BERDASARKAN<br>DATABASE SPAB MONITOR</div>
      </div>
    </div>
  </section>

  <section class="v4-story-section">
    <div class="container v4-container">
      <div class="v4-section-intro">
        <div class="v4-section-index"><span>01</span> / KONTEKS</div>
        <div><h2>SPAB bukan cuma<br><em>titik di peta.</em></h2><p>Di balik setiap rekaman terdapat satuan pendidikan dan proses penguatan kesiapsiagaan warga sekolah. SPAB MONITOR membantu menelusuri informasi lokasinya melalui data geospasial.</p></div>
      </div>
      <div class="v4-documentary-grid">
        <figure class="v4-documentary-large">
          <img src="https://bpbd.slemankab.go.id/wp-content/uploads/2024/02/WhatsApp-Image-2024-02-26-at-09.58.43.jpeg" alt="Dokumentasi peserta kegiatan pembentukan SPAB di SD Negeri Soprayan" loading="lazy">
          <figcaption><b>01</b><span>PENGUKUHAN & GLADI LAPANG SPAB</span><a href="https://bpbd.slemankab.go.id/pembentukan-satuan-pendidikan-aman-bencana-spab-di-sd-n-soprayan/" target="_blank" rel="noopener">Lihat dokumentasi BPBD ↗</a></figcaption>
        </figure>
        <div class="v4-story-copy">
          <span class="v4-story-label">KENAPA DIPETAKAN?</span>
          <p class="v4-story-quote">“Informasi lokasi lebih mudah dibaca ketika terhubung dengan atribut dan konteks wilayahnya.”</p>
          <p>Melalui satu aplikasi, pengguna dapat menelusuri nama sekolah, wilayah administratif, jenjang, tahun pembentukan, hingga jenis ancaman yang tercatat dalam dataset.</p>
          <a href="map.php" class="v4-text-link">Mulai menelusuri data <b>↗</b></a>
        </div>
      </div>
      <div class="v4-source-caption">DOKUMENTASI PENGUKUHAN DAN GLADI LAPANG SPAB DI SD NEGERI SOPRAYAN · SUMBER FOTO: BPBD KABUPATEN SLEMAN (2024)</div>
    </div>
  </section>

  <section class="v4-insights-section">
    <div class="container v4-container">
      <div class="v4-section-intro v4-section-intro-dark">
        <div class="v4-section-index"><span>02</span> / MEMBACA DATA</div>
        <div><h2>Data punya<br><em>pola untuk dibaca.</em></h2><p>Ringkasan di bawah dihitung dari rekaman yang tersimpan pada database. Pilih peta untuk melihat lokasi dan menelusuri setiap atribut.</p></div>
      </div>
      <div class="v4-insight-grid">
        <section class="v4-insight-panel">
          <div class="v4-panel-top"><span>A / WILAYAH</span><span>HINGGA 06 TERATAS</span></div>
          <h3>Rekaman per kapanewon</h3>
          <p>Jumlah rekaman sekolah SPAB pada setiap kapanewon.</p>
          <?php if ($topRegions): ?>
            <div class="v4-bars v4-region-bars">
              <?php foreach ($topRegions as $index => $item): $width = $maxRegion > 0 ? round(((int)$item['total'] / $maxRegion) * 100, 1) : 0; ?>
                <div class="v4-bar-row"><div><span><?= e($item['kapanewon']) ?></span><b><?= number_format((int)$item['total']) ?></b></div><i><span style="width:<?= $width ?>%"></span></i></div>
              <?php endforeach; ?>
            </div>
          <?php else: ?><p class="v4-empty">Data wilayah belum tersedia.</p><?php endif; ?>
          <small class="v4-panel-note">Jumlah rekaman, bukan persentase dari seluruh sekolah.</small>
        </section>

        <section class="v4-insight-panel v4-threat-panel">
          <div class="v4-panel-top"><span>B / ATRIBUT</span><span>SESUAI NILAI SUMBER</span></div>
          <h3>Ancaman yang tercatat</h3>
          <p>Kategori mengikuti isi kolom ancaman pada dataset SPAB.</p>
          <?php if ($topThreats): ?>
            <div class="v4-threat-list">
              <?php foreach ($topThreats as $index => $item): ?>
                <div class="v4-threat-row"><span class="v4-threat-number">0<?= $index + 1 ?></span><strong><?= e($item['ancaman']) ?></strong><b><?= number_format((int)$item['total']) ?></b></div>
              <?php endforeach; ?>
            </div>
          <?php else: ?><p class="v4-empty">Kategori ancaman belum tersedia.</p><?php endif; ?>
          <small class="v4-panel-note">Kategori atribut, bukan klasifikasi tingkat risiko.</small>
        </section>
      </div>
      <div class="v4-insight-footer"><span>DATA UTAMA: 2014—2024</span><span>SUMBER: BPBD KABUPATEN SLEMAN</span><a href="data.php">Lihat seluruh rekaman ↗</a></div>
    </div>
  </section>

  <section class="v4-explore-section">
    <div class="container v4-container">
      <div class="v4-explore-heading"><div><div class="v4-section-index"><span>03</span> / PILIH RUANG EKSPLORASI</div><h2>Tiga cara membaca<br><em>data SPAB.</em></h2></div><p>Mulai dari ringkasan, pindah ke peta, atau telusuri atribut pada tabel.</p></div>
      <div class="v4-explore-grid">
        <a href="index.php" class="v4-explore-card v4-explore-home"><span class="v4-explore-no">01</span><div class="v4-explore-mark">↗</div><div><small>OVERVIEW</small><h3>Beranda</h3><p>Ringkasan rekaman dan gambaran karakteristik data.</p></div></a>
        <a href="map.php" class="v4-explore-card v4-explore-map"><span class="v4-explore-no">02</span><div class="v4-explore-mark">⌖</div><div><small>SPATIAL EXPLORER</small><h3>Peta interaktif</h3><p>Telusuri lokasi, simbol, legenda, filter, dan layer peta.</p></div></a>
        <a href="data.php" class="v4-explore-card v4-explore-data"><span class="v4-explore-no">03</span><div class="v4-explore-mark">▤</div><div><small>DATA REGISTER</small><h3>Data sekolah</h3><p>Cari dan baca atribut sekolah melalui tabel berpaginasi.</p></div></a>
      </div>
    </div>
  </section>

  <section class="v4-credits-section">
    <div class="container v4-container v4-credits-row">
      <div><span>SUMBER DATA UTAMA</span><strong>BPBD Kabupaten Sleman · Portal Satu Data Bencana Indonesia</strong><small>Periode data pada deskripsi dataset: 2014–2024.</small></div>
      <a href="https://bpbd.slemankab.go.id/pembentukan-satuan-pendidikan-aman-bencana-spab-di-sd-n-soprayan/" target="_blank" rel="noopener">Sumber dokumentasi foto: BPBD Sleman ↗</a>
    </div>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
