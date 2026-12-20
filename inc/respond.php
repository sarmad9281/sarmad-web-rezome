<?php
/**
 * ابزارهای پاسخ HTTP + هدرهای امنیتی (معادل json/html/redirect در نسخه Worker)
 */

function securityHeaders(): void {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
}

function sendJson($data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function sendJsonError(string $message, int $status = 400, array $extra = []): void {
    sendJson(array_merge(['ok' => false, 'error' => $message], $extra), $status);
}

function sendHtml(string $body, int $status = 200, array $headers = []): void {
    http_response_code($status);
    header('Content-Type: text/html; charset=utf-8');
    foreach ($headers as $k => $v) header("{$k}: {$v}");
    echo $body;
    exit;
}

function sendRedirect(string $location, int $status = 302, array $headers = []): void {
    http_response_code($status);
    header('Location: ' . $location);
    foreach ($headers as $k => $v) header("{$k}: {$v}");
    exit;
}

/** خواندن بدنه JSON با محدودیت حجم (محافظت در برابر payload بزرگ). */
function readJsonBody(int $maxBytes = 262144): array {
    $length = (int)($_SERVER['CONTENT_LENGTH'] ?? 0);
    if ($length > $maxBytes) throw new RuntimeException('حجم داده ارسالی بیش از حد مجاز است.');
    $text = file_get_contents('php://input', false, null, 0, $maxBytes + 1);
    if (strlen($text) > $maxBytes) throw new RuntimeException('حجم داده ارسالی بیش از حد مجاز است.');
    if ($text === '') return [];
    $parsed = json_decode($text, true);
    if (!is_array($parsed)) throw new RuntimeException('داده ارسالی معتبر نیست.');
    return $parsed;
}
