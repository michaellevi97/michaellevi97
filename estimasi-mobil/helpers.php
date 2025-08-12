<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function formatRupiah(?int $amount): string {
    if ($amount === null) {
        return '-';
    }
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function setFlash(string $key, string $message): void {
    $_SESSION['flash_' . $key] = $message;
}

function getFlash(string $key): ?string {
    $k = 'flash_' . $key;
    if (!isset($_SESSION[$k])) {
        return null;
    }
    $msg = $_SESSION[$k];
    unset($_SESSION[$k]);
    return $msg;
}

function isLoggedIn(): bool {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: /estimasi-mobil/admin/login.php');
        exit;
    }
}

function normalizePhoneToE164(string $rawPhone): string {
    $digits = preg_replace('/\D+/', '', $rawPhone);

    if ($digits === '') {
        return $digits;
    }

    // If starts with 0, assume Indonesia and convert to 62
    if (strpos($digits, '0') === 0) {
        $digits = '62' . substr($digits, 1);
    }

    // If starts with +, it was removed by regex; ensure it has a country code, default to 62 if seems local length
    if (!preg_match('/^\d{8,15}$/', $digits)) {
        // Try best-effort cleanup
        $digits = preg_replace('/^0+/', '', $digits);
    }

    if (!preg_match('/^(?:[1-9])\d{7,14}$/', $digits)) {
        // As a fallback, assume Indonesia 62
        $digits = '62' . ltrim($digits, '0');
    }

    return $digits;
}

function buildWhatsAppMessage(array $submission, int $estimateAmount, string $estimateNotes): string {
    $lines = [];
    $lines[] = 'Halo ' . ($submission['name'] ?? 'Customer') . ',';
    $lines[] = 'Berikut hasil estimasi perbaikan mobil Anda:';
    $lines[] = '';
    $lines[] = 'Mobil: ' . trim(($submission['car_make'] ?? '') . ' ' . ($submission['car_model'] ?? '') . ' ' . ($submission['year'] ?? ''));
    $lines[] = 'Estimasi Biaya: ' . formatRupiah($estimateAmount);
    if (trim($estimateNotes) !== '') {
        $lines[] = 'Catatan: ' . $estimateNotes;
    }
    $lines[] = '';
    $lines[] = 'Jika setuju, balas pesan ini untuk melanjutkan proses.';

    return implode("\n", $lines);
}

function sendWhatsAppMessage(string $toPhoneRaw, string $message): array {
    $to = normalizePhoneToE164($toPhoneRaw);

    if ($to === '') {
        return [
            'success' => false,
            'method' => 'none',
            'error' => 'Nomor telepon kosong/tidak valid',
        ];
    }

    if (WHATSAPP_TOKEN !== '' && WHATSAPP_PHONE_ID !== '') {
        $endpoint = 'https://graph.facebook.com/' . rawurlencode(WHATSAPP_API_VERSION) . '/' . rawurlencode(WHATSAPP_PHONE_ID) . '/messages';
        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => 'text',
            'text' => [
                'preview_url' => false,
                'body' => $message,
            ],
        ];

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . WHATSAPP_TOKEN,
                'Content-Type: application/json',
            ],
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
        ]);
        $response = curl_exec($ch);
        $error = curl_error($ch);
        $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($error) {
            return [
                'success' => false,
                'method' => 'api',
                'status' => $statusCode,
                'error' => $error,
                'response' => $response,
            ];
        }

        if ($statusCode >= 200 && $statusCode < 300) {
            return [
                'success' => true,
                'method' => 'api',
                'status' => $statusCode,
                'response' => $response,
            ];
        }

        return [
            'success' => false,
            'method' => 'api',
            'status' => $statusCode,
            'response' => $response,
        ];
    }

    $link = 'https://wa.me/' . $to . '?text=' . urlencode($message);
    return [
        'success' => false,
        'method' => 'link',
        'url' => $link,
    ];
}