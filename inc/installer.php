<?php
/**
 * نصب‌کننده خودکار دیتابیس — بدون phpMyAdmin
 *
 * - در اولین اجرای سایت، اتصال MySQL را بررسی می‌کند؛
 * - اگر جدول‌های اختصاصی پروژه (sarmadpf_*) وجود نداشتند، ساختار + داده اولیه
 *   را از inc/schema.sql می‌سازد؛
 * - پس از نصب موفق، فایل قفل inc/install.lock نوشته می‌شود و نصب‌کننده برای همیشه
 *   (تا حذف دستی فایل قفل) غیرفعال می‌ماند؛
 * - ایمنی: فقط دستورهایی اجرا می‌شوند که منحصراً به جدول‌های sarmadpf_*
 *   اشاره دارند؛ هیچ جدول/داده متعلق به پروژه‌های دیگر لمس نمی‌شود.
 */

require_once __DIR__ . '/db.php';

function installLockPath(): string {
    return __DIR__ . '/install.lock';
}

function installLocked(): bool {
    return is_file(installLockPath());
}

function writeInstallLock(string $note): bool {
    $payload = json_encode([
        'installed_at' => gmdate('Y-m-d H:i:s'),
        'note' => $note,
        'prefix' => cfg('table_prefix'),
    ], JSON_UNESCAPED_UNICODE);
    return @file_put_contents(installLockPath(), $payload) !== false;
}

/**
 * آیا جدول تنظیمات این پروژه وجود دارد؟
 * - جدول نیست → false (برای نصب اقدام می‌شود)
 * - خطای واقعی اتصال → استثنا PDOException پرتاب می‌شود
 */
function projectTablesExist(): bool {
    try {
        qScalar('SELECT COUNT(*) FROM ' . t('settings'));
        return true;
    } catch (PDOException $e) {
        $code = (string)$e->getCode();
        if ($code === '42S02' || str_contains($e->getMessage(), "doesn't exist") || str_contains($e->getMessage(), 'Table')) {
            return false;
        }
        throw $e;
    }
}

/** جداکننده صورت‌های SQL با احترام به رشته‌های نقل‌قول‌دار. */
function splitSqlStatements(string $sql): array {
    $statements = [];
    $current = '';
    $inString = false;
    $len = strlen($sql);
    for ($i = 0; $i < $len; $i++) {
        $ch = $sql[$i];
        if ($inString) {
            $current .= $ch;
            if ($ch === "'") {
                if ($i + 1 < $len && $sql[$i + 1] === "'") { $current .= "'"; $i++; }
                elseif ($i > 0 && $sql[$i - 1] === '\\') { /* escaped */ }
                else { $inString = false; }
            }
            continue;
        }
        if ($ch === "'") { $inString = true; $current .= $ch; continue; }
        if ($ch === ';') {
            $stmt = trim($current);
            if ($stmt !== '') $statements[] = $stmt;
            $current = '';
            continue;
        }
        $current .= $ch;
    }
    $stmt = trim($current);
    if ($stmt !== '') $statements[] = $stmt;
    return array_values(array_filter(array_map(function ($s) {
        $lines = array_filter(explode("\n", $s), fn($l) => !str_starts_with(trim($l), '--'));
        return trim(implode("\n", $lines));
    }, $statements), fn($s) => $s !== ''));
}

/**
 * گارد ایمنی: دستور فقط زمانی اجرا می‌شود که همه نام جدول‌های داخل آن
 * با پیشوند اختصاصی پروژه شروع شوند (یا اصلاً نام جدولی نداشته باشند،
 * مثل SET FOREIGN_KEY_CHECKS).
 */
function statementTouchesOnlyOwnTables(string $stmt, string $prefix): bool {
    if (preg_match_all('/(?:TABLE(?:\s+IF\s+NOT\s+EXISTS)?|FROM|INTO|UPDATE|REFERENCES|JOIN)\s+`?([a-zA-Z0-9_]+)`?/i', $stmt, $m)) {
        foreach ($m[1] as $name) {
            if (stripos($name, $prefix) !== 0) return false;
        }
    }
    return true;
}

/** اجرای کامل نصب: اتصال → ساخت جدول‌ها → داده اولیه → قفل. */
function runInstaller(): array {
    $prefix = cfg('table_prefix');

    // ۱) بررسی اتصال (همه روش‌های اتصال به‌ترتیب امتحان می‌شوند)
    try {
        $pdo = db();
    } catch (Throwable $e) {
        return [
            'ok' => false,
            'error' => 'اتصال به MySQL/MariaDB برقرار نشد. نام دیتابیس، کاربر، رمز و host را در فایل config.php بررسی کنید.'
                . "\nجزئیات فنی هر روش اتصال:\n" . $e->getMessage(),
        ];
    }

    // ۲) اجرای اسکیمای اختصاصی (فقط جدول‌های sarmadpf_*)
    $schemaFile = __DIR__ . '/schema.sql';
    if (!is_file($schemaFile)) {
        return ['ok' => false, 'error' => 'فایل اسکیمای داخلی (inc/schema.sql) پیدا نشد.'];
    }
    $statements = splitSqlStatements((string)file_get_contents($schemaFile));

    $createdTables = [];
    $executed = 0;
    $skipped = 0;
    try {
        foreach ($statements as $stmt) {
            if (!statementTouchesOnlyOwnTables($stmt, $prefix)) { $skipped++; continue; } // هرگز دستوری خارج از پیشوند اجرا نمی‌شود
            $pdo->exec($stmt);
            $executed++;
            if (preg_match('/CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?`?([a-zA-Z0-9_]+)`?/i', $stmt, $tm)) {
                $createdTables[] = $tm[1];
            }
        }
    } catch (Throwable $e) {
        return ['ok' => false, 'error' => 'خطا در اجرای اسکیمای دیتابیس: ' . $e->getMessage()];
    }

    // ۳) راستی‌آزمایی ساختار و داده
    try {
        $checks = [
            'settings' => (int)qScalar('SELECT COUNT(*) FROM ' . t('settings')),
            'profile'  => (int)qScalar('SELECT COUNT(*) FROM ' . t('profile')),
            'projects' => (int)qScalar('SELECT COUNT(*) FROM ' . t('projects')),
            'social'   => (int)qScalar('SELECT COUNT(*) FROM ' . t('social_links')),
            'languages'=> (int)qScalar('SELECT COUNT(*) FROM ' . t('languages')),
        ];
        if ($checks['settings'] < 1 || $checks['profile'] < 1 || $checks['projects'] < 1) {
            return ['ok' => false, 'error' => 'ساخت جدول‌ها انجام شد اما داده اولیه کامل نیست؛ فایل inc/schema.sql را بررسی کنید.'];
        }
    } catch (Throwable $e) {
        return ['ok' => false, 'error' => 'راستی‌آزمایی پس از نصب ناموفق بود: ' . $e->getMessage()];
    }

    // ۴) قفل نصب‌کننده
    writeInstallLock('auto-install');

    return [
        'ok' => true,
        'tables' => array_values(array_unique($createdTables)),
        'seed' => $checks,
        'executed' => $executed,
        'skipped' => $skipped,
    ];
}

/**
 * بررسی خودکار در هر درخواست:
 * - قفل موجود → هیچ کاری نمی‌شود (مسیر سریع)؛
 * - جدول‌ها موجود ولی قفل نیست → فقط قفل نوشته می‌شود (بدون دستکاری داده)؛
 * - جدول‌ها نیستند → نصب کامل اجرا می‌شود.
 * در خطای اتصال، آرایه خطا برمی‌گردد.
 */
function ensureInstalled(): ?array {
    if (installLocked()) return null;
    try {
        if (projectTablesExist()) {
            writeInstallLock('tables-already-existed');
            return null;
        }
    } catch (Throwable $e) {
        return [
            'ok' => false,
            'error' => 'اتصال به MySQL/MariaDB برقرار نشد. نام دیتابیس، کاربر، رمز و host را در فایل config.php بررسی کنید.'
                . "\nجزئیات فنی هر روش اتصال:\n" . $e->getMessage(),
        ];
    }
    $res = runInstaller();
    return $res['ok'] ? null : $res;
}
