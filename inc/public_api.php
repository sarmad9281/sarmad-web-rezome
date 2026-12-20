<?php
/**
 * مسیرهای عمومی API و SEO — معادل src/api/routes.js
 * - /api/contact : دریافت پیام تماس (ذخیره در MySQL)
 * - /api/content : خروجی JSON محتوای سایت
 * - /robots.txt , /sitemap.xml , /og.svg
 */

require_once __DIR__ . '/respond.php';
require_once __DIR__ . '/repo.php';
require_once __DIR__ . '/content.php';

const RATE_WINDOW_SECONDS = 600; // 10 دقیقه
const RATE_LIMIT = 4;

/** محدودسازی ارسال پیام بر اساس IP (جدول اختصاصی با پیشوند پروژه). */
function contactRateLimited(string $key): bool {
    $table = t('rate_limits');
    $now = time();
    q("DELETE FROM {$table} WHERE start_at < :cutoff", ['cutoff' => $now - RATE_WINDOW_SECONDS]);
    $row = qOne("SELECT hit_count FROM {$table} WHERE rkey = :k", ['k' => $key]);
    if (!$row) {
        q("INSERT INTO {$table} (rkey, hit_count, start_at) VALUES (:k, 1, :now)", ['k' => $key, 'now' => $now]);
        return false;
    }
    $count = (int)$row['hit_count'] + 1;
    q("UPDATE {$table} SET hit_count = :c WHERE rkey = :k", ['c' => $count, 'k' => $key]);
    return $count > RATE_LIMIT;
}

function handleContact(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') sendJsonError('فقط POST پشتیبانی می‌شود.', 405);

    $ip = clientIp();
    if (contactRateLimited("contact:{$ip}")) {
        sendJsonError('تعداد درخواست‌ها زیاد است. چند دقیقه دیگر دوباره تلاش کنید.', 429);
    }

    try {
        $payload = readJsonBody();
    } catch (Throwable $e) {
        sendJsonError('داده ارسالی معتبر نیست.', 400);
    }

    // honeypot — اگر پر شده بود، درخواست ربات است (پاسخ موفق جعلی می‌دهیم).
    if (cleanText($payload['company'] ?? '', 200) !== '') {
        sendJson(['ok' => true, 'message' => 'پیام شما ثبت شد.']);
    }

    $name = cleanText($payload['name'] ?? '', 120);
    $email = cleanText($payload['email'] ?? '', 200);
    $subject = cleanText($payload['subject'] ?? '', 200);
    $body = cleanText($payload['message'] ?? '', 5000);

    if (utf8Len($name) < 2) sendJsonError('نام را وارد کنید.', 422);
    if (!isValidEmail($email)) sendJsonError('ایمیل معتبر نیست.', 422);
    if (utf8Len($body) < 10) sendJsonError('متن پیام خیلی کوتاه است.', 422);

    $id = createMessage([
        'name' => $name,
        'email' => $email,
        'subject' => $subject !== '' ? $subject : 'پیام از طریق وب‌سایت',
        'body' => $body,
        'ip' => $ip,
        'ua' => $_SERVER['HTTP_USER_AGENT'] ?? '',
    ]);

    sendJson(['ok' => true, 'id' => $id, 'message' => 'پیام شما ثبت شد. به‌زودی پاسخ می‌دهم.'], 201);
}

function handleContent(): void {
    $content = loadContent();
    $p = $content['profile'];
    sendJson([
        'ok' => true,
        'profile' => [
            'full_name' => $p['full_name'],
            'brand' => $p['brand'],
            'role' => $p['role'],
            'tagline' => $p['tagline'],
            'bio' => $p['bio'],
            'location' => $p['location'],
            'email' => $p['email'],
            'stats' => $p['stats'],
        ],
        'skillGroups' => array_map(fn($g) => [
            'title' => $g['title'],
            'title_en' => $g['title_en'],
            'items' => array_map(fn($s) => ['name' => $s['name'], 'name_en' => $s['name_en'], 'level' => $s['level']], $g['items']),
        ], $content['skillGroups']),
        'experience' => array_map(fn($e) => ['role' => $e['role'], 'company' => $e['company'], 'period' => $e['period'], 'description' => $e['description']], $content['experience']),
        'education' => array_map(fn($e) => ['degree' => $e['degree'], 'field' => $e['field'], 'school' => $e['school'], 'period' => $e['period']], $content['education']),
        'courses' => array_map(fn($c) => ['title' => $c['title'], 'provider' => $c['provider'], 'year' => $c['year']], $content['courses']),
        'projects' => array_map(fn($pr) => ['title' => $pr['title'], 'subtitle' => $pr['subtitle'], 'url' => $pr['url'], 'tech' => $pr['techList']], $content['projects']),
        'social' => array_map(fn($s) => ['label' => $s['label'], 'url' => $s['url']], $content['social']),
        'languages' => array_map(fn($l) => ['name' => $l['name'], 'level_label' => $l['level_label'], 'level' => $l['level']], $content['languages']),
    ]);
}

/* ------------------------------------------------------------------ SEO */

function robotsTxt(string $siteUrl): string {
    return "User-agent: *
Allow: /
Disallow: /sarmad
Disallow: /sarmad/
Disallow: /admin
Disallow: /admin/
Disallow: /malek
Disallow: /api/

Sitemap: {$siteUrl}/sitemap.xml
";
}

function sitemapXml(string $siteUrl, array $projects = []): string {
    $today = gmdate('Y-m-d');
    $urls = [
        ['loc' => "{$siteUrl}/", 'priority' => '1.0', 'changefreq' => 'weekly'],
        ['loc' => "{$siteUrl}/#about", 'priority' => '0.8', 'changefreq' => 'monthly'],
        ['loc' => "{$siteUrl}/#projects", 'priority' => '0.9', 'changefreq' => 'weekly'],
        ['loc' => "{$siteUrl}/#contact", 'priority' => '0.8', 'changefreq' => 'monthly'],
    ];
    foreach ($projects as $p) {
        if (!empty($p['url']) && preg_match('/^https?:\/\//', $p['url'])) {
            $urls[] = ['loc' => $p['url'], 'priority' => '0.8', 'changefreq' => 'monthly'];
        }
    }
    $items = '';
    foreach ($urls as $u) {
        $items .= "  <url>
    <loc>" . esc($u['loc']) . "</loc>
    <lastmod>{$today}</lastmod>
    <changefreq>{$u['changefreq']}</changefreq>
    <priority>{$u['priority']}</priority>
  </url>\n";
    }
    return "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n{$items}</urlset>\n";
}

function ogSvg(array $settings, array $profile): string {
    $title = esc(strtoupper(($profile['brand'] ?? '') ?: 'SARMAD'));
    $role = esc(($profile['role'] ?? '') ?: ($settings['site_title'] ?? ''));
    return '<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="630" viewBox="0 0 1200 630">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#070b14"/><stop offset="100%" stop-color="#04060b"/>
    </linearGradient>
    <linearGradient id="fg" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0%" stop-color="#7ef0ff"/><stop offset="50%" stop-color="#8fb4ff"/><stop offset="100%" stop-color="#a483ff"/>
    </linearGradient>
    <radialGradient id="glow" cx="50%" cy="42%" r="55%">
      <stop offset="0%" stop-color="#56e0ff" stop-opacity=".28"/><stop offset="100%" stop-color="#56e0ff" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <rect width="1200" height="630" fill="url(#bg)"/>
  <rect width="1200" height="630" fill="url(#glow)"/>
  <g stroke="#ffffff" stroke-opacity=".05">
    <path d="M0 120h1200M0 240h1200M0 360h1200M0 480h1200M0 600h1200"/>
    <path d="M200 0v630M400 0v630M600 0v630M800 0v630M1000 0v630"/>
  </g>
  <text x="600" y="300" text-anchor="middle" font-family="Space Grotesk, Segoe UI, sans-serif" font-size="150" font-weight="700" letter-spacing="14" fill="url(#fg)">' . $title . '</text>
  <text x="600" y="360" text-anchor="middle" font-family="Segoe UI, sans-serif" font-size="34" fill="#98a3ba">' . $role . '</text>
  <text x="600" y="420" text-anchor="middle" font-family="Space Grotesk, monospace" font-size="22" letter-spacing="6" fill="#56e0ff" opacity=".8">SARMADFALLAHZADEH.IR</text>
</svg>';
}
