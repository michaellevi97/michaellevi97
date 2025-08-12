<?php
require_once __DIR__ . '/../helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$car_make = trim($_POST['car_make'] ?? '');
$car_model = trim($_POST['car_model'] ?? '');
$year = trim($_POST['year'] ?? '');
$description = trim($_POST['description'] ?? '');

$errors = [];
if ($name === '') { $errors[] = 'Nama wajib diisi.'; }
if ($phone === '') { $errors[] = 'Nomor WhatsApp wajib diisi.'; }
if ($description === '') { $errors[] = 'Deskripsi kerusakan wajib diisi.'; }

if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
    $errors[] = 'Foto wajib diunggah.';
}

// Validate file
$allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
$maxBytes = 10 * 1024 * 1024; // 10MB

if (empty($errors)) {
    $tmp = $_FILES['photo']['tmp_name'];
    $size = (int)($_FILES['photo']['size'] ?? 0);
    $mime = mime_content_type($tmp) ?: '';

    if (!isset($allowed[$mime])) {
        $errors[] = 'Format foto harus JPG atau PNG.';
    }
    if ($size <= 0 || $size > $maxBytes) {
        $errors[] = 'Ukuran foto maksimal 10MB.';
    }
}

if (!empty($errors)) {
    http_response_code(422);
    echo '<!doctype html><html><head><meta charset="utf-8"><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"></head><body class="container py-5">';
    echo '<div class="alert alert-danger"><strong>Terjadi kesalahan:</strong><ul class="mb-0">';
    foreach ($errors as $err) {
        echo '<li>' . e($err) . '</li>';
    }
    echo '</ul></div>';
    echo '<a class="btn btn-secondary" href="index.php">Kembali</a>';
    echo '</body></html>';
    exit;
}

$extension = $allowed[mime_content_type($_FILES['photo']['tmp_name'])] ?? 'jpg';
$filename = 'damage_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
$destPath = UPLOAD_DIR . DIRECTORY_SEPARATOR . $filename;

if (!move_uploaded_file($_FILES['photo']['tmp_name'], $destPath)) {
    http_response_code(500);
    echo 'Gagal menyimpan file.';
    exit;
}

// Save to DB
$stmt = $pdo->prepare('INSERT INTO submissions (name, phone, email, car_make, car_model, year, description, image_path) VALUES (?,?,?,?,?,?,?,?)');
$stmt->execute([
    $name,
    $phone,
    $email !== '' ? $email : null,
    $car_make !== '' ? $car_make : null,
    $car_model !== '' ? $car_model : null,
    $year !== '' ? $year : null,
    $description !== '' ? $description : null,
    $filename,
]);

header('Location: thankyou.php');
exit;