<?php
declare(strict_types=1);

session_start();

date_default_timezone_set('Asia/Jakarta');

// ===== Database (XAMPP defaults) =====
// Create DB using database.sql and adjust these if needed
const DB_HOST = '127.0.0.1';
const DB_NAME = 'estimasi_mobil';
const DB_USER = 'root';
const DB_PASS = '';

// ===== File Uploads =====
// Directory path to store uploaded images
const UPLOAD_DIR = __DIR__ . '/uploads';

// ===== Admin Account =====
// Change these after first login
const ADMIN_USERNAME = 'admin';
const ADMIN_PASSWORD = 'admin123';

// ===== WhatsApp (Optional) =====
// Fill these to send messages automatically via WhatsApp Cloud API
// If left empty, the app will fall back to generating a wa.me link you can click
const WHATSAPP_TOKEN = '';
const WHATSAPP_PHONE_ID = '';
const WHATSAPP_API_VERSION = 'v20.0';

// ===== PDO Connection =====
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Database connection failed: ' . htmlspecialchars($e->getMessage());
    exit;
}

// Ensure upload directory exists
if (!is_dir(UPLOAD_DIR)) {
    @mkdir(UPLOAD_DIR, 0775, true);
}