<?php
/**
 * آیکون‌ها — معادل src/views/icons.js (داده‌ها در icons-data.php تولید خودکار شده‌اند)
 */

require_once __DIR__ . '/icons-data.php';

function icon(string $name, int $size = 20, string $cls = '', $strokeWidth = 1.7): string {
    global $ICONS;
    $body = $ICONS[$name] ?? $ICONS['link'];
    return '<svg class="ico ' . $cls . '" width="' . $size . '" height="' . $size
        . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth
        . '" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
        . $body . '</svg>';
}

/** نگاشت آیکون مناسب برای هر پروژه بر اساس نوع mockup. */
function projectIcon(string $mockup): string {
    return match ($mockup) {
        'booking' => 'scissors',
        'menu'    => 'cup',
        'clinic'  => 'stethoscope',
        'salon'   => 'spark',
        default   => 'layers',
    };
}
