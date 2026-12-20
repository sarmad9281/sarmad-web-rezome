<?php
/**
 * SARMAD — sarmadfallahzadeh.ir | نسخه DirectAdmin (PHP 8.1+ / MySQL-MariaDB)
 * کنترل‌کننده جلو (Front Controller) — همه مسیرها از همین‌جا عبور می‌کنند.
 *
 * مسیرها: / | /sarmad (پنل مدیریت) | /api/contact | /api/content
 *         /robots.txt | /sitemap.xml | /favicon.svg | /og.svg | /assets/*
 *         /admin* → ریدایرکت ۳۰۱ به /sarmad* | /malek → ۴۰۴ (دیگر پنل نیست)
 */

declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '0'); // خطاها هرگز به بازدیدکننده نشان داده نمی‌شوند

require_once __DIR__ . '/inc/respond.php';
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/installer.php';
require_once __DIR__ . '/inc/public_api.php';
require_once __DIR__ . '/inc/pages.php';
require_once __DIR__ . '/inc/admin_api.php';

securityHeaders();

/* ------------------------------------------------------ سرو فایل استاتیک */
function serveStatic(string $file, string $contentType): void {
    $path = __DIR__ . $file;
    if (!is_file($path)) { http_response_code(404); exit; }
    header('Content-Type: ' . $contentType);
    header('Cache-Control: public, max-age=31536000, immutable');
    readfile($path);
    exit;
}

/* ------------------------------------------------------------- مسیریابی */
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$uri = rawurldecode($uri);

$uri = rtrim($uri, '/') ?: '/';

try {
    /* صفحه نصب خودکار — در Apache مستقیماً install.php اجرا می‌شود و در
       محیط‌های روتری (مثل php -S) این مسیر آن را فراخوانی می‌کند. */
    if ($uri === '/install' || $uri === '/install.php') {
        require __DIR__ . '/install.php';
        exit;
    }

    /* نصب خودکار دیتابیس (فقط جدول‌های sarmadpf_*؛ پس از نصب با install.lock قفل می‌شود) */
    $installError = ensureInstalled();
    if ($installError !== null) {
        http_response_code(503);
        header('Content-Type: text/html; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
        echo '<!DOCTYPE html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>راه‌اندازی | SARMAD</title></head>'
            . '<body style="background:#04060b;color:#e8edf7;font-family:Vazirmatn,Tahoma,sans-serif;display:grid;place-items:center;min-height:100vh;margin:0">'
            . '<div style="text-align:center;padding:24px;max-width:560px;line-height:2"><h1 style="letter-spacing:6px">SARMAD</h1>'
            . '<p>' . esc($installError['error'] ?? 'خطا در راه‌اندازی دیتابیس.') . '</p>'
            . '<p>برای اجرای نصب خودکار (ساخت جدول‌های sarmadpf_* و داده اولیه) یا تکمیل اطلاعات اتصال از طریق ویزارد، این صفحه را باز کنید:</p>'
            . '<p><a href="/install.php" style="color:#7ef0ff">/install.php</a></p>'
            . '</div></body></html>';
        exit;
    }

    /* استاتیک */
    if ($uri === '/assets/style.css')    serveStatic('/assets/style.css', 'text/css; charset=utf-8');
    if ($uri === '/assets/app.js')       serveStatic('/assets/app.js', 'text/javascript; charset=utf-8');
    if ($uri === '/favicon.svg')         serveStatic('/assets/favicon.svg', 'image/svg+xml');
    if ($uri === '/assets/admin.css')      serveStatic('/assets/admin.css', 'text/css; charset=utf-8');
    if ($uri === '/assets/admin.js')       serveStatic('/assets/admin.js', 'text/javascript; charset=utf-8');
    // سازگاری با کش مرورگرها از نسخه قبلی (آدرس قدیمی فایل‌های پنل)
    if ($uri === '/admin/assets/admin.css') serveStatic('/assets/admin.css', 'text/css; charset=utf-8');
    if ($uri === '/admin/assets/admin.js')  serveStatic('/assets/admin.js', 'text/javascript; charset=utf-8');

    /* API عمومی */
    if ($uri === '/api/contact') { handleContact(); }
    if ($uri === '/api/content') { handleContent(); }

    /* SEO */
    if ($uri === '/robots.txt') {
        header('Content-Type: text/plain; charset=utf-8');
        echo robotsTxt(cfg('site_url'));
        exit;
    }
    if ($uri === '/sitemap.xml') {
        header('Content-Type: application/xml; charset=utf-8');
        echo sitemapXml(cfg('site_url'), listRows('projects', true));
        exit;
    }
    if ($uri === '/og.svg') {
        header('Content-Type: image/svg+xml; charset=utf-8');
        header('Cache-Control: public, max-age=3600');
        echo ogSvg(getSettings(), getProfile());
        exit;
    }

    /* مسیرهای قدیمی پنل (/admin*) → ریدایرکت ۳۰۱ به مسیر جدید /sarmad
       (با حفظ زیرمسیر و query string، مثل /admin/login?next=...) */
    if ($uri === '/admin' || str_starts_with($uri, '/admin/')) {
        $target = '/sarmad' . substr($uri, strlen('/admin'));
        $qs = $_SERVER['QUERY_STRING'] ?? '';
        if ($qs !== '') $target .= '?' . $qs;
        sendRedirect($target, 301);
    }

    /* پنل مدیریت — مسیر رسمی: /sarmad */
    if ($uri === '/sarmad' || str_starts_with($uri, '/sarmad/')) {
        handleAdmin($uri);
    }

    /* صفحه اصلی */
    if ($uri === '/') {
        $siteUrl = rtrim((string)cfg('site_url'), '/');
        $content = loadContent();
        header('Cache-Control: public, max-age=0, s-maxage=60, stale-while-revalidate=600');
        header('Vary: accept-encoding');
        sendHtml(renderHomePage($content, $siteUrl));
    }

    /* ۴۰۴ */
    $settings = getSettings();
    $profile = getProfile();
    sendHtml(errorPage([
        'status' => 404,
        'title' => 'صفحه پیدا نشد',
        'message' => 'صفحه‌ای که دنبالش هستید وجود ندارد یا منتقل شده است.',
        'siteUrl' => rtrim((string)cfg('site_url'), '/'),
        'settings' => $settings,
        'profile' => $profile,
    ]), 404);
} catch (Throwable $err) {
    error_log('[SARMAD] ' . $err->getMessage() . ' @ ' . $err->getFile() . ':' . $err->getLine());
    http_response_code(500);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><title>خطای سرور</title></head>'
        . '<body style="background:#04060b;color:#e8edf7;font-family:Vazirmatn,Tahoma,sans-serif;display:grid;place-items:center;min-height:100vh;margin:0">'
        . '<div style="text-align:center;padding:24px"><h1 style="letter-spacing:6px">SARMAD</h1>'
        . '<p>خطای غیرمنتظره در سرور رخ داد. اگر این پیام را می‌بینید، اتصال دیتابیس یا فایل config.php را بررسی کنید.</p></div></body></html>';
    exit;
}
