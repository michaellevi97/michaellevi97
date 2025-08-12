<?php
require_once __DIR__ . '/../helpers.php';
requireLogin();

$rows = $pdo->query('SELECT id, name, phone, car_make, car_model, year, status, estimate_amount, created_at FROM submissions ORDER BY created_at DESC LIMIT 200')->fetchAll();
$flash = getFlash('status');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Admin - Estimasi</a>
      <div class="d-flex">
        <span class="navbar-text me-3"><?= e($_SESSION['admin_username'] ?? 'admin') ?></span>
        <a href="/estimasi-mobil/admin/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
      </div>
    </div>
  </nav>
  <div class="container my-4">
    <?php if ($flash): ?>
      <div class="alert alert-success"><?= e($flash) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Pengajuan Terbaru</h5>
        <span class="badge bg-secondary">Total: <?= count($rows) ?></span>
      </div>
      <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>Nama</th>
              <th>WhatsApp</th>
              <th>Mobil</th>
              <th>Status</th>
              <th>Estimasi</th>
              <th>Dibuat</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td><?= (int)$r['id'] ?></td>
              <td><?= e($r['name']) ?></td>
              <td><a href="https://wa.me/<?= e(normalizePhoneToE164($r['phone'])) ?>" target="_blank"><?= e($r['phone']) ?></a></td>
              <td><?= e(trim(($r['car_make'] ?? '') . ' ' . ($r['car_model'] ?? '') . ' ' . ($r['year'] ?? ''))) ?></td>
              <td>
                <?php if ($r['status'] === 'reviewed'): ?>
                  <span class="badge bg-success">Reviewed</span>
                <?php else: ?>
                  <span class="badge bg-warning text-dark">Submitted</span>
                <?php endif; ?>
              </td>
              <td><?= $r['estimate_amount'] !== null ? e(formatRupiah((int)$r['estimate_amount'])) : '-' ?></td>
              <td><small><?= e($r['created_at']) ?></small></td>
              <td>
                <a href="/estimasi-mobil/admin/view.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-primary">Detail</a>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>