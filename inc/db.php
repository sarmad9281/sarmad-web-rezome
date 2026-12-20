<?php
/**
 * اتصال دیتابیس (PDO) + ابزارهای کوئری.
 * همه کوئری‌ها فقط با جداول دارای پیشوند اختصاصی پروژه کار می‌کنند.
 *
 * اولویت تنظیمات اتصال:
 *   1) inc/db-local.php  (اگر ویزارد نصب یک‌بار آن را ساخته باشد)
 *   2) config.php
 */

require_once __DIR__ . '/util.php';

function cfg(?string $key = null) {
    $c = require dirname(__DIR__) . '/config.php';
    $local = __DIR__ . '/db-local.php';
    if (is_file($local)) {
        $override = require $local;
        if (is_array($override)) {
            $c['db'] = array_merge($c['db'] ?? [], $override);
        }
    }
    return $key === null ? $c : $c[$key];
}

/** نام کامل جدول با پیشوند اختصاصی — تنها راه ساختن نام جدول در این پروژه. */
function t(string $short): string {
    $prefix = cfg('table_prefix');
    // محافظ: فقط نام‌های کوتاه مجاز (جلوگیری از تزریق نام جدول)
    static $allowed = ['settings','profile','projects','social_links','languages','skills',
        'skill_categories','experience','education','courses','messages','login_attempts','rate_limits'];
    if (!in_array($short, $allowed, true)) {
        throw new RuntimeException("table not allowed: {$short}");
    }
    return $prefix . $short;
}

/**
 * تلاش برای اتصال با یک پیکربندی مشخص — همه روش‌های رایج هاست‌های اشتراکی
 * (TCP با host/پورت، سوکت پیش‌فرض، 127.0.0.1، مسیرهای رایج Unix Socket)
 * به‌ترتیب امتحان می‌شوند؛ اولین اتصال موفق برمی‌گردد.
 *
 * @throws RuntimeException با فهرست خطای هر روش
 */
function connectWith(array $d): PDO {
    $charset = $d['charset'] ?? 'utf8mb4';
    $host = trim((string)($d['host'] ?? 'localhost'));
    $port = (int)($d['port'] ?? 3306);
    $name = (string)($d['name'] ?? '');
    $user = (string)($d['user'] ?? '');
    $pass = (string)($d['password'] ?? '');

    if (!extension_loaded('pdo_mysql')) {
        throw new RuntimeException("افزونه PDO MySQL روی PHP هاست فعال نیست. در DirectAdmin بخش «Select PHP Version» ماژول pdo_mysql را فعال کنید.");
    }

    $attempts = [];
    $attempts["host={$host},port={$port} (TCP)"] = "mysql:host={$host};port={$port};dbname={$name};charset={$charset}";
    $attempts["host={$host} (سوکت پیش‌فرض PHP)"] = "mysql:host={$host};dbname={$name};charset={$charset}";
    if ($host !== '127.0.0.1') {
        $attempts["host=127.0.0.1,port={$port} (TCP)"] = "mysql:host=127.0.0.1;port={$port};dbname={$name};charset={$charset}";
    }
    if (!empty($d['socket'])) {
        $attempts['unix_socket=' . $d['socket'] . ' (از تنظیمات)'] = "mysql:unix_socket={$d['socket']};dbname={$name};charset={$charset}";
    }
    foreach (['/var/lib/mysql/mysql.sock', '/tmp/mysql.sock', '/run/mysqld/mysqld.sock',
              '/var/run/mysqld/mysqld.sock', '/opt/lampp/var/mysql/mysql.sock', '/usr/local/var/mysql/mysql.sock'] as $sock) {
        $attempts["unix_socket={$sock}"] = "mysql:unix_socket={$sock};dbname={$name};charset={$charset}";
    }

    $errors = [];
    $seen = [];
    foreach ($attempts as $label => $dsn) {
        if (isset($seen[$dsn])) continue;
        $seen[$dsn] = true;
        try {
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_TIMEOUT            => 5,
            ]);
            // هم‌تراز با datetime('now') در D1 — همه timestampها UTC ذخیره/خوانده می‌شوند
            $pdo->exec("SET time_zone = '+00:00'");
            $GLOBALS['SARMAD_DB_MODE'] = $label;
            return $pdo;
        } catch (PDOException $e) {
            $errors[] = "[$label] " . trim(preg_replace('/\s+/', ' ', $e->getMessage()));
            continue;
        }
    }
    throw new RuntimeException("اتصال به MySQL/MariaDB با هیچ‌یک از روش‌ها برقرار نشد:\n" . implode("\n", $errors));
}

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $pdo = connectWith(cfg('db'));
    return $pdo;
}

/** ذخیره اتصال تأییدشده توسط ویزارد نصب (فقط جدول‌های این پروژه پس از آن ساخته می‌شوند). */
function saveDbLocal(array $d): bool {
    $clean = [
        'host'     => trim((string)($d['host'] ?? 'localhost')),
        'port'     => (int)($d['port'] ?? 3306),
        'name'     => trim((string)($d['name'] ?? '')),
        'user'     => trim((string)($d['user'] ?? '')),
        'password' => (string)($d['password'] ?? ''),
    ];
    if (!empty($d['socket'])) $clean['socket'] = trim((string)$d['socket']);
    $code = "<?php\n// ساخته‌شده توسط ویزارد نصب — اتصال تأییدشده دیتابیس این پروژه\nreturn " . var_export($clean, true) . ";\n";
    return @file_put_contents(__DIR__ . '/db-local.php', $code) !== false;
}

/** اجرای کوئری با پارامترهای نام‌دار. */
function q(string $sql, array $params = []): PDOStatement {
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}

function qOne(string $sql, array $params = []): ?array {
    $row = q($sql, $params)->fetch();
    return $row === false ? null : $row;
}

function qAll(string $sql, array $params = []): array {
    return q($sql, $params)->fetchAll();
}

function qScalar(string $sql, array $params = []) {
    $row = q($sql, $params)->fetch(PDO::FETCH_NUM);
    return $row === false ? null : $row[0];
}
