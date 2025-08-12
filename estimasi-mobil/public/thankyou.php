<?php require_once __DIR__ . '/../helpers.php'; ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Terima Kasih</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="card shadow-sm">
          <div class="card-body text-center p-5">
            <h3 class="mb-3">Terima kasih!</h3>
            <p>Pengajuan estimasi Anda telah diterima. Tim kami akan meninjau dan mengirimkan hasil estimasi melalui WhatsApp sesegera mungkin.</p>
            <a href="index.php" class="btn btn-primary mt-2">Kirim Pengajuan Lain</a>
          </div>
        </div>
        <div class="text-center text-muted mt-3">
          <small>Panel Admin: <a href="../admin/login.php">Login</a></small>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>