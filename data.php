<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Data Sekolah';
$activePage = 'data';
$db = appPdo();

$q = trim((string)($_GET['q'] ?? ''));
$allowedPerPage = [10, 15, 25];
$requestedPerPage = filter_var($_GET['per_page'] ?? 10, FILTER_VALIDATE_INT);
$perPage = in_array($requestedPerPage, $allowedPerPage, true) ? $requestedPerPage : 10;
$page = max(1, (int)($_GET['page'] ?? 1));

$rows = [];
$total = 0;
$totalPages = 1;
$rangeStart = 0;
$rangeEnd = 0;
$errorMessage = '';

$whereSql = '';
$searchParams = [];
if ($q !== '') {
    $whereSql = " WHERE school_name LIKE ?
                  OR kapanewon LIKE ?
                  OR kalurahan LIKE ?
                  OR jenjang LIKE ?
                  OR ancaman LIKE ?";
    $like = '%' . $q . '%';
    $searchParams = [$like, $like, $like, $like, $like];
}

if ($db) {
    try {
        // Hitung jumlah hasil terlebih dahulu agar jumlah halaman akurat.
        $countStmt = $db->prepare("SELECT COUNT(*) FROM spab_schools{$whereSql}");
        $countStmt->execute($searchParams);
        $total = (int)$countStmt->fetchColumn();

        $totalPages = max(1, (int)ceil($total / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        // Ambil hanya baris pada halaman yang sedang dibuka.
        $sql = "SELECT school_name, kapanewon, kalurahan, jenjang,
                       status_sekolah, tahun, ancaman
                FROM spab_schools{$whereSql}
                ORDER BY school_name ASC
                LIMIT :limit OFFSET :offset";
        $stmt = $db->prepare($sql);

        foreach ($searchParams as $index => $value) {
            $stmt->bindValue($index + 1, $value, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($total > 0) {
            $rangeStart = $offset + 1;
            $rangeEnd = min($offset + count($rows), $total);
        }
    } catch (PDOException $exception) {
        error_log('Data page error: ' . $exception->getMessage());
        $errorMessage = 'Data sekolah belum dapat dimuat. Periksa koneksi database dan coba kembali.';
    }
}

// Pertahankan pencarian dan pilihan jumlah baris ketika berpindah halaman.
$pageUrl = static function (int $targetPage) use ($q, $perPage): string {
    return 'data.php?' . http_build_query([
        'q' => $q,
        'per_page' => $perPage,
        'page' => $targetPage,
    ]);
};

// Tampilkan maksimal lima nomor halaman di sekitar halaman aktif.
$windowSize = 5;
$startPage = max(1, $page - 2);
$endPage = min($totalPages, $startPage + $windowSize - 1);
$startPage = max(1, $endPage - $windowSize + 1);

require __DIR__ . '/includes/header.php';
?>
<main class="container page-container data-page-container">
  <header class="page-intro editorial-page-intro data-page-intro">
    <div class="page-index">03 <span>/</span> REGISTER DATA</div>
    <div class="page-title-row">
      <div><h1>Data satuan <em>pendidikan.</em></h1><p>Telusuri rekaman sekolah SPAB berdasarkan nama, wilayah administratif, jenjang, dan jenis ancaman yang tercatat.</p></div>
      <div class="page-side-note"><span>DATABASE</span><strong>MYSQL<br>SPAB-SLM</strong></div>
    </div>
  </header>

  <?php if (!$db): ?>
    <div class="alert alert-warning border-0 rounded-4">Database belum terhubung. Periksa konfigurasi pada <code>config/database.php</code>.</div>
  <?php elseif ($errorMessage !== ''): ?>
    <div class="alert alert-danger border-0 rounded-4"><?= e($errorMessage) ?></div>
  <?php endif; ?>

  <section class="data-toolbar mb-3" aria-label="Pencarian dan pengaturan tabel">
    <div class="filter-strip-heading"><span>QUERY DATA</span><span>CARI · ATUR TAMPILAN</span></div>
    <form method="get" action="data.php" class="row g-3 align-items-end">
      <div class="col-lg-7 col-md-6">
        <label for="q" class="form-label">Cari data sekolah</label>
        <input id="q" name="q" value="<?= e($q) ?>" class="form-control" type="search" placeholder="Nama sekolah, kapanewon, jenjang, atau ancaman...">
      </div>
      <div class="col-lg-2 col-md-3 col-6">
        <label for="per_page" class="form-label">Baris per halaman</label>
        <select id="per_page" name="per_page" class="form-select" onchange="this.form.submit()">
          <?php foreach ($allowedPerPage as $option): ?>
            <option value="<?= $option ?>" <?= $perPage === $option ? 'selected' : '' ?>><?= $option ?> data</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-lg-3 col-md-3 col-6 d-flex gap-2">
        <button class="btn btn-primary flex-grow-1" type="submit">Cari</button>
        <a href="data.php" class="btn btn-outline-dark">Reset</a>
      </div>
    </form>
  </section>

  <div class="data-table-heading d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
      <div class="data-result-count">
        <?php if ($total > 0): ?>
          Menampilkan <strong><?= number_format($rangeStart) ?>–<?= number_format($rangeEnd) ?></strong> dari <strong><?= number_format($total) ?></strong> data
        <?php else: ?>
          Tidak ada data yang ditemukan.
        <?php endif; ?>
        <?= $q !== '' ? 'untuk pencarian “' . e($q) . '”' : '' ?>
      </div>
      <div class="data-page-caption">Halaman <?= number_format($page) ?> dari <?= number_format($totalPages) ?></div>
    </div>
    <a class="text-link small" href="map.php">Lihat persebaran pada peta <span aria-hidden="true">→</span></a>
  </div>

  <div class="table-responsive data-preview atlas-data-table-wrap">
    <table class="table align-middle mb-0">
      <thead>
        <tr>
          <th scope="col" class="data-index-col">No.</th>
          <th scope="col">Nama sekolah</th>
          <th scope="col">Kapanewon</th>
          <th scope="col">Kalurahan</th>
          <th scope="col">Jenjang</th>
          <th scope="col">Status</th>
          <th scope="col">Tahun</th>
          <th scope="col">Ancaman tercatat</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($rows): ?>
          <?php foreach ($rows as $index => $row): ?>
            <tr>
              <td class="text-secondary data-row-number"><?= number_format($rangeStart + $index) ?></td>
              <td class="fw-semibold"><?= e($row['school_name']) ?></td>
              <td><?= e($row['kapanewon']) ?></td>
              <td><?= e($row['kalurahan']) ?></td>
              <td><?= e($row['jenjang']) ?></td>
              <td><?= e($row['status_sekolah']) ?></td>
              <td><?= e($row['tahun']) ?></td>
              <td><?= e($row['ancaman']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="8" class="text-center py-5 text-secondary">
              <?= $q !== '' ? 'Data tidak ditemukan. Coba kata kunci lain.' : 'Belum ada data sekolah pada database.' ?>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($totalPages > 1): ?>
    <nav class="data-pagination-wrap" aria-label="Navigasi halaman data sekolah">
      <div class="data-pagination-info">Halaman <?= number_format($page) ?> dari <?= number_format($totalPages) ?></div>
      <ul class="pagination data-pagination mb-0">
        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
          <?php if ($page > 1): ?>
            <a class="page-link" href="<?= e($pageUrl($page - 1)) ?>" aria-label="Halaman sebelumnya">Sebelumnya</a>
          <?php else: ?>
            <span class="page-link">Sebelumnya</span>
          <?php endif; ?>
        </li>

        <?php if ($startPage > 1): ?>
          <li class="page-item"><a class="page-link" href="<?= e($pageUrl(1)) ?>">1</a></li>
          <?php if ($startPage > 2): ?><li class="page-item disabled"><span class="page-link">…</span></li><?php endif; ?>
        <?php endif; ?>

        <?php for ($number = $startPage; $number <= $endPage; $number++): ?>
          <li class="page-item <?= $number === $page ? 'active' : '' ?>">
            <?php if ($number === $page): ?>
              <span class="page-link" aria-current="page"><?= $number ?></span>
            <?php else: ?>
              <a class="page-link" href="<?= e($pageUrl($number)) ?>"><?= $number ?></a>
            <?php endif; ?>
          </li>
        <?php endfor; ?>

        <?php if ($endPage < $totalPages): ?>
          <?php if ($endPage < $totalPages - 1): ?><li class="page-item disabled"><span class="page-link">…</span></li><?php endif; ?>
          <li class="page-item"><a class="page-link" href="<?= e($pageUrl($totalPages)) ?>"><?= $totalPages ?></a></li>
        <?php endif; ?>

        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
          <?php if ($page < $totalPages): ?>
            <a class="page-link" href="<?= e($pageUrl($page + 1)) ?>" aria-label="Halaman berikutnya">Berikutnya</a>
          <?php else: ?>
            <span class="page-link">Berikutnya</span>
          <?php endif; ?>
        </li>
      </ul>
    </nav>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
