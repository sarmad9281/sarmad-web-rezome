<?php
require __DIR__ . '/../inc/pages.php';
require __DIR__ . '/../inc/public_api.php';
$content = [
    'settings' => ['site_title' => 'عنوان', 'site_description' => 'توضیحات'],
    'profile' => ['brand' => 'SARMAD', 'full_name' => 'سرمد'],
    'social' => [], 'projects' => [], 'languages' => [],
];
$html = renderHomePage($content, 'https://example.ir');
$checks = [
    'single descriptive h1' => substr_count($html, '<h1 ') === 1 && str_contains($html, 'طراحی سایت برای ایده‌ها و کسب‌وکارها'),
    'services section and navigation' => str_contains($html, 'id="services"') && str_contains($html, 'href="#services"'),
    'contact form retained' => str_contains($html, 'id="contactForm"'),
    'animated brand and orb retained' => str_contains($html, 'id="wordTilt"') && str_contains($html, 'id="heroOrb"'),
    'service coverage' => str_contains($html, 'فروشگاه اینترنتی') && str_contains($html, 'رزرو و نوبت‌دهی'),
    'editable SEO title retained' => str_contains($html, '<title>عنوان</title>'),
];
$xml = sitemapXml('https://example.ir', [['url' => 'https://other-project.example/']]);
$checks['sitemap excludes external projects and fragments'] = str_contains($xml, 'https://example.ir/') && !str_contains($xml, 'other-project') && !str_contains($xml, '#');
foreach ($checks as $name => $ok) {
    echo ($ok ? 'PASS ' : 'FAIL ') . $name . "\n";
    if (!$ok) exit(1);
}
