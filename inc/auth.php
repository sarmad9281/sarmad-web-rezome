<?php
/**
 * احراز هویت پنل مدیریت — معادل دقیق src/lib/auth.js
 * - رمز با PBKDF2-SHA256 (۱۰۰٬۰۰۰ تکرار) — همان قالب pbkdf2$iter$salt$hash
 *   یعنی هش‌های ساخته‌شده در نسخه Cloudflare بدون تغییر قابل استفاده‌اند.
 * - نشست با کوکی HttpOnly + امضای HMAC-SHA256 (کلید مشتق از secret + هش رمز)
 * - محدودسازی تلاش ناموفق بر اساس IP (جدول اختصاصی با پیشوند پروژه)
 */

require_once __DIR__ . '/repo.php';

const PBKDF2_ITERATIONS = 100000;
const MAX_PBKDF2_ITERATIONS = 100000; // هم‌تراز با سقف Workers — رفتار یکسان
const SESSION_COOKIE = 'sarmad_admin';
const SESSION_TTL_SECONDS = 604800; // 7 روز
const MAX_FAILED_ATTEMPTS = 6;
const COOLDOWN_SECONDS = 900; // 15 دقیقه

// ------------------------------------------------ دسترسی عمومی به تنظیمات

function getSettingValue(string $key): ?string {
    $v = qScalar('SELECT svalue FROM ' . t('settings') . ' WHERE skey = :k', ['k' => $key]);
    return $v === null ? null : (string)$v;
}

function setSettingValue(string $key, string $value): void {
    $table = t('settings');
    q("INSERT INTO {$table} (skey, svalue) VALUES (:k, :v)
       ON DUPLICATE KEY UPDATE svalue = :v2", ['k' => $key, 'v' => $value, 'v2' => $value]);
}

// ------------------------------------------------------------------- رمز

function hashPassword(string $password): string {
    $salt = random_bytes(16);
    $derived = hash_pbkdf2('sha256', $password, $salt, PBKDF2_ITERATIONS, 32, true);
    return 'pbkdf2$' . PBKDF2_ITERATIONS . '$' . toBase64Url($salt) . '$' . toBase64Url($derived);
}

function parseStoredPassword($stored): ?array {
    $parts = explode('$', (string)($stored ?? ''));
    if (count($parts) !== 4) return null;
    [$scheme, $iterationsRaw, $saltRaw, $hashRaw] = $parts;
    if ($scheme !== 'pbkdf2' || $saltRaw === '' || $hashRaw === '') return null;
    if (!preg_match('/^\d+$/', $iterationsRaw)) return null;
    return ['iterations' => (int)$iterationsRaw, 'saltRaw' => $saltRaw, 'hashRaw' => $hashRaw];
}

function storedPasswordUsable($stored): bool {
    $p = parseStoredPassword($stored);
    return $p !== null && $p['iterations'] <= MAX_PBKDF2_ITERATIONS;
}

/** آیا هش با تکرار متفاوت (قدیمی‌تر) ساخته شده و باید تازه شود؟ */
function needsRehash($stored): bool {
    $p = parseStoredPassword($stored);
    return $p !== null && $p['iterations'] <= MAX_PBKDF2_ITERATIONS && $p['iterations'] !== PBKDF2_ITERATIONS;
}

function verifyPassword(string $password, $stored): bool {
    $p = parseStoredPassword($stored);
    // هش‌های با تکرار بیش از سقف (مثل 120000) قابل بررسی نیستند؛ «نادرست» برمی‌گردد
    if ($p === null || $p['iterations'] > MAX_PBKDF2_ITERATIONS) return false;
    try {
        $expected = fromBase64Url($p['hashRaw']);
        if ($expected === '') return false;
        $salt = fromBase64Url($p['saltRaw']);
        $derived = hash_pbkdf2('sha256', $password, $salt, $p['iterations'], strlen($expected), true);
        return hash_equals($expected, $derived);
    } catch (Throwable $e) {
        return false;
    }
}

// ------------------------------------------------------------------ نشست

function hmacSecret(): string {
    $passwordHash = getSettingValue('admin_password') ?: 'no-admin-yet';
    $extra = (string)(cfg('session_secret') ?? '');
    return "sarmad:{$extra}:{$passwordHash}";
}

function signPayload(string $payload): string {
    return toBase64Url(hash_hmac('sha256', $payload, hmacSecret(), true));
}

function currentEpoch(): int {
    return (int)(getSettingValue('admin_epoch') ?: 0);
}

function createSessionToken(int $adminId = 1): string {
    $issued = time();
    $expires = $issued + SESSION_TTL_SECONDS;
    $nonce = toBase64Url(random_bytes(8));
    $epoch = currentEpoch();
    $payload = "{$adminId}.{$issued}.{$expires}.{$nonce}.{$epoch}";
    return toBase64Url($payload) . '.' . signPayload($payload);
}

function verifySessionToken(?string $token): ?array {
    if (!$token || substr_count($token, '.') !== 1) return null;
    [$payloadB64, $signature] = explode('.', $token, 2);
    $payload = fromBase64Url($payloadB64);
    if ($payload === '') return null;
    if (!hash_equals(signPayload($payload), $signature)) return null;
    $parts = explode('.', $payload);
    if (count($parts) !== 5) return null;
    [$adminId, $issuedRaw, $expiresRaw, , $epochRaw] = $parts;
    $expires = (int)$expiresRaw;
    $issued = (int)$issuedRaw;
    if (!$expires || !$issued || $expires < time()) return null;
    // با تغییر رمز، epoch بالا می‌رود و همه نشست‌های قبلی باطل می‌شوند.
    if ((int)$epochRaw !== currentEpoch()) return null;
    return ['adminId' => (int)$adminId, 'issued' => $issued, 'expires' => $expires];
}

function sessionCookie(string $token, int $maxAge = SESSION_TTL_SECONDS): string {
    $secure = isHttps() ? '; Secure' : '';
    return SESSION_COOKIE . "={$token}; Path=/; HttpOnly; SameSite=Strict; Max-Age={$maxAge}{$secure}";
}

function clearSessionCookie(): string {
    return SESSION_COOKIE . '=; Path=/; HttpOnly; SameSite=Strict; Max-Age=0';
}

function readSessionCookie(): ?string {
    $header = $_SERVER['HTTP_COOKIE'] ?? '';
    foreach (explode(';', $header) as $c) {
        $c = trim($c);
        if (str_starts_with($c, SESSION_COOKIE . '=')) {
            return substr($c, strlen(SESSION_COOKIE) + 1);
        }
    }
    return null;
}

function currentAdmin(): ?array {
    return verifySessionToken(readSessionCookie());
}

function isHttps(): bool {
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || (($_SERVER['SERVER_PORT'] ?? '') == 443);
}

function adminPasswordState(): string {
    $stored = getSettingValue('admin_password');
    if (!$stored) return 'missing';
    return storedPasswordUsable($stored) ? 'ok' : 'unusable';
}

/** تازه‌سازی شفاف هش پس از ورود موفق (بدون ابطال نشست). */
function rehashAdminPassword(string $password): void {
    setSettingValue('admin_password', hashPassword($password));
}

function setAdminPassword(string $password, bool $rotate = false): bool {
    if (strlen($password) < 8) throw new RuntimeException('رمز عبور باید حداقل ۸ کاراکتر باشد.');
    if (!preg_match('/\d/', $password) || !preg_match('/[a-zA-Z\x{0600}-\x{06FF}]/u', $password)) {
        throw new RuntimeException('رمز عبور باید ترکیبی از حرف و عدد باشد.');
    }
    setSettingValue('admin_password', hashPassword($password));
    if ($rotate) setSettingValue('admin_epoch', (string)(currentEpoch() + 1));
    return true;
}

function checkAdminPassword(string $password): bool {
    return verifyPassword($password, getSettingValue('admin_password'));
}

// ------------------------------------------------ محدودسازی تلاش ناموفق (DB)

function loginBlocked(string $ip): bool {
    $table = t('login_attempts');
    q("DELETE FROM {$table} WHERE first_at < :cutoff", ['cutoff' => time() - COOLDOWN_SECONDS]);
    $row = qOne("SELECT attempt_count, first_at FROM {$table} WHERE ip = :ip", ['ip' => $ip]);
    if (!$row) return false;
    return (int)$row['attempt_count'] >= MAX_FAILED_ATTEMPTS;
}

function loginSecondsLeft(string $ip): int {
    $row = qOne('SELECT first_at FROM ' . t('login_attempts') . ' WHERE ip = :ip', ['ip' => $ip]);
    if (!$row) return 0;
    return max(0, COOLDOWN_SECONDS - (time() - (int)$row['first_at']));
}

function registerFailedLogin(string $ip): int {
    $table = t('login_attempts');
    $now = time();
    $row = qOne("SELECT attempt_count, first_at FROM {$table} WHERE ip = :ip", ['ip' => $ip]);
    if (!$row || $now - (int)$row['first_at'] > COOLDOWN_SECONDS) {
        q("INSERT INTO {$table} (ip, attempt_count, first_at) VALUES (:ip, 1, :now)
           ON DUPLICATE KEY UPDATE attempt_count = 1, first_at = :now2",
            ['ip' => $ip, 'now' => $now, 'now2' => $now]);
        return 1;
    }
    $count = (int)$row['attempt_count'] + 1;
    q("UPDATE {$table} SET attempt_count = :c WHERE ip = :ip", ['c' => $count, 'ip' => $ip]);
    return $count;
}

function resetFailedLogin(string $ip): void {
    q('DELETE FROM ' . t('login_attempts') . ' WHERE ip = :ip', ['ip' => $ip]);
}
