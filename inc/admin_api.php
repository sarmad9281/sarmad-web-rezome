<?php
/**
 * پنل مدیریت — مسیریابی، احراز هویت و API های CRUD
 * معادل دقیق src/api/sarmad.js — مسیر رسمی پنل: /sarmad
 */

require_once __DIR__ . '/respond.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/content.php';
require_once __DIR__ . '/adminviews.php';

const ADMIN_ENTITIES = ['projects', 'skills', 'categories', 'experience', 'education', 'courses', 'languages', 'social'];

function wantsJson(string $path): bool {
    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
    return str_contains($accept, 'application/json') || str_starts_with($path, '/sarmad/api/');
}

function adminUnauthorized(string $path): void {
    if (wantsJson($path)) sendJsonError('برای این کار باید وارد پنل شوید.', 401);
    sendRedirect('/sarmad/login');
}

/** اعتبارسنجی Origin برای درخواست‌های تغییردهنده (لایه دوم کنار SameSite=Strict). */
function originAllowed(): bool {
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if ($origin === '') return true; // درخواست‌های هم‌مبدأ معمولاً origin ندارند
    $host = $_SERVER['HTTP_HOST'] ?? '';
    $parts = parse_url($origin);
    $originHost = $parts['host'] ?? null;
    if ($originHost === null) return false;
    // مثل new URL(origin).host در JS — پورت غیرپیش‌فرض بخشی از host است
    if (isset($parts['port'])) $originHost .= ':' . $parts['port'];
    return strcasecmp($host, $originHost) === 0;
}

function handleAdmin(string $path): void {
    $path = rtrim($path, '/') ?: '/sarmad';
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    /* --------------------------------------------------------------- SETUP */
    if ($path === '/sarmad/setup') {
        $setupState = adminPasswordState();
        if ($setupState === 'ok') sendRedirect('/sarmad/login');
        if ($method === 'GET') {
            sendHtml(renderSetupPage('',
                $setupState === 'unusable'
                    ? 'رمز قبلی با تنظیماتی ناسازگار با این سرور ذخیره شده است. با ثبت رمز جدید، جایگزین امن آن می‌شود.'
                    : ''
            ));
        }
        if ($method === 'POST') {
            if (loginBlocked(clientIp())) {
                sendHtml(renderSetupPage('تعداد تلاش‌ها زیاد است. کمی صبر کنید.'), 429);
            }
            $password = (string)($_POST['password'] ?? '');
            $password2 = (string)($_POST['password2'] ?? '');
            if ($password !== $password2) {
                registerFailedLogin(clientIp());
                sendHtml(renderSetupPage('رمز و تکرار آن یکسان نیستند.'), 422);
            }
            try {
                setAdminPassword($password, true);
            } catch (Throwable $err) {
                sendHtml(renderSetupPage($err->getMessage()), 422);
            }
            $token = createSessionToken();
            sendRedirect('/sarmad', 302, ['Set-Cookie' => sessionCookie($token)]);
        }
        sendJsonError('روش پشتیبانی‌نشده.', 405);
    }

    /* --------------------------------------------------------------- LOGIN */
    if ($path === '/sarmad/login') {
        $loginState = adminPasswordState();
        if ($loginState === 'missing') sendRedirect('/sarmad/setup');
        if (currentAdmin()) sendRedirect('/sarmad');
        if ($method === 'GET') {
            $ip = clientIp();
            sendHtml(renderLoginPage(
                '',
                $loginState === 'unusable'
                    ? 'رمز ذخیره‌شده با تنظیمات فعلی سرور قابل بررسی نیست؛ لطفاً یک رمز جدید ثبت کنید.'
                    : '',
                loginBlocked($ip) ? loginSecondsLeft($ip) : 0,
                $loginState === 'unusable'
            ));
        }
        if ($method === 'POST') {
            $ip = clientIp();
            // هش ناسازگار: بدون شمارش تلاش و بدون بررسی رمز، مستقیم به بازیابی راهنمایی می‌کنیم
            if ($loginState === 'unusable') {
                sendHtml(renderLoginPage('برای ورود، ابتدا یک رمز جدید ثبت کنید.', '', 0, true), 401);
            }
            if (loginBlocked($ip)) {
                sendHtml(renderLoginPage('تعداد تلاش‌های ناموفق زیاد است.', '', loginSecondsLeft($ip)), 429);
            }
            $password = (string)($_POST['password'] ?? '');
            $ok = checkAdminPassword($password);
            if (!$ok) {
                $tries = registerFailedLogin($ip);
                sendHtml(renderLoginPage("رمز عبور اشتباه است. ({$tries} تلاش ناموفق)"), 401);
            }
            resetFailedLogin($ip);
            // تازه‌سازی شفاف هش‌های قدیمی‌تر (تکرار کمتر) بدون ابطال نشست
            if (needsRehash(getSettingValue('admin_password'))) rehashAdminPassword($password);
            $token = createSessionToken();
            $next = $_GET['next'] ?? '';
            $safeNext = ($next !== '' && str_starts_with($next, '/sarmad') && !str_starts_with($next, '//')) ? $next : '/sarmad';
            sendRedirect($safeNext, 302, ['Set-Cookie' => sessionCookie($token)]);
        }
        sendJsonError('روش پشتیبانی‌نشده.', 405);
    }

    /* -------------------------------------------------------------- LOGOUT */
    if ($path === '/sarmad/logout') {
        sendRedirect('/sarmad/login', 302, ['Set-Cookie' => clearSessionCookie()]);
    }

    /* ----------------------------------------------------------- ADMIN APP */
    $admin = currentAdmin();
    if (!$admin) adminUnauthorized($path);

    if ($path === '/sarmad') {
        $settings = getSettings();
        sendHtml(renderAdminApp(($settings['ADMIN_EMAIL'] ?? '') ?: (string)(cfg('admin_email') ?? 'admin')),
            200, ['Cache-Control' => 'no-store']);
    }

    /* ----------------------------------------------------------- ADMIN API */
    if (!str_starts_with($path, '/sarmad/api/')) {
        if (wantsJson($path)) sendJsonError('مسیر پیدا نشد.', 404);
        sendRedirect('/sarmad');
    }

    if ($method !== 'GET' && !originAllowed()) {
        sendJsonError('درخواست از مبدأ نامعتبر ارسال شده است.', 403);
    }

    $route = array_values(array_filter(explode('/', substr($path, strlen('/sarmad/api/'))), fn($s) => $s !== ''));
    $resource = $route[0] ?? '';
    $idRaw = $route[1] ?? null;
    $action = $route[2] ?? null;
    // مسیرهایی مثل /projects/reorder شناسه ندارند؛ seg دوم در این حالت «اکشن» است.
    if ($idRaw !== null && !preg_match('/^\d+$/', $idRaw)) {
        $action = $idRaw;
        $idRaw = null;
    }
    $id = $idRaw !== null ? (int)$idRaw : null;

    try {
        /* ------------------------------------------------------ داشبورد */
        if ($resource === 'dashboard' && $method === 'GET') {
            $counts = loadDashboard();
            $stats = messageStats();
            sendJson(array_merge(['ok' => true], $counts, ['messages' => $stats['total'], 'unread' => $stats['unread']]));
        }

        /* ------------------------------------------------------ پروفایل */
        if ($resource === 'profile') {
            if ($method === 'GET') {
                sendJson(['ok' => true, 'profile' => getProfile(), 'settings' => getSettings()]);
            }
            if ($method === 'PUT') {
                sendJson(['ok' => true, 'profile' => saveProfile(readJsonBody())]);
            }
            sendJsonError('روش پشتیبانی‌نشده.', 405);
        }

        /* ------------------------------------------------------- تنظیمات */
        if ($resource === 'settings') {
            if ($method === 'GET') {
                sendJson(['ok' => true, 'settings' => getSettings(), 'profile' => getProfile()]);
            }
            if ($method === 'PUT') {
                $body = readJsonBody();
                $settings = saveSettings($body);
                if (array_key_exists('resume_url', $body)) saveProfile(['resume_url' => $body['resume_url']]);
                sendJson(['ok' => true, 'settings' => $settings]);
            }
            sendJsonError('روش پشتیبانی‌نشده.', 405);
        }

        /* --------------------------------------------------- تغییر رمز */
        if ($resource === 'password' && $method === 'PUT') {
            $body = readJsonBody();
            if (!checkAdminPassword((string)($body['current_password'] ?? ''))) {
                sendJsonError('رمز فعلی درست نیست.', 403);
            }
            setAdminPassword((string)($body['new_password'] ?? ''), true);
            sendJson(['ok' => true, 'message' => 'رمز عبور تغییر کرد.']);
        }

        /* ------------------------------------------------------- پیام‌ها */
        if ($resource === 'messages') {
            if ($method === 'GET' && !$id) {
                $items = listMessages(200);
                $stats = messageStats();
                sendJson(array_merge(['ok' => true, 'items' => $items], $stats));
            }
            if ($id && $action === 'read' && $method === 'POST') {
                markMessageRead($id, true);
                sendJson(['ok' => true]);
            }
            if ($id && $action === 'unread' && $method === 'POST') {
                markMessageRead($id, false);
                sendJson(['ok' => true]);
            }
            if ($id && $method === 'DELETE') {
                deleteMessage($id);
                sendJson(['ok' => true]);
            }
            sendJsonError('روش پشتیبانی‌نشده.', 405);
        }

        /* ---------------------------------------------------- موجودیت‌ها */
        if (in_array($resource, ADMIN_ENTITIES, true)) {
            if ($method === 'GET' && !$id) {
                sendJson(['ok' => true, 'items' => listRows($resource)]);
            }
            if ($method === 'GET' && $id) {
                $item = getRow($resource, $id);
                if (!$item) sendJsonError('مورد پیدا نشد.', 404);
                sendJson(['ok' => true, 'item' => $item]);
            }
            if ($method === 'POST' && $action === 'reorder') {
                $body = readJsonBody();
                $result = reorderRows($resource, $body['ids'] ?? []);
                sendJson(array_merge(['ok' => true], $result));
            }
            if ($method === 'POST' && !$id) {
                $item = createRow($resource, readJsonBody());
                sendJson(['ok' => true, 'item' => $item], 201);
            }
            if ($method === 'PUT' && $id) {
                sendJson(['ok' => true, 'item' => updateRow($resource, $id, readJsonBody())]);
            }
            if ($method === 'DELETE' && $id) {
                deleteRow($resource, $id);
                sendJson(['ok' => true]);
            }
            if ($method === 'POST' && $id && $action === 'toggle') {
                $result = toggleRow($resource, $id);
                sendJson(array_merge(['ok' => true], $result));
            }
            if ($method === 'POST' && $id && ($action === 'up' || $action === 'down')) {
                $result = moveRow($resource, $id, $action);
                sendJson(array_merge(['ok' => true], $result));
            }
            sendJsonError('روش پشتیبانی‌نشده.', 405);
        }

        sendJsonError('مسیر API پیدا نشد.', 404);
    } catch (Throwable $err) {
        $message = $err->getMessage() ?: 'خطای نامشخص';
        $status = preg_match('/الزامی|معتبر|تکراری|پیدا نشد|ارسال نشد/u', $message) ? 400 : 500;
        sendJsonError($message, $status);
    }
}
