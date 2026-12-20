<?php
/**
 * صفحه اصلی سایت — معادل دقیق src/views/pages.js
 */

require_once __DIR__ . '/icons.php';
require_once __DIR__ . '/mockups.php';
require_once __DIR__ . '/layout.php';

function sectionHead(array $a): string {
    $index = str_pad((string)$a['index'], 2, '0', STR_PAD_LEFT);
    $en = $a['en'] ?? '';
    $text = $a['text'] ?? '';
    return '
  <header class="sec-head reveal">
    <div class="sec-head__top">
      <span class="sec-head__index">' . fa($index) . '</span>
      <span class="sec-head__line" aria-hidden="true"></span>
      <span class="sec-head__kicker">' . esc($a['kicker']) . '</span>
    </div>
    <h2 class="sec-head__title">' . esc($a['title']) . ($en !== '' ? ' <span class="sec-head__en" aria-hidden="true">' . esc($en) . '</span>' : '') . '</h2>
    ' . ($text !== '' ? '<p class="sec-head__text">' . esc($text) . '</p>' : '') . '
  </header>';
}

function pageHeader(array $profile): string {
    $nav = [
        ['id' => 'services', 'label' => 'خدمات'],
        ['id' => 'about', 'label' => 'درباره من'],
        ['id' => 'projects', 'label' => 'نمونه‌کارها'],
        ['id' => 'contact', 'label' => 'تماس'],
    ];
    $links = implode('', array_map(
        fn($item) => '<a class="site-nav__link" href="#' . $item['id'] . '" data-nav="' . $item['id'] . '">' . esc($item['label']) . '</a>',
        $nav
    ));
    return '
<header class="site-header" id="siteHeader">
  <div class="container site-header__inner">
    <a class="brand" href="#top" aria-label="' . esc(($profile['brand'] ?? '') ?: 'SARMAD') . ' — خانه">
      <span class="brand__glyph" aria-hidden="true">
        <svg viewBox="0 0 40 40" width="34" height="34" aria-hidden="true">
          <defs><linearGradient id="brandG" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#7ef0ff"/><stop offset="100%" stop-color="#7b5cff"/></linearGradient></defs>
          <path d="M20 2.5 34.5 11v18L20 37.5 5.5 29V11L20 2.5Z" fill="none" stroke="url(#brandG)" stroke-width="1.6"/>
          <path d="M20 9.5 28.5 14.5v11L20 30.5 11.5 25.5v-11L20 9.5Z" fill="none" stroke="url(#brandG)" stroke-width="1" opacity=".55"/>
          <text x="20" y="24.5" text-anchor="middle" font-family="Space Grotesk, sans-serif" font-size="12" font-weight="700" fill="url(#brandG)">S</text>
        </svg>
      </span>
      <span class="brand__text">' . esc(($profile['brand'] ?? '') ?: 'SARMAD') . '</span>
    </a>
    <nav class="site-nav" id="siteNav" aria-label="ناوبری اصلی">
      ' . $links . '
      <a class="btn btn--ghost site-nav__cta" href="#contact">شروع همکاری</a>
    </nav>
    <div class="site-header__actions">
      <a class="btn btn--primary btn--sm header-cta" href="#projects">نمونه‌کارها</a>
      <button class="nav-toggle" id="navToggle" type="button" aria-expanded="false" aria-controls="siteNav" aria-label="باز و بسته کردن منو">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>
<div class="nav-scrim" id="navScrim" hidden></div>';
}

/**
 * Wordmark برند — در سند RTL باید صراحتاً LTR باشد، وگرنه ترتیب حروف
 * توسط الگوریتم دوطرفه‌نویسی برعکس می‌شود (SARMAD → DAMRAS).
 */
function wordmark($brand): string {
    $name = (string)(($brand ?? '') ?: 'SARMAD');
    $letters = preg_split('//u', $name, -1, PREG_SPLIT_NO_EMPTY);
    $chars = '';
    foreach ($letters as $i => $letter) {
        $chars .= '
        <span class="wordmark__char" data-char="' . esc($letter) . '" style="--i:' . $i . '">
          <span class="wordmark__outline">' . esc($letter) . '</span>
          <span class="wordmark__face">' . esc($letter) . '</span>
          <span class="wordmark__glare">' . esc($letter) . '</span>
        </span>';
    }
    return '
  <div class="wordmark" lang="en" dir="ltr" aria-label="' . esc($name) . '">
    <span class="wordmark__tilt" id="wordTilt" aria-hidden="true">' . $chars . '
    </span>
  </div>';
}

function hero(array $content): string {
    $profile = $content['profile'];
    $settings = $content['settings'];
    $cta = '<a class="btn btn--primary btn--lg" href="#contact">' . icon('send', 18) . '<span>درباره پروژه‌تان صحبت کنیم</span></a>';
    $cta .= '<a class="btn btn--ghost btn--lg" href="#projects">' . icon('folder', 18) . '<span>دیدن نمونه‌کارها</span></a>';

    return '
<section class="hero" id="top" data-section="top">
  <div class="hero__bg" aria-hidden="true">
    <canvas class="hero__particles" id="heroParticles"></canvas>
    <div class="hero__beam"></div>
    <div class="hero__rings" aria-hidden="true"><span></span><span></span><span></span></div>
  </div>
  <div class="container hero__inner">
    <div class="hero__content">
      <p class="hero__kicker reveal-line">
        <span class="hero__kicker-dot" aria-hidden="true"></span>
        <span class="lat">' . esc(($settings['hero_kicker'] ?? '') ?: 'PORTFOLIO') . '</span>
        <span class="hero__kicker-sep" aria-hidden="true"></span>
        <span class="lat">' . esc(($settings['hero_subline'] ?? '') ?: 'Web Designer & Developer') . '</span>
      </p>
      ' . wordmark($profile['brand'] ?? '') . '
      <h1 class="hero__role hero__headline reveal-line">طراحی سایت برای ایده‌ها و کسب‌وکارها</h1>
      <p class="hero__lead reveal-line">از معرفی خدمات تا فروش آنلاین و نوبت‌دهی؛ با هم سایتی می‌سازیم که برای کسب‌وکار شما کار کند.</p>
      <div class="hero__cta reveal-line">' . $cta . '</div>
      <p class="hero__availability reveal-line"><span aria-hidden="true"></span> همکاری آنلاین با مشتریان سراسر ایران</p>
    </div>
    <div class="hero__visual" aria-hidden="true">
      <div class="hero-orb" id="heroOrb">
        <span class="hero-orb__halo"></span>
        <div class="hero-orb__stage">
          <span class="hero-orb__ring hero-orb__ring--1"></span>
          <span class="hero-orb__ring hero-orb__ring--2"></span>
          <span class="hero-orb__ring hero-orb__ring--3"></span>
          <span class="hero-orb__ring hero-orb__ring--4"></span>
          <span class="hero-orb__dot hero-orb__dot--1"></span>
          <span class="hero-orb__dot hero-orb__dot--2"></span>
          <span class="hero-orb__dot hero-orb__dot--3"></span>
        </div>
        <span class="hero-orb__core"></span>
      </div>
    </div>
    <a class="hero__scroll" href="#services" aria-label="رفتن به بخش خدمات">
      <span class="hero__scroll-text">اسکرول</span>
      <span class="hero__scroll-line" aria-hidden="true"></span>
    </a>
  </div>
</section>';
}

/** خدمات به‌صورت محتوای عمومی، بدون ادعای قیمت یا نتیجه تضمینی. */
function services(): string {
    $items = [
        ['01', 'سایت شرکتی و خدماتی', 'معرفی حرفه‌ای کسب‌وکار، خدمات و راه‌های ارتباط با مشتریان.'],
        ['02', 'فروشگاه اینترنتی', 'نمایش محصولات و ایجاد یک مسیر روشن برای سفارش و فروش آنلاین.'],
        ['03', 'رزرو و نوبت‌دهی', 'راهکارهای آنلاین برای معرفی خدمات و مدیریت درخواست‌های نوبت.'],
        ['04', 'سایت شخصی و نمونه‌کار', 'فضایی اختصاصی برای معرفی شما، توانمندی‌ها و پروژه‌هایتان.'],
    ];
    $cards = '';
    foreach ($items as [$number, $title, $description]) {
        $cards .= '<article class="service-card reveal"><div class="service-card__top"><span class="service-card__number">' . esc($number) . '</span><span class="service-card__arrow" aria-hidden="true">↗</span></div><h3>' . esc($title) . '</h3><p>' . esc($description) . '</p><a href="#contact" aria-label="گفت‌وگو درباره ' . esc($title) . '">درباره پروژه صحبت کنیم <span aria-hidden="true">←</span></a></article>';
    }
    return '<section class="section section--services" id="services" data-section="services"><div class="container">'
        . sectionHead(['index' => 1, 'kicker' => 'WHAT I DO', 'title' => 'برای ایده شما، یک راه‌حل دیجیتال', 'en' => 'Services', 'text' => 'از یک صفحه معرفی تا یک سایت کامل؛ بر اساس نیاز شما، نه یک نسخه یکسان برای همه.'])
        . '<div class="services-grid">' . $cards . '</div><div class="services-note"><span>پروژه متفاوتی در ذهن دارید؟</span><a href="#contact">ایده‌تان را با من در میان بگذارید <span aria-hidden="true">←</span></a></div></div></section>';
}

function processSection(): string {
    $steps = [
        ['01', 'گفت‌وگو', 'از هدف، مخاطب و نیازهای پروژه شما شروع می‌کنیم.'],
        ['02', 'طراحی و ساخت', 'ساختار و ظاهر سایت متناسب با مسیر پروژه شکل می‌گیرد.'],
        ['03', 'بررسی و راه‌اندازی', 'پس از بررسی و هماهنگی، سایت برای انتشار آماده می‌شود.'],
    ];
    $cards = '';
    foreach ($steps as [$number, $title, $description]) {
        $cards .= '<li class="process-step reveal"><span class="process-step__number">' . esc($number) . '</span><h3>' . esc($title) . '</h3><p>' . esc($description) . '</p></li>';
    }
    return '<section class="section section--process" id="process" data-section="process"><div class="container">'
        . sectionHead(['index' => 4, 'kicker' => 'THE PROCESS', 'title' => 'از ایده تا شروع', 'en' => 'How it works', 'text' => 'یک مسیر روشن برای تبدیل نیاز شما به یک وب‌سایت کاربردی.'])
        . '<ol class="process-grid">' . $cards . '</ol><a class="btn btn--primary process-cta" href="#contact">' . icon('send', 18) . '<span>شروع گفت‌وگو</span></a></div></section>';
}

function languagesBlock(array $languages): string {
    if (!$languages) return '';
    $items = '';
    foreach ($languages as $lang) {
        $items .= '<li class="lang">
            <div class="lang__meta"><strong>' . esc($lang['name']) . '</strong><span>' . esc($lang['level_label'] ?? '') . '</span></div>
            <div class="lang__track"><span class="lang__fill" data-level="' . ((int)($lang['level'] ?? 0)) . '"></span></div>
            <span class="lang__value lat">' . fa($lang['level']) . '%</span>
          </li>';
    }
    return '
  <div class="langs reveal">
    <h3 class="langs__title">' . icon('globe', 18) . '<span>زبان‌ها</span></h3>
    <ul class="langs__list">
      ' . $items . '
    </ul>
  </div>';
}

function about(array $content): string {
    $profile = $content['profile'];
    $items = [];
    if (!empty($profile['location']))     $items[] = ['icon' => 'map', 'label' => 'موقعیت', 'value' => $profile['location']];
    if (!empty($profile['availability'])) $items[] = ['icon' => 'spark', 'label' => 'وضعیت', 'value' => $profile['availability']];
    if (!empty($profile['email']))        $items[] = ['icon' => 'email', 'label' => 'ایمیل', 'value' => $profile['email'], 'href' => 'mailto:' . $profile['email'], 'copy' => $profile['email']];
    if (!empty($profile['phone']))        $items[] = ['icon' => 'phone', 'label' => 'تماس', 'value' => $profile['phone'], 'href' => 'tel:' . $profile['phone']];

    $rows = '';
    foreach ($items as $item) {
        $rows .= '<div class="about__row">
                <dt>' . icon($item['icon'], 17) . '<span>' . esc($item['label']) . '</span></dt>
                <dd>
                  ' . (!empty($item['href'])
                        ? '<a href="' . esc($item['href']) . '" dir="ltr">' . esc($item['value']) . '</a>'
                        : '<span>' . esc($item['value']) . '</span>') . '
                  ' . (!empty($item['copy'])
                        ? '<button type="button" class="copy-btn" data-copy="' . esc($item['copy']) . '" aria-label="کپی ' . esc($item['label']) . '">' . icon('copy', 15) . '</button>'
                        : '') . '
                </dd>
              </div>';
    }

    return '
<section class="section" id="about" data-section="about">
  <div class="container">
    ' . sectionHead(['index' => 3, 'kicker' => 'ABOUT ME', 'title' => 'درباره من', 'text' => 'ترکیبی از منطق مهندسی و حس طراحی — برای ساختن محصولی که هم درست کار کند، هم خوب دیده شود.']) . '
    <div class="about">
      <div class="about__main reveal">
        <p class="about__bio">' . esc($profile['bio'] ?? '') . '</p>
        <ul class="about__points">
          <li>' . icon('check', 16) . '<span>طراحی و توسعه سایت متناسب با نیاز هر پروژه</span></li>
          <li>' . icon('check', 16) . '<span>رابط کاربری سریع، مدرن و کاملاً ریسپانسیو</span></li>
          <li>' . icon('check', 16) . '<span>توجه به جزئیات، امنیت و تجربه کاربری در هر صفحه</span></li>
        </ul>
        ' . languagesBlock($content['languages'] ?? []) . '
      </div>
      <aside class="about__card tilt-card reveal" data-tilt>
        <div class="about__card-glow" aria-hidden="true"></div>
        <div class="about__card-head">
          <span class="about__avatar" aria-hidden="true">' . esc(utf8Sub(($profile['brand'] ?? '') ?: 'S', 0, 1)) . '</span>
          <div>
            <strong>' . esc($profile['full_name'] ?? '') . '</strong>
            <span>' . esc($profile['role'] ?? '') . '</span>
          </div>
        </div>
        <dl class="about__list">
          ' . $rows . '
        </dl>
        <a class="btn btn--ghost btn--block" href="#contact">' . icon('send', 17) . '<span>ارسال پیام</span></a>
      </aside>
    </div>
  </div>
</section>';
}

function projectCard(array $project): string {
    $tags = array_slice($project['techList'] ?? [], 0, 4);
    $tagsHtml = $tags
        ? '<ul class="project__tags">' . implode('', array_map(fn($tg) => '<li class="lat">' . esc($tg) . '</li>', $tags)) . '</ul>'
        : '';
    $id = (int)($project['id'] ?? 0);
    return '
  <article class="project tilt-card reveal" data-tilt data-accent="' . esc(($project['accent'] ?? '') ?: 'cyan') . '" data-project="' . $id . '">
    <div class="project__glow" aria-hidden="true"></div>
    <div class="project__visual">
      ' . projectMockup($project) . '
      <span class="project__status"><i aria-hidden="true"></i>' . esc($project['statusLabel'] ?? '') . '</span>
      ' . (!empty($project['year']) ? '<span class="project__year lat">' . esc($project['year']) . '</span>' : '') . '
    </div>
    <div class="project__body">
      <header class="project__head">
        <span class="project__icon" aria-hidden="true">' . icon(projectIcon($project['mockup'] ?? ''), 18) . '</span>
        <div>
          <h3 class="project__title lat">' . esc($project['title'] ?? '') . '</h3>
          <p class="project__subtitle">' . esc($project['subtitle'] ?? '') . '</p>
        </div>
      </header>
      <p class="project__desc">' . esc($project['description'] ?? '') . '</p>
      ' . $tagsHtml . '
      <footer class="project__actions">
        <a class="btn btn--primary btn--sm" href="' . esc($project['url'] ?? '') . '" target="_blank" rel="noopener noreferrer">' . icon('external', 16) . '<span>ورود به پروژه</span></a>
        <button class="btn btn--ghost btn--sm" type="button" data-project-open="' . $id . '" aria-haspopup="dialog">' . icon('eye', 16) . '<span>جزئیات</span></button>
      </footer>
    </div>
  </article>';
}

/** محتوای کامل مودال جزئیات — سمت سرور رندر می‌شود تا بدون هیچ parse ای کار کند. */
function projectDialog(array $project): string {
    $id = (int)($project['id'] ?? 0);
    $meta = [];
    if (!empty($project['year'])) $meta[] = ['label' => 'سال', 'value' => $project['year']];
    $meta[] = ['label' => 'وضعیت', 'value' => $project['statusLabel'] ?? ''];

    $featuresHtml = '';
    if (!empty($project['featureList'])) {
        $featuresHtml = '<div>
                  <h4>امکانات کلیدی</h4>
                  <ul class="modal__features">
                    ' . implode('', array_map(fn($f) => '<li>' . icon('check', 14) . '<span>' . esc($f) . '</span></li>', $project['featureList'])) . '
                  </ul>
                </div>';
    }
    $techHtml = !empty($project['techList'])
        ? '<h4>زمینه‌های کاری</h4>
                   <ul class="modal__tech">' . implode('', array_map(fn($tg) => '<li class="lat">' . esc($tg) . '</li>', $project['techList'])) . '</ul>'
        : '';
    $metaHtml = implode('', array_map(
        fn($m) => '<div><dt>' . esc($m['label']) . '</dt><dd>' . esc($m['value']) . '</dd></div>',
        $meta
    ));

    return '
  <div class="modal" id="project-modal-' . $id . '" data-project-modal="' . $id . '" hidden
       role="dialog" aria-modal="true" aria-labelledby="project-modal-title-' . $id . '">
    <div class="modal__scrim" data-modal-close></div>
    <div class="modal__panel">
      <button class="modal__close" type="button" data-modal-close aria-label="بستن">' . icon('close', 18) . '</button>
      <div class="modal__visual">' . projectMockup($project) . '</div>
      <div class="modal__body">
        <p class="modal__kicker lat">CASE STUDY</p>
        <h3 class="modal__title lat" id="project-modal-title-' . $id . '">' . esc($project['title'] ?? '') . '</h3>
        <p class="modal__subtitle">' . esc($project['subtitle'] ?? '') . '</p>
        <p class="modal__text">' . esc(($project['long_description'] ?? '') ?: ($project['description'] ?? '')) . '</p>
        <div class="modal__cols">
          ' . $featuresHtml . '
          <div>
            ' . $techHtml . '
            <dl class="modal__meta">
              ' . $metaHtml . '
            </dl>
          </div>
        </div>
        <a class="btn btn--primary btn--block" href="' . esc($project['url'] ?? '') . '" target="_blank" rel="noopener noreferrer">' . icon('external', 17) . '<span>مشاهده پروژه زنده</span></a>
      </div>
    </div>
  </div>';
}

function projects(array $content): string {
    $items = $content['projects'] ?? [];
    if (!$items) return '';
    return '
<section class="section section--alt" id="projects" data-section="projects">
  <div class="container">
    ' . sectionHead(['index' => 2, 'kicker' => 'PROJECTS', 'title' => 'نمونه‌کارها', 'en' => 'Selected Work', 'text' => 'نگاهی به پروژه‌ها و نمونه‌هایی از راهکارهای طراحی‌شده برای نیازهای مختلف.']) . '
    <div class="projects">
      ' . implode('', array_map('projectCard', $items)) . '
    </div>
  </div>
  <div class="project-modals">
    ' . implode('', array_map('projectDialog', $items)) . '
  </div>
</section>';
}

/** ساخت لینک واتساپ از شماره تلفن پروفایل (برای وقتی ردیف واتساپ جدا ثبت نشده). */
function waUrlFromPhone($phone): string {
    $digits = preg_replace('/\D/', '', (string)($phone ?? ''));
    if ($digits === '') return '';
    if (str_starts_with($digits, '0')) $digits = '98' . substr($digits, 1);
    elseif (!str_starts_with($digits, '98')) $digits = '98' . $digits;
    return "https://wa.me/{$digits}";
}

function contact(array $content): string {
    $profile = $content['profile'];
    $settings = $content['settings'];
    $social = $content['social'] ?? [];

    $wa = null;
    foreach ($social as $item) {
        if (($item['icon'] ?? '') === 'whatsapp' && !empty($item['url'])) { $wa = $item; break; }
    }
    if (!$wa && !empty($profile['phone'])) $wa = ['url' => waUrlFromPhone($profile['phone']), 'label' => 'واتساپ'];
    $ig = null;
    foreach ($social as $item) {
        if (($item['icon'] ?? '') === 'instagram' && !empty($item['url'])) { $ig = $item; break; }
    }
    $quick = [];
    if ($wa) $quick[] = ['href' => $wa['url'], 'label' => 'گفت‌وگو در واتساپ', 'icon' => 'whatsapp', 'cls' => 'quick-btn--wa'];
    if ($ig) $quick[] = ['href' => $ig['url'], 'label' => 'دایرکت اینستاگرام', 'icon' => 'instagram', 'cls' => 'quick-btn--ig'];
    $chips = array_values(array_filter($social, fn($item) => !in_array($item['icon'] ?? '', ['whatsapp', 'instagram'], true)));

    $infoCards = '';
    if (!empty($profile['email'])) {
        $infoCards .= '<div class="info-card">
                  <span class="info-card__icon">' . icon('email', 20) . '</span>
                  <div>
                    <strong>ایمیل</strong>
                    <a href="mailto:' . esc($profile['email']) . '" dir="ltr">' . esc($profile['email']) . '</a>
                  </div>
                  <button type="button" class="copy-btn" data-copy="' . esc($profile['email']) . '" aria-label="کپی ایمیل">' . icon('copy', 16) . '</button>
                </div>';
    }
    if (!empty($profile['phone'])) {
        $infoCards .= '<div class="info-card">
                  <span class="info-card__icon">' . icon('phone', 20) . '</span>
                  <div>
                    <strong>تلفن</strong>
                    <a href="tel:' . esc($profile['phone']) . '" dir="ltr">' . esc($profile['phone']) . '</a>
                  </div>
                </div>';
    }
    if (!empty($profile['location'])) {
        $infoCards .= '<div class="info-card">
                  <span class="info-card__icon">' . icon('map', 20) . '</span>
                  <div>
                    <strong>موقعیت</strong>
                    <span>' . esc($profile['location']) . '</span>
                  </div>
                </div>';
    }

    $quickHtml = '';
    if ($quick) {
        $quickHtml = '<div class="contact__quick">
                ' . implode('', array_map(
                    fn($q) => '<a class="quick-btn ' . $q['cls'] . '" href="' . esc($q['href']) . '" target="_blank" rel="noopener noreferrer">' . icon($q['icon'], 18) . '<span>' . esc($q['label']) . '</span></a>',
                    $quick
                )) . '
              </div>';
    }

    $chipsHtml = implode('', array_map(
        fn($s) => '<li>
                <a href="' . esc($s['url']) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc($s['label']) . '" title="' . esc($s['label']) . '">
                  ' . icon(($s['icon'] ?? '') ?: 'link', 19) . '<span>' . esc($s['label']) . '</span>
                </a>
              </li>',
        $chips
    ));

    return '
<section class="section section--contact" id="contact" data-section="contact">
  <div class="container">
    ' . sectionHead(['index' => 5, 'kicker' => 'CONTACT', 'title' => 'بیایید همکاری کنیم', 'en' => 'Get in touch', 'text' => $settings['contact_note'] ?? '']) . '
    <div class="contact">
      <div class="contact__side reveal">
        <div class="contact__cards">
          ' . $infoCards . '
        </div>
        ' . $quickHtml . '
        <ul class="socials">
          ' . $chipsHtml . '
        </ul>
      </div>
      <form class="form tilt-card reveal" id="contactForm" data-tilt novalidate>
        <div class="form__glow" aria-hidden="true"></div>
        <h3 class="form__title">ارسال پیام</h3>
        <div class="form__grid">
          <label class="field">
            <span>نام و نام خانوادگی</span>
            <input type="text" name="name" required autocomplete="name" maxlength="120" placeholder="نام شما">
          </label>
          <label class="field">
            <span>ایمیل</span>
            <input type="email" name="email" required autocomplete="email" maxlength="200" placeholder="you@example.com" dir="ltr">
          </label>
          <label class="field field--full">
            <span>موضوع</span>
            <input type="text" name="subject" maxlength="200" placeholder="مثلاً: ساخت سایت اختصاصی">
          </label>
          <label class="field field--full">
            <span>پیام</span>
            <textarea name="message" rows="5" required maxlength="5000" placeholder="درباره پروژه‌تان بنویسید…"></textarea>
          </label>
        </div>
        <input type="text" name="company" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
        <div class="form__foot">
          <button class="btn btn--primary btn--lg" type="submit">' . icon('send', 18) . '<span>ارسال پیام</span></button>
          <p class="form__status" id="formStatus" role="status" aria-live="polite"></p>
        </div>
      </form>
    </div>
  </div>
</section>';
}

function structuredData(array $content, string $siteUrl): string {
    $profile = $content['profile'];
    $settings = $content['settings'];
    $social = $content['social'] ?? [];
    $projects = $content['projects'] ?? [];

    $person = [
        '@type' => 'Person',
        '@id' => "{$siteUrl}/#person",
        'name' => $profile['full_name'] ?? '',
        'alternateName' => $profile['brand'] ?? '',
        'jobTitle' => $profile['role'] ?? '',
        'description' => $profile['tagline'] ?? '',
    ];
    if (!empty($profile['email'])) $person['email'] = 'mailto:' . $profile['email'];
    if (!empty($profile['location'])) {
        $person['address'] = ['@type' => 'PostalAddress', 'addressCountry' => 'IR', 'addressLocality' => $profile['location']];
    }
    $person['url'] = $siteUrl;
    $person['sameAs'] = array_values(array_filter(array_map(fn($s) => $s['url'], $social), fn($u) => $u && str_starts_with($u, 'http')));

    $website = [
        '@type' => 'WebSite',
        '@id' => "{$siteUrl}/#website",
        'url' => $siteUrl,
        'name' => ($profile['brand'] ?? '') ?: 'SARMAD',
        'description' => $settings['site_description'] ?? '',
        'inLanguage' => 'fa-IR',
        'publisher' => ['@id' => "{$siteUrl}/#person"],
    ];

    $graph = [$person, $website];
    foreach ($projects as $p) {
        $graph[] = [
            '@type' => 'CreativeWork',
            'name' => $p['title'] ?? '',
            'description' => $p['description'] ?? '',
            'url' => ($p['url'] ?? '') ?: $siteUrl,
            'creator' => ['@id' => "{$siteUrl}/#person"],
        ];
    }

    return jsonLd(['@context' => 'https://schema.org', '@graph' => $graph]);
}

function renderHomePage(array $content, string $siteUrl): string {
    $settings = $content['settings'];
    $profile = $content['profile'];
    $body = '
' . pageHeader($profile) . '
<main id="main">
  ' . hero($content) . '
  ' . services() . '
  ' . projects($content) . '
  ' . about($content) . '
  ' . processSection() . '
  ' . contact($content) . '
</main>';

    return layout([
        'title' => $settings['site_title'],
        'description' => $settings['site_description'],
        'canonical' => "{$siteUrl}/",
        'siteUrl' => $siteUrl,
        'settings' => $settings,
        'profile' => $profile,
        'social' => $content['social'],
        'body' => $body,
        'extraHead' => structuredData($content, $siteUrl),
    ]);
}
