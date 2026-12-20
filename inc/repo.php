<?php
/**
 * لایه دسترسی به داده (MySQL/MariaDB) — معادل دقیق src/lib/repo.js
 * تنها نقطه‌ای که SQL در آن نوشته می‌شود؛ همه نام جدول‌ها با پیشوند اختصاصی پروژه.
 */

require_once __DIR__ . '/db.php';

/** تعریف فیلدهای مجاز هر جدول (یکسان با نسخه Cloudflare). */
function ENTITIES(): array {
    static $map = null;
    if ($map !== null) return $map;
    $map = [
        'skills' => ['table' => 'skills', 'label' => 'مهارت', 'fields' => [
            'category_id' => ['type' => 'int', 'nullable' => true],
            'name'    => ['type' => 'text', 'required' => true, 'label' => 'نام مهارت'],
            'name_en' => ['type' => 'text', 'max' => 80],
            'level'   => ['type' => 'int', 'min' => 0, 'max' => 100, 'def' => 70],
            'icon'    => ['type' => 'text', 'max' => 40],
            'is_active'  => ['type' => 'bool', 'def' => 1],
            'sort_order' => ['type' => 'int', 'def' => 0],
        ]],
        'categories' => ['table' => 'skill_categories', 'label' => 'دسته‌بندی مهارت', 'fields' => [
            'title'    => ['type' => 'text', 'required' => true, 'label' => 'عنوان دسته'],
            'title_en' => ['type' => 'text', 'max' => 80],
            'icon'     => ['type' => 'text', 'max' => 40],
            'sort_order' => ['type' => 'int', 'def' => 0],
            'is_active'  => ['type' => 'bool', 'def' => 1],
        ]],
        'experience' => ['table' => 'experience', 'label' => 'تجربه کاری', 'fields' => [
            'role'        => ['type' => 'text', 'required' => true, 'label' => 'عنوان شغلی'],
            'company'     => ['type' => 'text', 'max' => 160],
            'company_url' => ['type' => 'url'],
            'location'    => ['type' => 'text', 'max' => 120],
            'period'      => ['type' => 'text', 'max' => 80],
            'start_date'  => ['type' => 'text', 'max' => 40],
            'end_date'    => ['type' => 'text', 'max' => 40],
            'description' => ['type' => 'text', 'max' => 3000],
            'highlights'  => ['type' => 'text', 'max' => 3000],
            'tags'        => ['type' => 'text', 'max' => 500],
            'is_current'  => ['type' => 'bool'],
            'is_active'   => ['type' => 'bool', 'def' => 1],
            'sort_order'  => ['type' => 'int', 'def' => 0],
        ]],
        'education' => ['table' => 'education', 'label' => 'تحصیلات', 'fields' => [
            'degree'      => ['type' => 'text', 'required' => true, 'label' => 'مقطع تحصیلی'],
            'field'       => ['type' => 'text', 'max' => 200],
            'school'      => ['type' => 'text', 'max' => 200],
            'location'    => ['type' => 'text', 'max' => 120],
            'period'      => ['type' => 'text', 'max' => 80],
            'start_date'  => ['type' => 'text', 'max' => 40],
            'end_date'    => ['type' => 'text', 'max' => 40],
            'description' => ['type' => 'text', 'max' => 3000],
            'grade'       => ['type' => 'text', 'max' => 120],
            'is_active'   => ['type' => 'bool', 'def' => 1],
            'sort_order'  => ['type' => 'int', 'def' => 0],
        ]],
        'courses' => ['table' => 'courses', 'label' => 'دوره آموزشی', 'fields' => [
            'title'          => ['type' => 'text', 'required' => true, 'label' => 'عنوان دوره'],
            'provider'       => ['type' => 'text', 'max' => 200],
            'year'           => ['type' => 'text', 'max' => 40],
            'credential_url' => ['type' => 'url'],
            'description'    => ['type' => 'text', 'max' => 2000],
            'is_active'      => ['type' => 'bool', 'def' => 1],
            'sort_order'     => ['type' => 'int', 'def' => 0],
        ]],
        'projects' => ['table' => 'projects', 'label' => 'نمونه‌کار', 'fields' => [
            'title'            => ['type' => 'text', 'required' => true, 'label' => 'عنوان پروژه'],
            'slug'             => ['type' => 'text', 'max' => 80],
            'subtitle'         => ['type' => 'text', 'max' => 200],
            'description'      => ['type' => 'text', 'max' => 1200],
            'long_description' => ['type' => 'text', 'max' => 6000],
            'url'              => ['type' => 'url'],
            'repo_url'         => ['type' => 'url'],
            'tech'             => ['type' => 'text', 'max' => 600],
            'features'         => ['type' => 'text', 'max' => 3000],
            'accent'           => ['type' => 'text', 'max' => 24, 'def' => 'cyan'],
            'mockup'           => ['type' => 'text', 'max' => 24, 'def' => 'app'],
            'year'             => ['type' => 'text', 'max' => 20],
            'status'           => ['type' => 'text', 'max' => 20, 'def' => 'live'],
            'is_featured'      => ['type' => 'bool', 'def' => 1],
            'is_active'        => ['type' => 'bool', 'def' => 1],
            'sort_order'       => ['type' => 'int', 'def' => 0],
        ]],
        'social' => ['table' => 'social_links', 'label' => 'لینک اجتماعی', 'fields' => [
            'label' => ['type' => 'text', 'required' => true, 'label' => 'عنوان لینک'],
            'url'   => ['type' => 'url', 'required' => true, 'label' => 'آدرس لینک'],
            'icon'  => ['type' => 'text', 'max' => 30, 'def' => 'link'],
            'is_active'  => ['type' => 'bool', 'def' => 1],
            'sort_order' => ['type' => 'int', 'def' => 0],
        ]],
        'languages' => ['table' => 'languages', 'label' => 'زبان', 'fields' => [
            'name'        => ['type' => 'text', 'required' => true, 'label' => 'نام زبان'],
            'level_label' => ['type' => 'text', 'max' => 80],
            'level'       => ['type' => 'int', 'min' => 0, 'max' => 100, 'def' => 80],
            'is_active'   => ['type' => 'bool', 'def' => 1],
            'sort_order'  => ['type' => 'int', 'def' => 0],
        ]],
    ];
    return $map;
}

function entityDef(string $entity): array {
    $defs = ENTITIES();
    if (!isset($defs[$entity])) throw new RuntimeException("موجودیت نامعتبر: {$entity}");
    return $defs[$entity];
}

function normalizeValue(array $spec, $raw, string $fieldName) {
    switch ($spec['type']) {
        case 'bool':
            return ($raw === true || $raw === 1 || $raw === '1' || $raw === 'true' || $raw === 'on') ? 1 : 0;
        case 'int':
            return clampInt($raw,
                $spec['min'] ?? -2147483648,
                $spec['max'] ?? 2147483648,
                isset($spec['def']) ? (int)$spec['def'] : 0);
        case 'url': {
            $value = cleanText($raw, 500);
            if ($value === '') return '';
            if (!isValidUrl($value)) {
                throw new RuntimeException("آدرس «{$fieldName}» معتبر نیست (با http/https/mailto/tel شروع شود).");
            }
            return $value;
        }
        case 'email': {
            $value = cleanText($raw, 200);
            if ($value !== '' && !isValidEmail($value)) {
                throw new RuntimeException("ایمیل «{$fieldName}» معتبر نیست.");
            }
            return $value;
        }
        default: {
            $value = cleanText($raw, $spec['max'] ?? 5000);
            if (!empty($spec['required']) && $value === '') {
                throw new RuntimeException('فیلد «' . ($spec['label'] ?? $fieldName) . '» الزامی است.');
            }
            return $value;
        }
    }
}

/** نرمال‌سازی ورودی بر اساس تعریف فیلدها (فقط فیلدهای مجاز پذیرفته می‌شوند). */
function buildRow(string $entity, array $data, bool $partial = false): array {
    $def = entityDef($entity);
    $row = [];
    foreach ($def['fields'] as $field => $spec) {
        if (!array_key_exists($field, $data)) {
            if (!$partial && isset($spec['def'])) $row[$field] = $spec['def'];
            continue;
        }
        $row[$field] = normalizeValue($spec, $data[$field], $field);
    }
    if (!$partial) {
        foreach ($def['fields'] as $field => $spec) {
            if (!empty($spec['required']) && empty($row[$field])) {
                throw new RuntimeException('فیلد «' . ($spec['label'] ?? $field) . '» الزامی است.');
            }
        }
        // پر کردن فیلدهای غایب با همان پیش‌فرض‌های اسکیمای D1 (ستون‌های TEXT در MySQL
        // مقدار پیش‌فرض ندارند، پس باید صریحاً نوشته شوند)
        foreach ($def['fields'] as $field => $spec) {
            if (array_key_exists($field, $row)) continue;
            if (!empty($spec['nullable'])) { $row[$field] = null; continue; }
            $row[$field] = match ($spec['type']) { 'bool' => 0, 'int' => 0, default => '' };
        }
    }
    return $row;
}

/** اعمال قاعده‌های خاص هر موجودیت پیش از ذخیره. */
function beforeWrite(string $entity, array $row, ?int $id = null): array {
    if ($entity === 'projects' && (array_key_exists('title', $row) || array_key_exists('slug', $row))) {
        $base = ($row['slug'] ?? '') !== '' ? $row['slug'] : slugify($row['title'] ?? '');
        $slug = slugify($base);
        if ($slug === '') $slug = 'project-' . base_convert((string)intval(microtime(true) * 1000), 10, 36);
        $row['slug'] = $slug;
        $table = t('projects');
        $dupe = qOne('SELECT id FROM ' . $table . ' WHERE slug = :s AND id != :id LIMIT 1',
            ['s' => $slug, 'id' => $id ?? -1]);
        if ($dupe) throw new RuntimeException('آدرس کوتاه (slug) این پروژه تکراری است.');
    }
    return $row;
}

function entityLabel(string $entity): string {
    return entityDef($entity)['label'];
}

/** لیست کامل یک موجودیت. */
function listRows(string $entity, bool $onlyActive = false): array {
    $def = entityDef($entity);
    $table = t($def['table']);
    $where = $onlyActive ? 'WHERE is_active = 1' : '';
    return qAll("SELECT * FROM {$table} {$where} ORDER BY sort_order ASC, id ASC");
}

function getRow(string $entity, int $id): ?array {
    $def = entityDef($entity);
    $table = t($def['table']);
    return qOne("SELECT * FROM {$table} WHERE id = :id", ['id' => $id]);
}

function createRow(string $entity, array $input): array {
    $def = entityDef($entity);
    $row = buildRow($entity, $input);
    if (!isset($row['sort_order']) || (int)$row['sort_order'] === 0) {
        $max = qScalar('SELECT MAX(sort_order) FROM ' . t($def['table']));
        $row['sort_order'] = ((int)($max ?? 0)) + 1;
    }
    $row = beforeWrite($entity, $row);
    $table = t($def['table']);
    $cols = array_keys($row);
    $sql = "INSERT INTO {$table} (" . implode(', ', $cols) . ') VALUES (:' . implode(',:', $cols) . ')';
    q($sql, $row);
    return array_merge(['id' => (int)db()->lastInsertId()], $row);
}

function updateRow(string $entity, int $id, array $input): ?array {
    $def = entityDef($entity);
    $row = buildRow($entity, $input, true);
    if (!$row) throw new RuntimeException('هیچ فیلدی برای به‌روزرسانی ارسال نشد.');
    $row = beforeWrite($entity, $row, $id);
    $table = t($def['table']);
    $sets = [];
    $params = [];
    foreach ($row as $k => $v) {
        $sets[] = "{$k} = :{$k}";
        $params[$k] = $v;
    }
    $params['id'] = $id;
    $st = q("UPDATE {$table} SET " . implode(', ', $sets) . ' WHERE id = :id', $params);
    if (!$st->rowCount()) {
        // rowCount صفر یعنی یا پیدا نشد یا مقادیر تغییری نکردند — مثل D1 فقط «پیدا نشد» واقعی خطا است
        if (!getRow($entity, $id)) throw new RuntimeException('موردی برای ویرایش پیدا نشد.');
    }
    return getRow($entity, $id);
}

function deleteRow(string $entity, int $id): bool {
    $def = entityDef($entity);
    $table = t($def['table']);
    $st = q("DELETE FROM {$table} WHERE id = :id", ['id' => $id]);
    if (!$st->rowCount()) throw new RuntimeException('موردی برای حذف پیدا نشد.');
    return true;
}

function toggleRow(string $entity, int $id): array {
    $def = entityDef($entity);
    $table = t($def['table']);
    $current = qOne("SELECT is_active FROM {$table} WHERE id = :id", ['id' => $id]);
    if (!$current) throw new RuntimeException('موردی پیدا نشد.');
    $next = ((int)$current['is_active']) ? 0 : 1;
    q("UPDATE {$table} SET is_active = :v WHERE id = :id", ['v' => $next, 'id' => $id]);
    return ['is_active' => $next];
}

/** جابه‌جایی یک مورد با همسایه‌اش (یکسان با moveEntity در JS: تعویض در لیست). */
function moveRow(string $entity, int $id, string $direction): array {
    $rows = qAll('SELECT id FROM ' . t(entityDef($entity)['table']) . ' ORDER BY sort_order ASC, id ASC');
    $index = -1;
    foreach ($rows as $i => $r) {
        if ((int)$r['id'] === $id) { $index = $i; break; }
    }
    if ($index === -1) throw new RuntimeException('موردی پیدا نشد.');
    $target = $direction === 'up' ? $index - 1 : $index + 1;
    if ($target < 0 || $target >= count($rows)) return ['moved' => false];
    $swapped = $rows;
    $tmp = $swapped[$index];
    $swapped[$index] = $swapped[$target];
    $swapped[$target] = $tmp;
    reorderRows($entity, array_map(fn($r) => $r['id'], $swapped));
    return ['moved' => true];
}

/** جابه‌جایی ترتیب با آرایه‌ای از idها (ترتیب جدید = ترتیب آرایه). */
function reorderRows(string $entity, $ids): array {
    $def = entityDef($entity);
    $table = t($def['table']);
    $list = [];
    if (is_array($ids)) {
        foreach ($ids as $n) {
            if (preg_match('/^-?\d+$/', trim((string)$n))) $list[] = (int)$n;
        }
    }
    if (!$list) throw new RuntimeException('ترتیب جدید ارسال نشد.');
    foreach ($list as $index => $id) {
        q("UPDATE {$table} SET sort_order = :so WHERE id = :id", ['so' => $index + 1, 'id' => $id]);
    }
    return ['count' => count($list)];
}

// ------------------------------------------------------------- تنظیمات سایت

function DEFAULT_SETTINGS(): array {
    return [
        'site_title'       => 'SARMAD | توسعه‌دهنده فول‌استک',
        'site_description' => 'پورتفولیوی رسمی SARMAD — طراحی و توسعه سامانه‌های وب.',
        'keywords'         => 'SARMAD, توسعه وب, پورتفولیو',
        'author'           => 'Sarmad Fallahzadeh',
        'og_image'         => '',
        'locale'           => 'fa_IR',
        'hero_kicker'      => 'PORTFOLIO',
        'hero_subline'     => 'Full-Stack Developer',
        'footer_note'      => '',
        'contact_note'     => '',
        'resume_url'       => '',
    ];
}

function SETTINGS_FIELDS(): array {
    return array_keys(DEFAULT_SETTINGS());
}

function getSettings(): array {
    $rows = qAll('SELECT skey, svalue FROM ' . t('settings'));
    $settings = DEFAULT_SETTINGS();
    foreach ($rows as $r) {
        if (array_key_exists($r['skey'], $settings) || in_array($r['skey'], ['admin_password', 'updated_at'], true)) {
            $settings[$r['skey']] = (string)$r['svalue'];
        }
    }
    $defaults = DEFAULT_SETTINGS();
    foreach (SETTINGS_FIELDS() as $key) {
        if (!array_key_exists($key, $settings) || $settings[$key] === null) $settings[$key] = $defaults[$key];
    }
    return $settings;
}

function saveSettings(array $input): array {
    $table = t('settings');
    $fields = array_values(array_filter(SETTINGS_FIELDS(), fn($k) => array_key_exists($k, $input)));
    if (!$fields) throw new RuntimeException('هیچ تنظیمی برای ذخیره ارسال نشد.');
    foreach ($fields as $key) {
        $value = cleanText($input[$key], 2000);
        q("INSERT INTO {$table} (skey, svalue) VALUES (:k, :v)
           ON DUPLICATE KEY UPDATE svalue = :v2, updated_at = UTC_TIMESTAMP()",
            ['k' => $key, 'v' => $value, 'v2' => $value]);
    }
    return getSettings();
}

// ----------------------------------------------------------------- پروفایل

const PROFILE_MAX = [
    'full_name' => 120, 'brand' => 40, 'role' => 160, 'tagline' => 300, 'bio' => 4000,
    'location' => 120, 'availability' => 120, 'email' => 200, 'phone' => 60,
    'resume_url' => 500, 'photo_url' => 500,
];

function getProfile(): array {
    $row = qOne('SELECT * FROM ' . t('profile') . ' WHERE id = 1');
    if ($row) return $row;
    // در MySQL ستون‌های TEXT مقدار پیش‌فرض ندارند → ردیف کامل با پیش‌فرض‌های اسکیمای D1
    q('INSERT INTO ' . t('profile') . '
       (id, full_name, brand, role, tagline, bio, location, availability, email, phone, resume_url, photo_url, years_active, stats)
       VALUES (1, \'\', \'SARMAD\', \'\', \'\', \'\', \'\', \'\', \'\', \'\', \'\', \'\', 0, \'[]\')');
    return qOne('SELECT * FROM ' . t('profile') . ' WHERE id = 1');
}

function saveProfile(array $input): array {
    $row = [];
    foreach (PROFILE_MAX as $field => $max) {
        if (!array_key_exists($field, $input)) continue;
        if (in_array($field, ['resume_url', 'photo_url'], true)) {
            $value = cleanText($input[$field], 500);
            if ($value !== '' && !isValidUrl($value)) throw new RuntimeException("آدرس «{$field}» معتبر نیست.");
            $row[$field] = $value;
        } elseif ($field === 'email') {
            $row[$field] = cleanText($input[$field], 200);
            if ($row[$field] !== '' && !isValidEmail($row[$field])) throw new RuntimeException('ایمیل معتبر نیست.');
        } else {
            $row[$field] = cleanText($input[$field], $max);
        }
    }
    if (array_key_exists('years_active', $input)) $row['years_active'] = clampInt($input['years_active'], 0, 80, 0);
    if (array_key_exists('stats', $input)) {
        $stats = $input['stats'];
        if (is_string($stats)) {
            $decoded = json_decode($stats, true);
            if (!is_array($decoded)) throw new RuntimeException('فرمت آمار (stats) معتبر نیست.');
            $stats = $decoded;
        }
        if (!is_array($stats)) throw new RuntimeException('آمار باید آرایه باشد.');
        $clean = [];
        foreach (array_slice($stats, 0, 8) as $item) {
            if (!is_array($item)) $item = [];
            $clean[] = [
                'label' => cleanText($item['label'] ?? '', 60),
                'value' => clampInt($item['value'] ?? 0, 0, 99999, 0),
                'suffix' => cleanText($item['suffix'] ?? '', 6),
            ];
        }
        $row['stats'] = json_encode($clean, JSON_UNESCAPED_UNICODE);
    }
    $keys = array_keys($row);
    if (!$keys) throw new RuntimeException('هیچ فیلدی برای به‌روزرسانی ارسال نشد.');
    $table = t('profile');
    $sets = [];
    $params = [];
    foreach ($keys as $k) {
        $sets[] = "{$k} = :{$k}";
        $params[$k] = $row[$k];
    }
    q("UPDATE {$table} SET " . implode(', ', $sets) . ', updated_at = UTC_TIMESTAMP() WHERE id = 1', $params);
    return getProfile();
}

/** آمار پروفایل به‌صورت آرایه. */
function profileStats(array $profile): array {
    $stats = json_decode((string)($profile['stats'] ?? '[]'), true);
    if (!is_array($stats)) return [];
    return $stats;
}

// ------------------------------------------------------------- پیام‌های تماس

function listMessages(int $limit = 100, bool $unreadOnly = false): array {
    $table = t('messages');
    $where = $unreadOnly ? 'WHERE is_read = 0' : '';
    $limit = clampInt($limit, 1, 500, 100);
    return qAll("SELECT * FROM {$table} {$where} ORDER BY created_at DESC, id DESC LIMIT {$limit}");
}

function createMessage(array $data): int {
    $table = t('messages');
    q("INSERT INTO {$table} (name, email, subject, body, ip, user_agent)
       VALUES (:name, :email, :subject, :body, :ip, :ua)", [
        'name'    => cleanText($data['name'] ?? '', 120),
        'email'   => cleanText($data['email'] ?? '', 200),
        'subject' => cleanText($data['subject'] ?? '', 200),
        'body'    => cleanText($data['body'] ?? '', 5000),
        'ip'      => cleanText($data['ip'] ?? '', 60),
        'ua'      => cleanText($data['ua'] ?? '', 300),
    ]);
    return (int)db()->lastInsertId();
}

function markMessageRead(int $id, bool $isRead = true): bool {
    q('UPDATE ' . t('messages') . ' SET is_read = :r WHERE id = :id', ['r' => $isRead ? 1 : 0, 'id' => $id]);
    return true;
}

function deleteMessage(int $id): bool {
    $st = q('DELETE FROM ' . t('messages') . ' WHERE id = :id', ['id' => $id]);
    if (!$st->rowCount()) throw new RuntimeException('پیامی پیدا نشد.');
    return true;
}

function messageStats(): array {
    $table = t('messages');
    return [
        'total'  => (int)qScalar("SELECT COUNT(*) FROM {$table}"),
        'unread' => (int)qScalar("SELECT COUNT(*) FROM {$table} WHERE is_read = 0"),
    ];
}

