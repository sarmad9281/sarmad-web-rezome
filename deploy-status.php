<?php
/** Public, intentionally minimal status for the most recent successful release. */
declare(strict_types=1);
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store, max-age=0');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex, nofollow');
$path = dirname(__DIR__) . '/sarmad-deploy-state/status.json';
$data = is_file($path) ? json_decode((string)file_get_contents($path), true) : null;
$valid = is_array($data)
    && is_string($data['deployed_at_utc'] ?? null)
    && preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}Z$/', $data['deployed_at_utc'])
    && is_string($data['archive_sha256'] ?? null)
    && preg_match('/^[0-9a-f]{64}$/', $data['archive_sha256']);
?><!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>وضعیت انتشار</title><style>body{font:16px/2 Tahoma,sans-serif;max-width:720px;margin:12vh auto;padding:0 24px;background:#0c1220;color:#ecf1ff}main{background:#182236;border-radius:14px;padding:24px}code{direction:ltr;display:block;overflow-wrap:anywhere}small{color:#c1cbe0}</style></head><body><main><h1>وضعیت انتشار سایت</h1><?php if ($valid): ?><p>آخرین انتشار موفق: <strong>موفق</strong></p><p>زمان انتشار (UTC): <code><?= htmlspecialchars($data['deployed_at_utc'], ENT_QUOTES, 'UTF-8') ?></code></p><p>شناسه فایل نسخه منتشرشده (SHA-256): <code><?= htmlspecialchars($data['archive_sha256'], ENT_QUOTES, 'UTF-8') ?></code></p><small>این صفحه آخرین انتشار موفق را نشان می‌دهد؛ نتیجه تلاش‌های ناموفق یا نسخه موجود در گیت‌هاب را نمایش نمی‌دهد.</small><?php else: ?><p>هنوز انتشار موفقی با این سامانه ثبت نشده است.</p><?php endif; ?></main></body></html>
