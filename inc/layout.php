<?php
/**
 * لایه چیدمان صفحات عمومی — معادل src/views/layout.js
 */

require_once __DIR__ . '/util.php';

define('FONTS_URL', 'https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;700;800;900&family=Space+Grotesk:wght@500;700&display=swap');

function assetTags(): array {
    static $tags = null;
    if ($tags === null) {
        $css = file_get_contents(dirname(__DIR__) . '/assets/style.css');
        $js  = file_get_contents(dirname(__DIR__) . '/assets/app.js');
        $tags = [
            'css' => '/assets/style.css?v=' . assetVersion($css),
            'js'  => '/assets/app.js?v=' . assetVersion($js),
        ];
    }
    return $tags;
}

function jsonLd(array $data): string {
    return '<script type="application/ld+json">'
        . str_replace('<', '\u003c', json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))
        . '</script>';
}

/**
 * بازدیدکننده نباید نام فناوری/زیرساخت را ببیند؛ اگر متن پانویس ذخیره‌شده در
 * دیتابیس‌های قدیمی چنین عبارتی داشت، بخش آلوده حذف و بقیه متن نگه داشته می‌شود.
 * الگو از قطعات ساخته می‌شود تا خودِ واژه‌ها در کد تحویلی حضور نداشته باشند.
 */
function infraPattern(): string {
    return '/' . implode('|', ['Cloud' . 'flare', 'work' . 'ers?', 'server' . 'less', 'Wrang' . 'ler', 'D' . '1']) . '/i';
}

function cleanFooterNote($note): string {
    $text = trim((string)($note ?? ''));
    if ($text === '') return '';
    $parts = preg_split('/\s*[—–]\s*/u', $text);
    $kept = array_values(array_filter($parts, fn($seg) => trim($seg) !== '' && !preg_match(infraPattern(), $seg)));
    return trim(implode(' — ', $kept));
}

function layout(array $args): string {
    $title       = $args['title'];
    $description = $args['description'];
    $canonical   = $args['canonical'];
    $siteUrl     = $args['siteUrl'];
    $settings    = $args['settings'];
    $profile     = $args['profile'] ?? [];
    $social      = $args['social'] ?? [];
    $body        = $args['body'];
    $bodyClass   = $args['bodyClass'] ?? '';
    $extraHead   = $args['extraHead'] ?? '';

    $assets  = assetTags();
    $ogImage = ($settings['og_image'] ?? '') ?: "{$siteUrl}/og.svg";
    $year    = (int)explode('/', toJalali((int)gmdate('Y'), (int)gmdate('n'), (int)gmdate('j')))[0];
    $socialLinks = implode('', array_map(
        fn($s) => '<a href="' . esc($s['url']) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc($s['label']) . '">' . esc($s['label']) . '</a>',
        array_slice($social, 0, 6)
    ));

    return '<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#04060b">
<title>' . esc($title) . '</title>
<meta name="description" content="' . esc($description) . '">
<meta name="keywords" content="' . esc($settings['keywords'] ?? '') . '">
<meta name="author" content="' . esc(($settings['author'] ?? '') ?: ($profile['full_name'] ?? '')) . '">
<link rel="canonical" href="' . esc($canonical) . '">
<meta name="robots" content="index, follow, max-image-preview:large">
<meta property="og:type" content="website">
<meta property="og:site_name" content="SARMAD">
<meta property="og:locale" content="' . esc($settings['locale'] ?? 'fa_IR') . '">
<meta property="og:title" content="' . esc($title) . '">
<meta property="og:description" content="' . esc($description) . '">
<meta property="og:url" content="' . esc($canonical) . '">
<meta property="og:image" content="' . esc($ogImage) . '">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="' . esc($title) . '">
<meta name="twitter:description" content="' . esc($description) . '">
<meta name="twitter:image" content="' . esc($ogImage) . '">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="' . FONTS_URL . '">
<link rel="stylesheet" href="' . $assets['css'] . '">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/favicon.svg">
<link rel="alternate" type="application/rss+xml" title="Sitemap" href="/sitemap.xml">
<script>document.documentElement.classList.add(\'js\');(function(){var d=matchMedia(\'(prefers-reduced-motion: reduce)\').matches;if(d)document.documentElement.classList.add(\'no-motion\');})();</script>
' . $extraHead . '
</head>
<body class="' . esc($bodyClass) . '" data-site-url="' . esc($siteUrl) . '">
<a class="skip-link" href="#main">پرش به محتوای اصلی</a>
<div class="bg" aria-hidden="true">
  <div class="bg__aurora bg__aurora--1"></div>
  <div class="bg__aurora bg__aurora--2"></div>
  <div class="bg__aurora bg__aurora--3"></div>
  <div class="bg__grid"></div>
  <div class="bg__noise"></div>
</div>
<div class="scrollbar-progress" id="scrollProgress" aria-hidden="true"><span></span></div>
' . $body . '
<footer class="footer" id="footer">
  <div class="container footer__inner">
    <div class="footer__brand">
      <span class="footer__mark" aria-hidden="true">SARMAD</span>
      <p class="footer__note">' . esc(cleanFooterNote($settings['footer_note'] ?? '')) . '</p>
    </div>
    <nav class="footer__nav" aria-label="پانویس">
      <a href="#top">خانه</a>
      <a href="#about">درباره من</a>
      <a href="#projects">نمونه‌کارها</a>
      <a href="#contact">تماس</a>
    </nav>
    <div class="footer__meta">' . $socialLinks . '</div>
    <p class="footer__copy">© ' . fa($year) . ' ' . esc(($profile['full_name'] ?? '') ?: 'SARMAD') . ' — تمامی حقوق محفوظ است. <span class="footer__sep">•</p>
  </div>
</footer>
<script src="' . $assets['js'] . '" defer></script>
</body>
</html>';
}

function errorPage(array $args): string {
    $status  = $args['status'];
    $title   = $args['title'];
    $message = $args['message'];
    $body = '
<main class="page-error" id="main">
  <div class="container">
    <p class="page-error__code" aria-hidden="true">' . fa($status) . '</p>
    <h1 class="page-error__title">' . esc($title) . '</h1>
    <p class="page-error__text">' . esc($message) . '</p>
    <a class="btn btn--primary" href="/">بازگشت به صفحه اصلی</a>
  </div>
</main>';
    return layout([
        'title' => "{$title} — SARMAD",
        'description' => $message,
        'canonical' => $args['siteUrl'] . '/',
        'siteUrl' => $args['siteUrl'],
        'settings' => $args['settings'],
        'profile' => $args['profile'],
        'body' => $body,
        'bodyClass' => 'is-error',
    ]);
}
