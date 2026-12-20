<?php
/**
 * ویوهای پنل مدیریت — معادل دقیق src/views/admin.js
 */

require_once __DIR__ . '/util.php';

function adminShell(string $title, string $body, string $bodyClass = '', bool $includeApp = true): string {
    $v = assetVersion(file_get_contents(dirname(__DIR__) . '/assets/admin.css'));
    $vj = assetVersion(file_get_contents(dirname(__DIR__) . '/assets/admin.js'));
    return '<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#05080f">
<meta name="robots" content="noindex, nofollow">
<title>' . esc($title) . '</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;700;800&family=Space+Grotesk:wght@500;700&display=swap">
<link rel="stylesheet" href="/assets/admin.css?v=' . $v . '">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
</head>
<body class="' . esc($bodyClass) . '">
' . $body . '
' . ($includeApp ? '<script src="/assets/admin.js?v=' . $vj . '" defer></script>' : '') . '
</body>
</html>';
}

function brandMark(): string {
    return '<a class="auth__brand" href="/" aria-label="SARMAD">
    <span class="auth__logo" aria-hidden="true">
      <svg viewBox="0 0 40 40" width="30" height="30"><defs><linearGradient id="ag" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#7ef0ff"/><stop offset="100%" stop-color="#7b5cff"/></linearGradient></defs><path d="M20 2.5 34.5 11v18L20 37.5 5.5 29V11L20 2.5Z" fill="none" stroke="url(#ag)" stroke-width="1.6"/><text x="20" y="24.5" text-anchor="middle" font-family="Space Grotesk, sans-serif" font-size="12" font-weight="700" fill="url(#ag)">S</text></svg>
    </span>
    <span class="auth__word">SARMAD</span>
  </a>';
}

function renderLoginPage(string $error = '', string $notice = '', int $lockedFor = 0, bool $showSetup = false): string {
    $body = '
<main class="auth">
  <div class="auth__bg" aria-hidden="true"><span></span><span></span></div>
  <div class="auth__card">
    ' . brandMark() . '
    <h1 class="auth__title">پنل مدیریت</h1>
    <p class="auth__text">برای مدیریت محتوا وارد شوید.</p>
    ' . ($error !== '' ? '<p class="alert alert--error" role="alert">' . esc($error) . '</p>' : '') . '
    ' . ($notice !== '' ? '<p class="alert alert--ok" role="status">' . esc($notice) . '</p>' : '') . '
    ' . ($lockedFor ? '<p class="alert alert--warn" role="alert">به دلیل تلاش‌های ناموفق زیاد، ورود موقتاً مسدود است. حدود ' . esc((string)$lockedFor) . ' ثانیه دیگر دوباره تلاش کنید.</p>' : '') . '
    <form class="auth__form" method="post" action="/sarmad/login" autocomplete="on">
      <label class="afield">
        <span>رمز عبور</span>
        <input type="password" name="password" required minlength="6" autocomplete="current-password" placeholder="••••••••" dir="ltr">
      </label>
      <button class="abtn abtn--primary" type="submit" ' . ($lockedFor ? 'disabled' : '') . '>ورود به پنل</button>
    </form>
    ' . ($showSetup ? '<a class="auth__back" href="/sarmad/setup">ثبت رمز جدید (بازیابی)</a>' : '') . '
    <a class="auth__back" href="/">بازگشت به وب‌سایت</a>
  </div>
</main>';
    return adminShell('ورود | پنل مدیریت SARMAD', $body, 'is-auth', false);
}

function renderSetupPage(string $error = '', string $notice = ''): string {
    $body = '
<main class="auth">
  <div class="auth__bg" aria-hidden="true"><span></span><span></span></div>
  <div class="auth__card">
    ' . brandMark() . '
    <h1 class="auth__title">راه‌اندازی رمز مدیریت</h1>
    <p class="auth__text">یک رمز قوی انتخاب کنید (حداقل ۸ کاراکتر، ترکیب حرف و عدد). رمز فقط به‌صورت هش ذخیره می‌شود.</p>
    ' . ($error !== '' ? '<p class="alert alert--error" role="alert">' . esc($error) . '</p>' : '') . '
    ' . ($notice !== '' ? '<p class="alert alert--ok" role="status">' . esc($notice) . '</p>' : '') . '
    <form class="auth__form" method="post" action="/sarmad/setup" autocomplete="off">
      <label class="afield">
        <span>رمز عبور</span>
        <input type="password" name="password" required minlength="8" placeholder="حداقل ۸ کاراکتر" dir="ltr">
      </label>
      <label class="afield">
        <span>تکرار رمز عبور</span>
        <input type="password" name="password2" required minlength="8" placeholder="تکرار رمز" dir="ltr">
      </label>
      <button class="abtn abtn--primary" type="submit">ساخت رمز و ورود</button>
    </form>
    <a class="auth__back" href="/">بازگشت به وب‌سایت</a>
  </div>
</main>';
    return adminShell('راه‌اندازی | پنل مدیریت SARMAD', $body, 'is-auth', false);
}

function renderAdminApp(string $email = ''): string {
    $body = '
<div class="app">
  <aside class="sidebar" id="sidebar">
    <div class="sidebar__head">
      ' . brandMark() . '
    </div>
    <nav class="sidebar__nav" id="sidebarNav" aria-label="بخش‌های پنل">
      <button class="snav is-active" type="button" data-view="dashboard"><span class="snav__ico" data-ico="dashboard"></span><span>داشبورد</span></button>
      <button class="snav" type="button" data-view="profile"><span class="snav__ico" data-ico="user"></span><span>پروفایل</span></button>
      <button class="snav" type="button" data-view="projects"><span class="snav__ico" data-ico="folder"></span><span>نمونه‌کارها</span></button>
      <button class="snav" type="button" data-view="languages"><span class="snav__ico" data-ico="globe"></span><span>زبان‌ها</span></button>
      <button class="snav" type="button" data-view="social"><span class="snav__ico" data-ico="link"></span><span>شبکه‌های اجتماعی</span></button>
      <button class="snav" type="button" data-view="messages"><span class="snav__ico" data-ico="mail"></span><span>پیام‌ها</span><span class="snav__badge" id="msgBadge" hidden>۰</span></button>
      <button class="snav" type="button" data-view="settings"><span class="snav__ico" data-ico="settings"></span><span>تنظیمات سایت</span></button>
    </nav>
    <div class="sidebar__foot">
      <a class="snav" href="/" target="_blank" rel="noopener"><span class="snav__ico" data-ico="external"></span><span>مشاهده سایت</span></a>
      <a class="snav snav--danger" href="/sarmad/logout"><span class="snav__ico" data-ico="logout"></span><span>خروج</span></a>
    </div>
  </aside>
  <div class="main">
    <header class="topbar">
      <button class="icon-btn" id="sidebarToggle" type="button" aria-label="باز و بسته کردن منو" aria-expanded="false"><span></span><span></span><span></span></button>
      <div class="topbar__title">
        <h1 id="viewTitle">داشبورد</h1>
        <p id="viewHint">خلاصه وضعیت محتوای سایت</p>
      </div>
      <div class="topbar__meta">
        <span class="topbar__user" dir="ltr">' . esc($email) . '</span>
      </div>
    </header>
    <div class="views" id="views" aria-live="polite"></div>
  </div>
  <div class="scrim" id="sidebarScrim" hidden></div>
</div>
<div class="modal" id="modal" hidden role="dialog" aria-modal="true" aria-labelledby="modalTitle">
  <div class="modal__scrim" data-modal-close></div>
  <div class="modal__panel">
    <header class="modal__head">
      <h2 id="modalTitle">ویرایش</h2>
      <button class="icon-btn icon-btn--sm" type="button" data-modal-close aria-label="بستن">✕</button>
    </header>
    <form id="modalForm" class="modal__form" novalidate></form>
    <footer class="modal__foot">
      <button class="abtn abtn--ghost" type="button" data-modal-close>انصراف</button>
      <button class="abtn abtn--primary" type="button" id="modalSave">ذخیره</button>
    </footer>
  </div>
</div>
<div class="confirm" id="confirm" hidden role="alertdialog" aria-modal="true" aria-labelledby="confirmText">
  <div class="modal__scrim" data-confirm-close></div>
  <div class="confirm__panel">
    <p id="confirmText">آیا مطمئن هستید؟</p>
    <div class="confirm__actions">
      <button class="abtn abtn--ghost" type="button" data-confirm-close>انصراف</button>
      <button class="abtn abtn--danger" type="button" id="confirmYes">حذف</button>
    </div>
  </div>
</div>
<div class="toasts" id="toasts" aria-live="polite"></div>';
    return adminShell('پنل مدیریت | SARMAD', $body, 'is-admin');
}
