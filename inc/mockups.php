<?php
/**
 * موکاپ‌های SVG سمت سرور برای کارت پروژه‌ها — معادل دقیق src/views/mockups.js
 */

require_once __DIR__ . '/icons.php';

function MOCKUP_PALETTES(): array {
    return [
        'cyan'   => ['a' => '#6ce7ff', 'b' => '#2f6bff', 'tint' => 'rgba(108,231,255,.16)'],
        'violet' => ['a' => '#d0aaff', 'b' => '#7b5cff', 'tint' => 'rgba(188,140,255,.16)'],
        'amber'  => ['a' => '#ffd98a', 'b' => '#ff9f3d', 'tint' => 'rgba(255,196,110,.16)'],
        'rose'   => ['a' => '#ffb8cb', 'b' => '#ff5d8f', 'tint' => 'rgba(255,120,160,.16)'],
        'green'  => ['a' => '#9df3c6', 'b' => '#1fc98a', 'tint' => 'rgba(120,240,190,.16)'],
    ];
}

function MOCKUP_ACCENTS(): array { return array_keys(MOCKUP_PALETTES()); }
function MOCKUP_KINDS(): array { return ['booking', 'menu', 'clinic', 'salon', 'app']; }

function mockupBar($x, $y, $w, $h, $o = 1, $r = 4): string {
    return "<rect x=\"{$x}\" y=\"{$y}\" width=\"{$w}\" height=\"{$h}\" rx=\"{$r}\" fill=\"currentColor\" opacity=\"{$o}\"/>";
}

function mockupFrame(string $title, string $subtitle, array $palette, string $id, string $inner): string {
    $t = esc($title);
    $st = esc($subtitle);
    return '
  <svg class="mockup__svg" viewBox="0 0 640 420" role="img" aria-label="' . $t . ' — پیش‌نمایش رابط کاربری" preserveAspectRatio="xMidYMid slice">
    <defs>
      <linearGradient id="mg-' . $id . '" x1="0" y1="0" x2="1" y2="1">
        <stop offset="0%" stop-color="' . $palette['a'] . '"/><stop offset="100%" stop-color="' . $palette['b'] . '"/>
      </linearGradient>
      <linearGradient id="mf-' . $id . '" x1="0" y1="0" x2="0" y2="1">
        <stop offset="0%" stop-color="#0b1220" stop-opacity=".95"/><stop offset="100%" stop-color="#060910" stop-opacity=".98"/>
      </linearGradient>
      <radialGradient id="mh-' . $id . '" cx="80%" cy="10%" r="70%">
        <stop offset="0%" stop-color="' . $palette['a'] . '" stop-opacity=".35"/><stop offset="100%" stop-color="' . $palette['a'] . '" stop-opacity="0"/>
      </radialGradient>
      <clipPath id="mc-' . $id . '"><rect x="0" y="0" width="640" height="420" rx="18"/></clipPath>
    </defs>
    <g clip-path="url(#mc-' . $id . ')">
      <rect width="640" height="420" fill="url(#mf-' . $id . ')"/>
      <rect width="640" height="420" fill="url(#mh-' . $id . ')"/>
      <g opacity=".14" stroke="currentColor" stroke-width="1">
        <path d="M0 84h640M0 168h640M0 252h640M0 336h640"/>
        <path d="M128 0v420M256 0v420M384 0v420M512 0v420"/>
      </g>
      ' . $inner . '
    </g>
    <g class="mockup__chrome">
      <rect x="1" y="1" width="638" height="418" rx="18" fill="none" stroke="url(#mg-' . $id . ')" stroke-opacity=".5"/>
      <rect x="0" y="0" width="640" height="34" fill="#070b13" opacity=".85"/>
      <circle cx="20" cy="17" r="4" fill="' . $palette['a'] . '" opacity=".9"/>
      <circle cx="36" cy="17" r="4" fill="currentColor" opacity=".22"/>
      <circle cx="52" cy="17" r="4" fill="currentColor" opacity=".22"/>
      <rect x="240" y="9" width="160" height="16" rx="8" fill="currentColor" opacity=".08"/>
      <text x="252" y="21" font-family="ui-monospace,monospace" font-size="10" fill="currentColor" opacity=".5">sarmadfallahzadeh.ir</text>
    </g>
    <g transform="translate(28 56)">
      <text x="0" y="0" font-family="ui-monospace,monospace" font-size="13" letter-spacing="2" fill="url(#mg-' . $id . ')">' . $st . '</text>
    </g>
  </svg>';
}

function mockupBooking(array $palette, string $id): string {
    $slots = [0, 1, 2, 3, 4, 5];
    $grid = '';
    foreach ([0, 1, 2] as $r) {
        foreach ([0, 1, 2] as $c) {
            $hot = ($r === 1 && $c === 1);
            $tx = $c * 76; $ty = $r * 60;
            $hour = str_pad((string)(9 + $r * 3 + $c), 2, '0', STR_PAD_LEFT) . ':' . ($c % 2 ? '30' : '00');
            $st = $slots[($r + $c) % 6] % 3 === 0 ? 'FULL' : 'FREE';
            $grid .= '
          <g transform="translate(' . $tx . ' ' . $ty . ')">
            <rect width="68" height="50" rx="10" fill="' . ($hot ? $palette['tint'] : 'rgba(255,255,255,.04)') . '" stroke="' . ($hot ? $palette['a'] : 'rgba(255,255,255,.09)') . '"/>
            <text x="34" y="24" text-anchor="middle" font-family="ui-monospace,monospace" font-size="12" fill="' . ($hot ? $palette['a'] : '#ffffff') . '" opacity="' . ($hot ? 1 : 0.55) . '">' . $hour . '</text>
            <text x="34" y="38" text-anchor="middle" font-family="ui-monospace,monospace" font-size="8" fill="#ffffff" opacity=".35">' . $st . '</text>
          </g>';
        }
    }
    return '
    <g class="mockup__layer mockup__layer--back" transform="translate(48 96)" color="#ffffff">
      ' . mockupBar(0, 0, 250, 260, 0.05, 14) . '
      ' . mockupBar(18, 22, 120, 10, 0.18) . '
      ' . mockupBar(18, 44, 190, 8, 0.1) . '
      ' . mockupBar(18, 74, 214, 46, 0.07, 10) . '
      ' . mockupBar(30, 88, 90, 9, 0.2) . '
      ' . mockupBar(30, 104, 140, 7, 0.1) . '
      ' . mockupBar(18, 134, 214, 46, 0.07, 10) . '
      ' . mockupBar(30, 148, 110, 9, 0.2) . '
      ' . mockupBar(30, 164, 120, 7, 0.1) . '
      ' . mockupBar(18, 194, 214, 40, 0.07, 10) . '
      ' . mockupBar(30, 208, 80, 9, 0.16) . '
    </g>
    <g class="mockup__layer mockup__layer--mid" transform="translate(330 84)" color="#ffffff">
      <rect width="262" height="288" rx="16" fill="#0a101c" stroke="currentColor" stroke-opacity=".12"/>
      ' . mockupBar(20, 20, 110, 11, 0.22) . '
      ' . mockupBar(20, 42, 180, 7, 0.1) . '
      <g transform="translate(20 68)">' . $grid . '
      </g>
    </g>
    <g class="mockup__layer mockup__layer--front" transform="translate(452 296)">
      <rect width="146" height="40" rx="20" fill="url(#mg-' . $id . ')"/>
      <text x="73" y="25" text-anchor="middle" font-family="ui-monospace,monospace" font-size="12" font-weight="700" fill="#06090f">BOOK NOW</text>
    </g>';
}

function mockupMenu(array $palette, string $id): string {
    $rows = '';
    foreach ([0, 1, 2, 3] as $i) {
        $rows .= '
          <g transform="translate(0 ' . ($i * 54) . ')">
            <rect width="260" height="44" rx="12" fill="rgba(255,255,255,.05)" stroke="rgba(255,255,255,.08)"/>
            <rect x="8" y="8" width="28" height="28" rx="8" fill="' . ($i === 1 ? $palette['tint'] : 'rgba(255,255,255,.07)') . '"/>
            ' . mockupBar(46, 14, 110, 8, 0.22) . '
            ' . mockupBar(46, 27, 70, 6, 0.1) . '
            <rect x="212" y="12" width="38" height="20" rx="10" fill="' . ($i === 1 ? $palette['a'] : 'rgba(255,255,255,.14)') . '" opacity="' . ($i === 1 ? 0.9 : 0.5) . '"/>
          </g>';
    }
    $qr = '';
    foreach ([0, 1, 2, 3, 4, 5] as $r) {
        foreach ([0, 1, 2, 3, 4, 5] as $c) {
            if (($r * 7 + $c * 5 + $r * $c) % 3 === 0) {
                $qr .= '<rect x="' . ($c * 21) . '" y="' . ($r * 21) . '" width="18" height="18" rx="4" fill="#ffffff" opacity=".82"/>';
            }
        }
    }
    return '
    <g class="mockup__layer mockup__layer--back" transform="translate(56 92)" color="#ffffff">
      ' . mockupBar(0, 0, 300, 276, 0.05, 16) . '
      ' . mockupBar(20, 20, 90, 11, 0.2) . '
      <g transform="translate(20 46)">' . $rows . '
      </g>
    </g>
    <g class="mockup__layer mockup__layer--mid" transform="translate(406 108)">
      <rect width="180" height="180" rx="18" fill="#0a101c" stroke="' . $palette['a'] . '" stroke-opacity=".45"/>
      <g transform="translate(28 28)" color="#ffffff">' . $qr . '
        <rect x="42" y="42" width="40" height="40" rx="10" fill="' . $palette['a'] . '" opacity=".9"/>
      </g>
      <text x="90" y="164" text-anchor="middle" font-family="ui-monospace,monospace" font-size="10" fill="#ffffff" opacity=".45">SCAN &amp; ORDER</text>
    </g>
    <g class="mockup__layer mockup__layer--front" transform="translate(406 306)">
      <rect width="180" height="40" rx="20" fill="url(#mg-' . $id . ')"/>
      <text x="90" y="25" text-anchor="middle" font-family="ui-monospace,monospace" font-size="12" font-weight="700" fill="#06090f">SEND ORDER</text>
    </g>';
}

function mockupClinic(array $palette, string $id): string {
    $cards = '';
    foreach ([0, 1, 2] as $i) {
        $cards .= '
        <g transform="translate(' . ($i * 188) . ' 0)">
          <rect width="168" height="176" rx="14" fill="rgba(255,255,255,.04)" stroke="rgba(255,255,255,.09)"/>
          <rect x="16" y="16" width="60" height="60" rx="30" fill="' . ($i === 1 ? $palette['tint'] : 'rgba(255,255,255,.07)') . '" stroke="' . ($i === 1 ? $palette['a'] : 'rgba(255,255,255,.12)') . '"/>
          ' . mockupBar(16, 92, 100, 10, 0.22) . '
          ' . mockupBar(16, 110, 130, 7, 0.1) . '
          ' . mockupBar(16, 124, 80, 7, 0.1) . '
          <rect x="16" y="142" width="136" height="20" rx="10" fill="' . ($i === 1 ? $palette['a'] : 'rgba(255,255,255,.1)') . '" opacity="' . ($i === 1 ? 0.85 : 0.45) . '"/>
        </g>';
    }
    return '
    <g class="mockup__layer mockup__layer--back" transform="translate(48 92)" color="#ffffff">
      ' . mockupBar(0, 0, 544, 60, 0.05, 14) . '
      ' . mockupBar(20, 22, 140, 12, 0.2) . '
      ' . mockupBar(20, 42, 220, 7, 0.1) . '
      <rect x="420" y="14" width="104" height="32" rx="16" fill="' . $palette['tint'] . '" stroke="' . $palette['a'] . '" stroke-opacity=".5"/>
      <text x="472" y="34" text-anchor="middle" font-family="ui-monospace,monospace" font-size="10" fill="' . $palette['a'] . '">APPOINTMENT</text>
    </g>
    <g class="mockup__layer mockup__layer--mid" transform="translate(48 176)" color="#ffffff">' . $cards . '
    </g>
    <g class="mockup__layer mockup__layer--front" transform="translate(48 372)" color="#ffffff">
      ' . mockupBar(0, 0, 544, 8, 0.06, 4) . '
      ' . mockupBar(0, 0, 320, 8, 0.5, 4) . '
    </g>';
}

function mockupSalon(array $palette, string $id): string {
    $items = '';
    foreach ([0, 1, 2, 3, 4, 5] as $i) {
        $col = $i % 3;
        $row = intdiv($i, 3);
        $items .= '<g transform="translate(' . ($col * 188) . ' ' . ($row * 74) . ')">
          <rect width="168" height="62" rx="12" fill="' . ($i === 2 ? $palette['tint'] : 'rgba(255,255,255,.04)') . '" stroke="' . ($i === 2 ? $palette['a'] : 'rgba(255,255,255,.08)') . '" stroke-opacity="' . ($i === 2 ? 0.5 : 0.35) . '"/>
          <rect x="12" y="14" width="34" height="34" rx="10" fill="' . ($i === 2 ? $palette['a'] : 'rgba(255,255,255,.1)') . '" opacity="' . ($i === 2 ? 0.8 : 0.4) . '"/>
          ' . mockupBar(56, 20, 78, 9, 0.2) . '
          ' . mockupBar(56, 36, 52, 7, 0.1) . '
        </g>';
    }
    return '
    <g class="mockup__layer mockup__layer--back" transform="translate(48 92)" color="#ffffff">
      ' . mockupBar(0, 0, 544, 120, 0.05, 16) . '
      <g transform="translate(28 26)">
        ' . mockupBar(0, 0, 180, 14, 0.24) . '
        ' . mockupBar(0, 26, 300, 8, 0.1) . '
        ' . mockupBar(0, 42, 240, 8, 0.1) . '
        <rect x="0" y="62" width="120" height="30" rx="15" fill="url(#mg-' . $id . ')"/>
        <text x="60" y="82" text-anchor="middle" font-family="ui-monospace,monospace" font-size="11" font-weight="700" fill="#06090f">RESERVE</text>
      </g>
    </g>
    <g class="mockup__layer mockup__layer--mid" transform="translate(48 236)">' . $items . '
    </g>
    <g class="mockup__layer mockup__layer--front" transform="translate(496 104)">
      <rect width="96" height="30" rx="15" fill="#06090f" stroke="' . $palette['a'] . '" stroke-opacity=".55"/>
      <text x="48" y="20" text-anchor="middle" font-family="ui-monospace,monospace" font-size="10" fill="' . $palette['a'] . '">LUXURY</text>
    </g>';
}

function mockupGeneric(array $palette, string $id): string {
    $cards = '';
    foreach ([0, 1, 2] as $i) {
        $cards .= '<g transform="translate(' . ($i * 188) . ' 0)">
        <rect width="168" height="150" rx="14" fill="rgba(255,255,255,.04)" stroke="rgba(255,255,255,.09)"/>
        ' . mockupBar(16, 18, 136, 62, 0.07, 10) . '
        ' . mockupBar(16, 94, 100, 10, 0.2) . '
        ' . mockupBar(16, 112, 130, 7, 0.1) . '
      </g>';
    }
    return '
    <g class="mockup__layer mockup__layer--back" transform="translate(48 96)" color="#ffffff">
      ' . mockupBar(0, 0, 544, 90, 0.05, 16) . '
      ' . mockupBar(24, 26, 200, 14, 0.22) . '
      ' . mockupBar(24, 52, 320, 8, 0.1) . '
    </g>
    <g class="mockup__layer mockup__layer--mid" transform="translate(48 210)">' . $cards . '
    </g>';
}

/** ساخت موکاپ SVG برای یک پروژه. */
function projectMockup(array $project): string {
    $palettes = MOCKUP_PALETTES();
    $accent = isset($palettes[$project['accent'] ?? '']) ? $project['accent'] : 'cyan';
    $palette = $palettes[$accent];
    $id = 'p' . ((int)($project['id'] ?? 0));
    $renderers = [
        'booking' => 'mockupBooking', 'menu' => 'mockupMenu', 'clinic' => 'mockupClinic',
        'salon' => 'mockupSalon', 'app' => 'mockupGeneric',
    ];
    $fn = $renderers[$project['mockup'] ?? ''] ?? 'mockupGeneric';
    $badge = $project['subtitle'] ?: ($project['title'] ?? '');
    $badge = utf8Sub(utf8Upper($badge), 0, 34);
    return '
  <div class="mockup" data-accent="' . esc($accent) . '" style="--mk-a:' . $palette['a'] . ';--mk-b:' . $palette['b'] . '">
    ' . mockupFrame((string)($project['title'] ?? ''), $badge, $palette, $id, $fn($palette, $id)) . '
    <span class="mockup__icon" aria-hidden="true">' . icon(projectIcon($project['mockup'] ?? ''), 18) . '</span>
  </div>';
}
