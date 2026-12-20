<?php
/**
 * ابزارهای پایه — معادل دقیق src/lib/util.js در نسخه Cloudflare.
 */

/**
 * ابزارهای UTF-8 بدون نیاز به افزونه mbstring
 * (روی همه هاست‌های اشتراکی DirectAdmin بدون نصب افزونه اضافه کار می‌کند)
 */
function utf8Len(string $s): int {
    if ($s === '') return 0;
    $m = preg_match_all('/./su', $s);
    return $m === false ? strlen($s) : $m;
}

function utf8Sub(string $s, int $start, ?int $length = null): string {
    $pattern = $length === null ? '/.{' . $start . ',}/su' : '/.{' . $start . ',' . $length . '}/su';
    return preg_match($pattern, $s, $m) ? $m[0] : '';
}

function utf8Upper(string $s): string {
    return preg_replace_callback('/[a-z]+/', fn($m) => strtoupper($m[0]), $s);
}

function utf8Lower(string $s): string {
    return preg_replace_callback('/[A-Z]+/', fn($m) => strtolower($m[0]), $s);
}

/** فرار از کاراکترهای HTML. */
function esc($value) {
    if ($value === null || $value === false) return '';
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** تبدیل ارقام لاتین به فارسی (فقط برای نمایش). */
function fa($value) {
    if ($value === null) return '';
    return str_replace(
        ['0','1','2','3','4','5','6','7','8','9'],
        ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'],
        (string)$value
    );
}

/** تبدیل ارقام فارسی/عربی به لاتین (برای ورودی فرم‌ها). */
function toLatinDigits($value) {
    if ($value === null) return '';
    $s = (string)$value;
    $s = str_replace(['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'], ['0','1','2','3','4','5','6','7','8','9'], $s);
    $s = str_replace(['٠','١','٢','٣','٤','٥','٦','٧','٨','٩'], ['0','1','2','3','4','5','6','7','8','9'], $s);
    return $s;
}

const FA_MONTHS = ['فروردین','اردیبهشت','خرداد','تیر','مرداد','شهریور','مهر','آبان','آذر','دی','بهمن','اسفند'];

/** تبدیل میلادی به شمسی — الگوریتم jalaali (یکسان با نسخه JS). */
function toJalali(int $gy, int $gm, int $gd): string {
    $g_d_m = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
    $gy2 = $gm > 2 ? $gy + 1 : $gy;
    $days = 355666 + 365 * $gy
        + intdiv($gy2 + 3, 4) - intdiv($gy2 + 99, 100) + intdiv($gy2 + 399, 400)
        + $gd + $g_d_m[$gm - 1];
    $jy = -1595 + 33 * intdiv($days, 12053);
    $days %= 12053;
    $jy += 4 * intdiv($days, 1461);
    $days %= 1461;
    if ($days > 365) {
        $jy += intdiv($days - 1, 365);
        $days = ($days - 1) % 365;
    }
    if ($days < 186) {
        $jm = 1 + intdiv($days, 31);
        $jd = 1 + ($days % 31);
    } else {
        $jm = 7 + intdiv($days - 186, 30);
        $jd = 1 + (($days - 186) % 30);
    }
    return $jy . '/' . str_pad((string)$jm, 2, '0', STR_PAD_LEFT) . '/' . str_pad((string)$jd, 2, '0', STR_PAD_LEFT);
}

/** تاریخ خوانای فارسی از یک timestamp (UTC). */
function faDate(?string $input): string {
    if (!$input) return '';
    $ts = strtotime($input);
    if ($ts === false) return (string)$input;
    [$jy, $jm, $jd] = explode('/', toJalali((int)gmdate('Y', $ts), (int)gmdate('n', $ts), (int)gmdate('j', $ts)));
    return fa($jd) . ' ' . FA_MONTHS[(int)$jm - 1] . ' ' . fa($jy);
}

/** تاریخ و ساعت خوانا (پنل مدیریت). */
function faDateTime(?string $input): string {
    if (!$input) return '—';
    $ts = strtotime($input);
    if ($ts === false) return (string)$input;
    return faDate($input) . ' — ' . fa(gmdate('H:i', $ts));
}

/** جدا کردن لیست‌های متنی (کاما، ویرگول فارسی یا خط جدید). */
function splitList($value): array {
    if ($value === null || $value === '') return [];
    $parts = preg_split('/[,،\n]/u', (string)$value);
    return array_values(array_filter(array_map('trim', $parts), fn($s) => $s !== ''));
}

/** جدا کردن لیست چندخطی (فقط خط جدید). */
function splitLines($value): array {
    if ($value === null || $value === '') return [];
    $parts = preg_split('/\r?\n/', (string)$value);
    return array_values(array_filter(array_map('trim', $parts), fn($s) => $s !== ''));
}

function slugify($value): string {
    $s = trim(utf8Lower((string)($value ?? '')));
    $s = str_replace(['"', "'", '`'], '', $s);
    // هر چیزی جز a-z0-9 و حروف فارسی → خط تیره (یکسان با رگس JS)
    $s = preg_replace('/[^a-z0-9\x{0600}-\x{06FF}]+/u', '-', $s);
    $s = trim($s, '-');
    return utf8Sub($s, 0, 80);
}

function clampInt($value, int $min, int $max, ?int $fallback = null): int {
    if ($fallback === null) $fallback = $min;
    if (!preg_match('/^-?\d+/', toLatinDigits($value), $m)) return $fallback;
    $n = (int)$m[0];
    return min($max, max($min, $n));
}

function cleanText($value, int $max = 5000): string {
    $s = str_replace("\0", '', (string)($value ?? ''));
    $s = trim($s);
    return utf8Sub($s, 0, $max);
}

function isValidEmail($value): bool {
    return (bool)preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/u', trim((string)($value ?? '')));
}

function isValidUrl($value): bool {
    if (!$value) return false;
    $parts = parse_url((string)$value);
    if (!$parts || !isset($parts['scheme'])) return false;
    return in_array(strtolower($parts['scheme']), ['http', 'https', 'mailto', 'tel'], true);
}

/** base64url (بدون padding) — سازگار با نسخه Workers. */
function toBase64Url(string $bytes): string {
    return rtrim(strtr(base64_encode($bytes), '+/', '-_'), '=');
}

function fromBase64Url(string $value): string {
    $padded = strtr($value, '-_', '+/');
    $mod = strlen($padded) % 4;
    if ($mod) $padded .= str_repeat('=', 4 - $mod);
    $out = base64_decode($padded, true);
    return $out === false ? '' : $out;
}

/** نسخه استاتیک‌ها (djb2 روی بایت‌های UTF-8 — پایدار و بدون وابستگی خارجی). */
function assetVersion(string $text): string {
    $hash = 5381;
    $len = strlen($text);
    for ($i = 0; $i < $len; $i++) {
        $hash = (($hash << 5) + $hash + ord($text[$i])) & 0xFFFFFFFF;
    }
    return base_convert((string)$hash, 10, 36);
}

/** IP کلاینت (هدر پروکسی یا fallback). */
function clientIp(): string {
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP'] as $h) {
        if (!empty($_SERVER[$h])) {
            $first = trim(explode(',', $_SERVER[$h])[0]);
            if ($first !== '') return $first;
        }
    }
    return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
}
