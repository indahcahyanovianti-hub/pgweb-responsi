<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Data Sekolah';
$activePage = 'data';
$db = appPdo();
$q = trim($_GET['q'] ?? '');
$rows = [];
$total = 0;
if ($db) {
    try {
        if ($q !== '') {
            $like = '%' . $q . '%';
            $count = $db->prepare("SELECT COUNT(*) FROM spab_schools WHERE school_name LIKE ? OR kapanewon LIKE ? OR kalurahan LIKE ?");
            $count->execute([$like, $like, $like]);
            $total = (int)$count->fetchColumn();
            $stmt = $db->prepare("SELECT * FROM spab_schools WHERE school_name LIKE ? OR kapanewon LIKE ? OR kalurahan LIKE ? ORDER BY school_name ASC LIMIT 300");
            $stmt->execute([$like, $like, $like]);
        } else {
            $total = (int)$db->query("SELECT COUNT(*) FROM spab_schools")->fetchColumn();
            $stmt = $db->query("SELECT * FROM spab_schools ORDER BY school_name ASC LIMIT 300");
        }
        $rows = $stmt->fetchAll();
    } catch (PDOException $exception) {
        error_log('Data page error: ' . $exception->getMessage());
    }
}
require __DIR__ . '/includes/header.php';
?>
<main class="container page-container">
  <div class="page-intro"><div class="eyebrow">DATABASE SEKOLAH</div><h1>Tabel data SPAB</h1><p>Telusuri atribut satuan pendidikan yang tersimpan pada basis data aplikasi.</p></div>
  <?php if (!$db): ?><div class="alert alert-warning border-0 rounded-4">Database belum terhubung. Buat database dari file <code>database.sql</code>, lalu jalankan proses impor.</div><?php endif; ?>
  <div class="card-panel mb-3">
    <form method="get" class="row g-2 align-items-end">
      <div class="col-md-9"><label for="q" class="form-label">Pencarian nama sekolah atau wilayah</label><input id="q" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Misalnya: Ngaglik atau nama sekolah"></div>
      <div class="col-md-3 d-flex gap-2"><button class="btn btn-primary flex-grow-1" type="submit">Cari</button><a href="data.php" class="btn btn-outline-dark">Reset</a></div>
    </form>
  </div>
  <div class="d-flex justify-content-between align-items-center mb-2"><span class="small text-secondary">Menampilkan <?= count($rows) ?> dari <?= number_format($total) ?> rekaman<?= $q !== '' ? ' yang sesuai pencarian' : '' ?>.</span><a class="text-link small" href="map.php">Lihat pada peta →</a></div>
  <div class="table-responsive data-preview"><table class="table align-middle mb-0"><thead><tr><th>Nama sekolah</th><th>Kapanewon</th><th>Kalurahan</th><th>Jenjang</th><th>Status</th><th>Tahun</th><th>Ancaman</th></tr></thead><tbody>
  <?php if ($rows): foreach ($rows as $row): ?><tr><td class="fw-semibold"><?= e($row['school_name']) ?></td><td><?= e($row['kapanewon']) ?></td><td><?= e($row['kalurahan']) ?></td><td><?= e($row['jenjang']) ?></td><td><?= e($row['status_sekolah']) ?></td><td><?= e($row['tahun']) ?></td><td><?= e($row['ancaman']) ?></td></tr><?php endforeach; else: ?><tr><td colspan="7" class="text-center py-5 text-secondary">Belum ada data atau data tidak ditemukan.</td></tr><?php endif; ?>
  </tbody></table></div>
  <?php if ($total > 300): ?><p class="small text-secondary mt-2">Untuk menjaga performa halaman, maksimal 300 baris ditampilkan. Gunakan pencarian untuk mempersempit hasil.</p><?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
