<?php
require __DIR__ . '/../inc/public_api.php';
$xml = sitemapXml('https://example.ir/', [['url' => 'https://external.example/']]);
$checks = [
    'home page included once' => substr_count($xml, '<loc>https://example.ir/</loc>') === 1,
    'external pages excluded' => !str_contains($xml, 'external.example'),
    'fragment URLs excluded' => !str_contains($xml, '#'),
    'no artificial last modified date' => !str_contains($xml, '<lastmod>'),
];
foreach ($checks as $name => $passed) {
    echo ($passed ? 'PASS ' : 'FAIL ') . $name . "\n";
    if (!$passed) exit(1);
}
