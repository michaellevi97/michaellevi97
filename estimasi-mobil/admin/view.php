<?php
require_once __DIR__ . '/../helpers.php';
requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: /estimasi-mobil/admin/dashboard.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM submissions WHERE id = ?');
$stmt->execute([$id]);
$sub = $stmt->fetch();

if (!$sub) {
    setFlash('status', 'Data tidak ditemukan');
    header('Location: /estimasi-mobil/admin/dashboard.php');
    exit;
}

$imgUrl = '../uploads/' . rawurlencode($sub['image_path']);

?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detail Pengajuan #<?= (int)$sub['id'] ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .img-fit { max-width: 100%; height: auto; }
    .label { font-weight: 600; }
    textarea { white-space: pre-wrap; }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="/estimasi-mobil/admin/dashboard.php">Admin - Estimasi</a>
      <div class="d-flex">
        <a href="/estimasi-mobil/admin/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
      </div>
    </div>
  </nav>

  <div class="container my-4">
    <div class="row g-4">
      <div class="col-lg-7">
        <div class="card shadow-sm">
          <div class="card-header">Foto Kerusakan</div>
          <div class="card-body">
            <img src="<?= e($imgUrl) ?>" alt="Foto Kerusakan" class="img-fit rounded border">
          </div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="card shadow-sm mb-3">
          <div class="card-header">Detail Pengajuan</div>
          <div class="card-body">
            <div class="mb-2"><span class="label">Nama:</span> <?= e($sub['name']) ?></div>
            <div class="mb-2"><span class="label">WhatsApp:</span> <a href="https://wa.me/<?= e(normalizePhoneToE164($sub['phone'])) ?>" target="_blank"><?= e($sub['phone']) ?></a></div>
            <?php if (!empty($sub['email'])): ?>
              <div class="mb-2"><span class="label">Email:</span> <?= e($sub['email']) ?></div>
            <?php endif; ?>
            <div class="mb-2"><span class="label">Mobil:</span> <?= e(trim(($sub['car_make'] ?? '') . ' ' . ($sub['car_model'] ?? '') . ' ' . ($sub['year'] ?? ''))) ?></div>
            <?php if (!empty($sub['description'])): ?>
              <div class="mb-2"><span class="label">Deskripsi:</span><br><?= nl2br(e($sub['description'])) ?></div>
            <?php endif; ?>
            <div class="mb-2"><span class="label">Status:</span>
              <?php if ($sub['status'] === 'reviewed'): ?>
                <span class="badge bg-success">Reviewed</span>
              <?php else: ?>
                <span class="badge bg-warning text-dark">Submitted</span>
              <?php endif; ?>
            </div>
            <div class="mb-2"><span class="label">Estimasi Saat Ini:</span> <?= $sub['estimate_amount'] !== null ? e(formatRupiah((int)$sub['estimate_amount'])) : '-' ?></div>
            <?php if (!empty($sub['estimate_notes'])): ?>
              <div class="mb-2"><span class="label">Catatan Estimasi:</span><br><?= nl2br(e($sub['estimate_notes'])) ?></div>
            <?php endif; ?>
          </div>
        </div>

        <div class="card shadow-sm">
          <div class="card-header">Beri Estimasi</div>
          <div class="card-body">
            <form method="post" action="/estimasi-mobil/admin/update_estimate.php">
              <input type="hidden" name="id" value="<?= (int)$sub['id'] ?>">
              <div class="mb-3">
                <label for="estimate_amount" class="form-label">Estimasi Biaya (Rp)</label>
                <input type="number" min="0" step="1" class="form-control" id="estimate_amount" name="estimate_amount" value="<?= e((string)($sub['estimate_amount'] ?? '')) ?>" required>
              </div>
              <div class="mb-3">
                <label for="estimate_notes" class="form-label">Catatan (opsional)</label>
                <textarea class="form-control" id="estimate_notes" name="estimate_notes" rows="3" placeholder="Contoh: estimasi pengerjaan 3-4 hari."><?= e($sub['estimate_notes'] ?? '') ?></textarea>
              </div>
              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" value="1" id="send_wa" name="send_wa" checked>
                <label class="form-check-label" for="send_wa">
                  Kirim hasil ke WhatsApp pelanggan
                </label>
              </div>
              <div class="d-grid gap-2 d-sm-flex justify-content-sm-end">
                <a href="/estimasi-mobil/admin/dashboard.php" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>