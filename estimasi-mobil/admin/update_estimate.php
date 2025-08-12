<?php
require_once __DIR__ . '/../helpers.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /estimasi-mobil/admin/dashboard.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$estimate_amount = (int)($_POST['estimate_amount'] ?? 0);
$estimate_notes = trim($_POST['estimate_notes'] ?? '');
$send_wa = isset($_POST['send_wa']);

if ($id <= 0 || $estimate_amount < 0) {
    setFlash('status', 'Input tidak valid');
    header('Location: /estimasi-mobil/admin/dashboard.php');
    exit;
}

// Fetch submission
$stmt = $pdo->prepare('SELECT * FROM submissions WHERE id = ?');
$stmt->execute([$id]);
$sub = $stmt->fetch();
if (!$sub) {
    setFlash('status', 'Data tidak ditemukan');
    header('Location: /estimasi-mobil/admin/dashboard.php');
    exit;
}

// Update DB first
$upd = $pdo->prepare('UPDATE submissions SET estimate_amount = ?, estimate_notes = ?, status = "reviewed" WHERE id = ?');
$upd->execute([$estimate_amount, ($estimate_notes !== '' ? $estimate_notes : null), $id]);

if ($send_wa) {
    $message = buildWhatsAppMessage($sub, $estimate_amount, $estimate_notes);
    $res = sendWhatsAppMessage($sub['phone'], $message);

    if ($res['method'] === 'link' && isset($res['url'])) {
        // Redirect admin to wa.me link to complete sending via WhatsApp client
        header('Location: ' . $res['url']);
        exit;
    }

    if (!empty($res['success'])) {
        setFlash('status', 'Estimasi disimpan dan pesan WhatsApp berhasil dikirim.');
    } else {
        setFlash('status', 'Estimasi disimpan, namun gagal mengirim WhatsApp via API. Silakan kirim manual.');
    }
} else {
    setFlash('status', 'Estimasi disimpan.');
}

header('Location: /estimasi-mobil/admin/view.php?id=' . $id);
exit;