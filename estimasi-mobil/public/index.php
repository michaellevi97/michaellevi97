<?php
require_once __DIR__ . '/../helpers.php';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Estimasi Perbaikan Mobil</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">Estimasi Perbaikan Mobil</a>
    </div>
  </nav>

  <div class="container my-4">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card shadow-sm">
          <div class="card-header">
            <h5 class="mb-0">Ajukan Estimasi</h5>
          </div>
          <div class="card-body">
            <form action="submit.php" method="post" enctype="multipart/form-data" novalidate>
              <div class="row g-3">
                <div class="col-md-6">
                  <label for="name" class="form-label">Nama Lengkap</label>
                  <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="col-md-6">
                  <label for="phone" class="form-label">No. WhatsApp</label>
                  <input type="text" class="form-control" id="phone" name="phone" placeholder="cth: 08123456789" required>
                </div>
                <div class="col-md-6">
                  <label for="email" class="form-label">Email (opsional)</label>
                  <input type="email" class="form-control" id="email" name="email" placeholder="email@contoh.com">
                </div>
                <div class="col-md-6">
                  <label for="year" class="form-label">Tahun</label>
                  <input type="text" class="form-control" id="year" name="year" placeholder="cth: 2018">
                </div>
                <div class="col-md-6">
                  <label for="car_make" class="form-label">Merek</label>
                  <input type="text" class="form-control" id="car_make" name="car_make" placeholder="cth: Toyota">
                </div>
                <div class="col-md-6">
                  <label for="car_model" class="form-label">Model</label>
                  <input type="text" class="form-control" id="car_model" name="car_model" placeholder="cth: Avanza">
                </div>
                <div class="col-12">
                  <label for="description" class="form-label">Deskripsi Kerusakan</label>
                  <textarea class="form-control" id="description" name="description" rows="4" placeholder="Ceritakan kerusakan/permasalahan pada mobil Anda" required></textarea>
                </div>
                <div class="col-12">
                  <label for="photo" class="form-label">Foto Kerusakan (JPG/PNG, maks 10MB)</label>
                  <input class="form-control" type="file" id="photo" name="photo" accept="image/png,image/jpeg" required>
                </div>
              </div>
              <div class="d-grid d-sm-flex gap-2 justify-content-sm-end mt-4">
                <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
                <button type="reset" class="btn btn-outline-secondary">Reset</button>
              </div>
            </form>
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