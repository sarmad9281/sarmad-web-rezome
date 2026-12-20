
/* ==========================================================================
   SARMAD Admin — SPA بدون فریم‌ورک
   همه داده‌ها از /sarmad/api/* خوانده و نوشته می‌شوند.
   ========================================================================== */
(function () {
  'use strict';

  const $ = (sel, ctx) => (ctx || document).querySelector(sel);
  const $$ = (sel, ctx) => Array.from((ctx || document).querySelectorAll(sel));
  const toFa = (v) => String(v ?? '').replace(/[0-9]/g, (d) => '۰۱۲۳۴۵۶۷۸۹'[Number(d)]);

  function esc(value) {
    if (value === null || value === undefined) return '';
    return String(value)
      .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
  }

  /* ------------------------------------------------------------- ICONS */
  const PATHS = {
    dashboard: '<rect x="3" y="3" width="8" height="9" rx="2"/><rect x="13" y="3" width="8" height="5" rx="2"/><rect x="13" y="10" width="8" height="11" rx="2"/><rect x="3" y="14" width="8" height="7" rx="2"/>',
    user: '<circle cx="12" cy="8.5" r="3.8"/><path d="M4.8 20a7.2 7.2 0 0 1 14.4 0"/>',
    folder: '<path d="M3 7.5A2.5 2.5 0 0 1 5.5 5h3.2l2 2.5h7.8A2.5 2.5 0 0 1 21 10v7.5A2.5 2.5 0 0 1 18.5 20h-13A2.5 2.5 0 0 1 3 17.5v-10Z"/>',
    code: '<path d="m8 6-5 6 5 6"/><path d="m16 6 5 6-5 6"/><path d="m13.5 4-3 16"/>',
    grid: '<rect x="3" y="3" width="7.5" height="7.5" rx="1.6"/><rect x="13.5" y="3" width="7.5" height="7.5" rx="1.6"/><rect x="3" y="13.5" width="7.5" height="7.5" rx="1.6"/><rect x="13.5" y="13.5" width="7.5" height="7.5" rx="1.6"/>',
    briefcase: '<rect x="3" y="7.5" width="18" height="12" rx="2.5"/><path d="M9 7.5V6a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v1.5"/><path d="M3 12.5h18"/>',
    cap: '<path d="m12 4 9 4-9 4-9-4 9-4Z"/><path d="M6.5 10.5V15c0 1.4 2.5 2.5 5.5 2.5s5.5-1.1 5.5-2.5v-4.5"/>',
    award: '<circle cx="12" cy="9" r="5"/><path d="m8.5 13.5-1.5 7 5-2.5 5 2.5-1.5-7"/>',
    globe: '<circle cx="12" cy="12" r="9"/><path d="M3.5 9h17"/><path d="M3.5 15h17"/><path d="M12 3c2.5 3 2.5 15 0 18"/>',
    link: '<path d="M10 13a4 4 0 0 0 5.7.4l2.6-2.6a4 4 0 1 0-5.7-5.7L11.2 6.6"/><path d="M14 11a4 4 0 0 0-5.7-.4l-2.6 2.6a4 4 0 1 0 5.7 5.7l1.4-1.4"/>',
    mail: '<rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/>',
    settings: '<circle cx="12" cy="12" r="3"/><path d="M12 2.5 13.6 5l2.9-.4 1 2.7 2.6 1.4-.9 2.8.9 2.8-2.6 1.4-1 2.7-2.9-.4L12 21.5 10.4 19l-2.9.4-1-2.7L3.9 15.3l.9-2.8-.9-2.8 2.6-1.4 1-2.7 2.9.4L12 2.5Z"/>',
    external: '<path d="M14 4h6v6"/><path d="M20 4 10 14"/><path d="M18 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h5"/>',
    logout: '<path d="M15 17l5-5-5-5"/><path d="M20 12H9"/><path d="M12 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h6"/>',
    plus: '<path d="M12 5v14"/><path d="M5 12h14"/>',
    edit: '<path d="M4 20h4l10.5-10.5a2.1 2.1 0 0 0-3-3L5 17v3Z"/>',
    trash: '<path d="M4 7h16"/><path d="M9.5 7V5.5A1.5 1.5 0 0 1 11 4h2a1.5 1.5 0 0 1 1.5 1.5V7"/><path d="M6.5 7 7.5 20h9L17.5 7"/>',
    up: '<path d="M12 19V5"/><path d="m6 11 6-6 6 6"/>',
    down: '<path d="M12 5v14"/><path d="m6 13 6 6 6-6"/>',
    eye: '<path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="3"/>',
    eyeOff: '<path d="M4 4 20 20"/><path d="M9.9 5.9A9.9 9.9 0 0 1 12 5.5c6 0 9.5 6.5 9.5 6.5a17 17 0 0 1-3.3 4.1"/><path d="M6.3 7.8A16.6 16.6 0 0 0 2.5 12S6 18.5 12 18.5a9.6 9.6 0 0 0 3.8-.8"/>',
    check: '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
    refresh: '<path d="M20 11a8 8 0 1 0-1.6 5.6"/><path d="M20 5v6h-6"/>',
  };

  function icon(name, size) {
    return `<svg width="${size || 17}" height="${size || 17}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${PATHS[name] || PATHS.link}</svg>`;
  }

  $$('[data-ico]').forEach((el) => (el.innerHTML = icon(el.dataset.ico)));

  /* --------------------------------------------------------------- API */
  async function api(path, options) {
    const opts = options || {};
    const res = await fetch(`/sarmad/api/${path}`, {
      method: opts.method || 'GET',
      headers: opts.body ? { 'content-type': 'application/json', accept: 'application/json' } : { accept: 'application/json' },
      body: opts.body ? JSON.stringify(opts.body) : undefined,
      credentials: 'same-origin',
    });
    if (res.status === 401) {
      window.location.href = '/sarmad/login?next=/sarmad';
      throw new Error('نشست شما منقضی شده است.');
    }
    let payload = {};
    try {
      payload = await res.json();
    } catch {
      payload = {};
    }
    if (!res.ok || payload.ok === false) throw new Error(payload.error || `خطای سرور (${res.status})`);
    return payload;
  }

  /* ------------------------------------------------------------- TOAST */
  const toastHost = $('#toasts');
  function toast(message, type) {
    const el = document.createElement('div');
    el.className = `toast toast--${type || 'info'}`;
    el.textContent = message;
    toastHost.appendChild(el);
    window.setTimeout(() => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(8px)';
      el.style.transition = 'opacity .3s, transform .3s';
      window.setTimeout(() => el.remove(), 320);
    }, 3200);
  }

  /* ------------------------------------------------------------ MODALS */
  const modal = $('#modal');
  const modalForm = $('#modalForm');
  const modalTitle = $('#modalTitle');
  const modalSave = $('#modalSave');
  let modalSubmit = null;

  function fieldHtml(field, value) {
    const val = value ?? field.default ?? '';
    const required = field.required ? 'required' : '';
    const name = esc(field.key);
    const label = `<span>${esc(field.label)}</span>`;
    let control = '';
    if (field.type === 'textarea') {
      control = `<textarea name="${name}" rows="${field.rows || 4}" ${required} placeholder="${esc(field.placeholder || '')}">${esc(val)}</textarea>`;
    } else if (field.type === 'select') {
      control = `<select name="${name}" ${required}>${(field.options || [])
        .map((o) => `<option value="${esc(o.value)}" ${String(o.value) === String(val) ? 'selected' : ''}>${esc(o.label)}</option>`)
        .join('')}</select>`;
    } else if (field.type === 'checkbox') {
      control = `<label class="check"><input type="checkbox" name="${name}" ${Number(val) === 1 ? 'checked' : ''}><span>${esc(field.checkLabel || 'فعال')}</span></label>`;
    } else {
      control = `<input type="${field.type || 'text'}" name="${name}" value="${esc(val)}" ${required} ${field.dir ? `dir="${field.dir}"` : ''} ${field.max ? `maxlength="${field.max}"` : ''} placeholder="${esc(field.placeholder || '')}">`;
    }
    const hint = field.hint ? `<small class="hint">${esc(field.hint)}</small>` : '';
    return `<label class="afield ${field.full ? 'full' : ''}">${label}${control}${hint}</label>`;
  }

  function openModal({ title, fields, values, onSubmit, saveLabel }) {
    modalTitle.textContent = title;
    modalForm.innerHTML = fields.map((f) => fieldHtml(f, values?.[f.key])).join('');
    modalSave.textContent = saveLabel || 'ذخیره';
    modalSubmit = onSubmit;
    modal.hidden = false;
    document.body.style.overflow = 'hidden';
    const first = modalForm.querySelector('input, textarea, select');
    if (first) first.focus();
  }

  function closeModal() {
    modal.hidden = true;
    modalForm.innerHTML = '';
    modalSubmit = null;
    document.body.style.overflow = '';
  }

  $$('[data-modal-close]').forEach((b) => b.addEventListener('click', closeModal));

  modalSave.addEventListener('click', async () => {
    if (!modalSubmit) return;
    const data = {};
    new FormData(modalForm).forEach((value, key) => (data[key] = value));
    $$('input[type="checkbox"]', modalForm).forEach((c) => (data[c.name] = c.checked ? 1 : 0));
    let invalid = false;
    $$('[required]', modalForm).forEach((input) => {
      const ok = String(input.value || '').trim().length > 0;
      input.style.borderColor = ok ? '' : 'rgba(255,107,143,.7)';
      if (!ok) invalid = true;
    });
    if (invalid) {
      toast('فیلدهای الزامی را پر کنید.', 'error');
      return;
    }
    modalSave.disabled = true;
    try {
      await modalSubmit(data);
      closeModal();
    } catch (err) {
      toast(err.message, 'error');
    } finally {
      modalSave.disabled = false;
    }
  });

  /* ----------------------------------------------------------- CONFIRM */
  const confirmBox = $('#confirm');
  const confirmText = $('#confirmText');
  const confirmYes = $('#confirmYes');
  let confirmAction = null;

  function askConfirm(message, action, label) {
    confirmText.textContent = message;
    confirmYes.textContent = label || 'حذف';
    confirmAction = action;
    confirmBox.hidden = false;
  }
  $$('[data-confirm-close]').forEach((b) => b.addEventListener('click', () => (confirmBox.hidden = true)));
  confirmYes.addEventListener('click', async () => {
    confirmBox.hidden = true;
    if (!confirmAction) return;
    try {
      await confirmAction();
    } catch (err) {
      toast(err.message, 'error');
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    if (!modal.hidden) closeModal();
    if (!confirmBox.hidden) confirmBox.hidden = true;
    closeSidebar();
  });

  /* ---------------------------------------------------------- SIDEBAR */
  const sidebar = $('#sidebar');
  const sidebarToggle = $('#sidebarToggle');
  const sidebarScrim = $('#sidebarScrim');

  function closeSidebar() {
    sidebar.classList.remove('is-open');
    sidebarScrim.hidden = true;
    sidebarToggle.setAttribute('aria-expanded', 'false');
  }
  sidebarToggle.addEventListener('click', () => {
    const open = sidebar.classList.toggle('is-open');
    sidebarScrim.hidden = !open;
    sidebarToggle.setAttribute('aria-expanded', String(open));
  });
  sidebarScrim.addEventListener('click', closeSidebar);

  /* ------------------------------------------------------- ENTITY DEFS */
  const ACCENTS = [
    { value: 'cyan', label: 'فیروزه‌ای (Cyan)' },
    { value: 'violet', label: 'بنفش (Violet)' },
    { value: 'amber', label: 'کهربایی (Amber)' },
    { value: 'rose', label: 'صورتی (Rose)' },
    { value: 'green', label: 'سبز (Green)' },
  ];
  const MOCKUPS = [
    { value: 'booking', label: 'نوبت‌دهی / رزرو' },
    { value: 'menu', label: 'منو / سفارش' },
    { value: 'clinic', label: 'کلینیک' },
    { value: 'salon', label: 'سالن زیبایی' },
    { value: 'app', label: 'عمومی' },
  ];

  const ENTITIES = {
    projects: {
      title: 'نمونه‌کارها',
      hint: 'پروژه‌هایی که در سایت نمایش داده می‌شوند. ترتیب نمایش از همین‌جا قابل تغییر است.',
      columns: [
        { key: 'title', label: 'عنوان', render: (r) => `<span class="cell-title">${esc(r.title)}</span><span class="cell-sub">${esc(r.subtitle || '')}</span>` },
        { key: 'url', label: 'آدرس', render: (r) => (r.url ? `<a class="lat" href="${esc(r.url)}" target="_blank" rel="noopener noreferrer">${esc(r.url.replace(/^https?:\/\//, ''))}</a>` : '—') },
        { key: 'tech', label: 'تکنولوژی', render: (r) => esc(r.tech || '—') },
        { key: 'is_featured', label: 'ویژه', render: (r) => (Number(r.is_featured) ? '<span class="pill pill--ok">ویژه</span>' : '<span class="pill pill--off">عادی</span>') },
      ],
      fields: [
        { key: 'title', label: 'عنوان پروژه', required: true, full: true, placeholder: 'Barber Management & Booking System' },
        { key: 'subtitle', label: 'زیرعنوان فارسی', full: true, placeholder: 'سامانه مدیریت و نوبت‌دهی باربرشاپ' },
        { key: 'url', label: 'آدرس پروژه', full: true, dir: 'ltr', placeholder: 'https://barber.sarmadfallahzadeh.ir' },
        { key: 'repo_url', label: 'آدرس مخزن (اختیاری)', dir: 'ltr' },
        { key: 'description', label: 'توضیح کوتاه', type: 'textarea', rows: 3, full: true },
        { key: 'long_description', label: 'توضیح کامل (مودال جزئیات)', type: 'textarea', rows: 5, full: true },
        { key: 'tech', label: 'تکنولوژی‌ها', full: true, hint: 'با کاما جدا کنید', placeholder: 'طراحی رابط کاربری, توسعه اختصاصی, ریسپانسیو' },
        { key: 'features', label: 'امکانات کلیدی', type: 'textarea', rows: 4, full: true, hint: 'هر خط یک مورد' },
        { key: 'accent', label: 'رنگ پروژه', type: 'select', options: ACCENTS, default: 'cyan' },
        { key: 'mockup', label: 'نوع پیش‌نمایش', type: 'select', options: MOCKUPS, default: 'app' },
        { key: 'year', label: 'سال' },
        { key: 'status', label: 'وضعیت', type: 'select', options: [{ value: 'live', label: 'در دسترس' }, { value: 'demo', label: 'نمایشی' }, { value: 'archive', label: 'آرشیو' }], default: 'live' },
        { key: 'slug', label: 'آدرس کوتاه (slug)', dir: 'ltr', hint: 'خالی بگذارید تا خودکار ساخته شود' },
        { key: 'is_featured', label: 'پروژه ویژه', type: 'checkbox', checkLabel: 'بله' },
        { key: 'is_active', label: 'نمایش در سایت', type: 'checkbox', checkLabel: 'فعال', default: 1 },
      ],
    },
    skills: {
      title: 'مهارت‌ها',
      hint: 'مهارت‌ها بر اساس دسته‌بندی در سایت گروه‌بندی می‌شوند.',
      columns: [
        { key: 'name', label: 'مهارت', render: (r) => `<span class="cell-title">${esc(r.name)}</span><span class="cell-sub lat">${esc(r.name_en || '')}</span>` },
        { key: 'level', label: 'سطح', render: (r) => `<div class="bar"><span style="width:${Number(r.level) || 0}%"></span></div>` },
        { key: 'level_num', label: '٪', render: (r) => `<span class="num">${toFa(r.level)}</span>` },
      ],
      fields: [
        { key: 'name', label: 'نام مهارت', required: true },
        { key: 'name_en', label: 'نام انگلیسی', dir: 'ltr' },
        { key: 'category_id', label: 'دسته‌بندی', type: 'select', options: [] },
        { key: 'level', label: 'سطح (۰ تا ۱۰۰)', type: 'number', default: 70 },
        { key: 'icon', label: 'نام آیکون', hint: 'code, layers, server, db, cloud, tools, pen, grid, js, git, api, ux, cli' },
        { key: 'is_active', label: 'نمایش در سایت', type: 'checkbox', checkLabel: 'فعال', default: 1 },
      ],
      relations: { category_id: { entity: 'categories', labelKey: 'title' } },
    },
    categories: {
      title: 'دسته‌بندی مهارت‌ها',
      hint: 'دسته‌ها به همان ترتیبی که این‌جا می‌بینید در سایت نمایش داده می‌شوند.',
      columns: [
        { key: 'title', label: 'عنوان', render: (r) => `<span class="cell-title">${esc(r.title)}</span><span class="cell-sub lat">${esc(r.title_en || '')}</span>` },
        { key: 'icon', label: 'آیکون', render: (r) => `<span class="lat">${esc(r.icon || '—')}</span>` },
      ],
      fields: [
        { key: 'title', label: 'عنوان دسته', required: true },
        { key: 'title_en', label: 'عنوان انگلیسی', dir: 'ltr' },
        { key: 'icon', label: 'نام آیکون' },
        { key: 'is_active', label: 'نمایش در سایت', type: 'checkbox', checkLabel: 'فعال', default: 1 },
      ],
    },
    experience: {
      title: 'تجربه کاری',
      hint: 'به‌صورت تایم‌لاین در بخش «تجربه و تحصیلات» نمایش داده می‌شود.',
      columns: [
        { key: 'role', label: 'عنوان شغلی', render: (r) => `<span class="cell-title">${esc(r.role)}</span><span class="cell-sub">${esc(r.company || '')}</span>` },
        { key: 'period', label: 'بازه', render: (r) => `<span class="lat">${esc(r.period || '—')}</span>` },
        { key: 'is_current', label: 'فعلی', render: (r) => (Number(r.is_current) ? '<span class="pill pill--ok">در حال حاضر</span>' : '<span class="pill pill--off">—</span>') },
      ],
      fields: [
        { key: 'role', label: 'عنوان شغلی', required: true, full: true },
        { key: 'company', label: 'شرکت / مجموعه' },
        { key: 'company_url', label: 'آدرس سایت شرکت', dir: 'ltr' },
        { key: 'location', label: 'موقعیت' },
        { key: 'period', label: 'بازه زمانی (نمایشی)', placeholder: '۱۴۰۲ — اکنون' },
        { key: 'start_date', label: 'تاریخ شروع' },
        { key: 'end_date', label: 'تاریخ پایان' },
        { key: 'description', label: 'توضیحات', type: 'textarea', rows: 3, full: true },
        { key: 'highlights', label: 'دستاوردها', type: 'textarea', rows: 4, full: true, hint: 'هر خط یک مورد' },
        { key: 'tags', label: 'برچسب‌ها', full: true, hint: 'با کاما جدا کنید' },
        { key: 'is_current', label: 'شغل فعلی', type: 'checkbox', checkLabel: 'بله' },
        { key: 'is_active', label: 'نمایش در سایت', type: 'checkbox', checkLabel: 'فعال', default: 1 },
      ],
    },
    education: {
      title: 'تحصیلات',
      hint: 'در تایم‌لاین تحصیلات نمایش داده می‌شود.',
      columns: [
        { key: 'degree', label: 'مقطع', render: (r) => `<span class="cell-title">${esc(r.degree)}</span><span class="cell-sub">${esc(r.field || '')}</span>` },
        { key: 'school', label: 'محل تحصیل', render: (r) => esc(r.school || '—') },
        { key: 'period', label: 'بازه', render: (r) => `<span class="lat">${esc(r.period || '—')}</span>` },
      ],
      fields: [
        { key: 'degree', label: 'مقطع تحصیلی', required: true },
        { key: 'field', label: 'رشته' },
        { key: 'school', label: 'دانشگاه / مرکز' },
        { key: 'location', label: 'شهر' },
        { key: 'period', label: 'بازه زمانی' },
        { key: 'grade', label: 'معدل / دستاورد' },
        { key: 'description', label: 'توضیحات', type: 'textarea', rows: 3, full: true },
        { key: 'is_active', label: 'نمایش در سایت', type: 'checkbox', checkLabel: 'فعال', default: 1 },
      ],
    },
    courses: {
      title: 'دوره‌ها و گواهی‌نامه‌ها',
      hint: 'در بخش «دوره‌ها» به‌صورت کارت نمایش داده می‌شوند.',
      columns: [
        { key: 'title', label: 'عنوان دوره', render: (r) => `<span class="cell-title">${esc(r.title)}</span><span class="cell-sub">${esc(r.description || '')}</span>` },
        { key: 'provider', label: 'برگزارکننده', render: (r) => esc(r.provider || '—') },
        { key: 'year', label: 'سال', render: (r) => `<span class="lat">${esc(r.year || '—')}</span>` },
      ],
      fields: [
        { key: 'title', label: 'عنوان دوره', required: true, full: true },
        { key: 'provider', label: 'برگزارکننده' },
        { key: 'year', label: 'سال' },
        { key: 'credential_url', label: 'آدرس گواهی', dir: 'ltr' },
        { key: 'description', label: 'توضیحات', type: 'textarea', rows: 3, full: true },
        { key: 'is_active', label: 'نمایش در سایت', type: 'checkbox', checkLabel: 'فعال', default: 1 },
      ],
    },
    languages: {
      title: 'زبان‌ها',
      hint: 'در پایین بخش مهارت‌ها نمایش داده می‌شوند.',
      columns: [
        { key: 'name', label: 'زبان', render: (r) => `<span class="cell-title">${esc(r.name)}</span><span class="cell-sub">${esc(r.level_label || '')}</span>` },
        { key: 'level', label: 'سطح', render: (r) => `<div class="bar"><span style="width:${Number(r.level) || 0}%"></span></div>` },
      ],
      fields: [
        { key: 'name', label: 'نام زبان', required: true },
        { key: 'level_label', label: 'توضیح سطح', placeholder: 'زبان مادری' },
        { key: 'level', label: 'سطح (۰ تا ۱۰۰)', type: 'number', default: 80 },
        { key: 'is_active', label: 'نمایش در سایت', type: 'checkbox', checkLabel: 'فعال', default: 1 },
      ],
    },
    social: {
      title: 'شبکه‌های اجتماعی',
      hint: 'در بخش تماس و پانویس سایت نمایش داده می‌شوند.',
      columns: [
        { key: 'label', label: 'عنوان', render: (r) => `<span class="cell-title">${esc(r.label)}</span>` },
        { key: 'url', label: 'آدرس', render: (r) => `<a class="lat" href="${esc(r.url)}" target="_blank" rel="noopener noreferrer">${esc(r.url)}</a>` },
        { key: 'icon', label: 'آیکون', render: (r) => `<span class="lat">${esc(r.icon || '—')}</span>` },
      ],
      fields: [
        { key: 'label', label: 'عنوان', required: true },
        { key: 'url', label: 'آدرس', required: true, dir: 'ltr', full: true, hint: 'http(s) یا mailto: یا tel:' },
        { key: 'icon', label: 'آیکون', type: 'select', options: [{ value: 'instagram', label: 'اینستاگرام' }, { value: 'whatsapp', label: 'واتساپ' }, { value: 'email', label: 'ایمیل' }, { value: 'telegram', label: 'تلگرام' }, { value: 'x', label: 'ایکس (توییتر)' }, { value: 'link', label: 'لینک دلخواه' }] },
        { key: 'is_active', label: 'نمایش در سایت', type: 'checkbox', checkLabel: 'فعال', default: 1 },
      ],
    },
  };

  /* ------------------------------------------------------- TABLE RENDER */
  function renderTable(entityKey, rows) {
    const def = ENTITIES[entityKey];
    if (!rows.length) {
      return `<div class="empty">هنوز موردی ثبت نشده. با دکمه «افزودن» اولین مورد را بسازید.</div>`;
    }
    return `
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th style="width:44px">#</th>
            ${def.columns.map((c) => `<th>${esc(c.label)}</th>`).join('')}
            <th>وضعیت</th>
            <th style="width:190px">عملیات</th>
          </tr>
        </thead>
        <tbody>
          ${rows
            .map(
              (row, index) => `<tr data-id="${row.id}">
                <td class="num">${toFa(index + 1)}</td>
                ${def.columns.map((c) => `<td>${c.render ? c.render(row) : esc(row[c.key])}</td>`).join('')}
                <td>${
                  Number(row.is_active)
                    ? '<span class="pill pill--ok">نمایش داده می‌شود</span>'
                    : '<span class="pill pill--off">مخفی</span>'
                }</td>
                <td>
                  <div class="row-actions">
                    <button class="mini" type="button" data-act="up" data-id="${row.id}" title="انتقال به بالا" ${index === 0 ? 'disabled' : ''}>${icon('up', 15)}</button>
                    <button class="mini" type="button" data-act="down" data-id="${row.id}" title="انتقال به پایین" ${index === rows.length - 1 ? 'disabled' : ''}>${icon('down', 15)}</button>
                    <button class="mini" type="button" data-act="toggle" data-id="${row.id}" title="تغییر وضعیت نمایش">${icon(Number(row.is_active) ? 'eyeOff' : 'eye', 15)}</button>
                    <button class="mini" type="button" data-act="edit" data-id="${row.id}" title="ویرایش">${icon('edit', 15)}</button>
                    <button class="mini mini--danger" type="button" data-act="delete" data-id="${row.id}" title="حذف">${icon('trash', 15)}</button>
                  </div>
                </td>
              </tr>`,
            )
            .join('')}
        </tbody>
      </table>
    </div>`;
  }

  /* --------------------------------------------------------------- VIEWS */
  const views = $('#views');
  const viewTitle = $('#viewTitle');
  const viewHint = $('#viewHint');
  let currentView = 'dashboard';
  const cache = {};

  async function fetchAll(entityKey) {
    const data = await api(entityKey);
    cache[entityKey] = data.items;
    return data.items;
  }

  async function renderEntityView(entityKey) {
    const def = ENTITIES[entityKey];
    viewTitle.textContent = def.title;
    viewHint.textContent = def.hint;
    views.innerHTML = '<div class="loading">در حال بارگذاری…</div>';
    try {
      const items = await fetchAll(entityKey);
      // پر کردن گزینه‌های وابسته (مثلاً دسته‌بندی مهارت)
      if (def.relations) {
        for (const [fieldKey, rel] of Object.entries(def.relations)) {
          const relItems = cache[rel.entity] || (await fetchAll(rel.entity));
          const field = def.fields.find((f) => f.key === fieldKey);
          field.options = [{ value: '', label: '— بدون دسته —' }].concat(
            relItems.map((i) => ({ value: i.id, label: i[rel.labelKey] })),
          );
        }
      }
      views.innerHTML = `
        <section class="card">
          <header class="card__head">
            <div>
              <h2>${esc(def.title)}</h2>
              <p>${toFa(items.length)} مورد</p>
            </div>
            <span class="spacer"></span>
            <button class="abtn abtn--ghost abtn--sm" type="button" data-act="reload">${icon('refresh', 15)}<span>بارگذاری مجدد</span></button>
            <button class="abtn abtn--primary abtn--sm" type="button" data-act="create">${icon('plus', 15)}<span>افزودن</span></button>
          </header>
          ${renderTable(entityKey, items)}
        </section>`;
    } catch (err) {
      views.innerHTML = `<div class="alert alert--error">${esc(err.message)}</div>`;
    }
  }

  async function renderDashboard() {
    viewTitle.textContent = 'داشبورد';
    viewHint.textContent = 'خلاصه وضعیت محتوای سایت';
    views.innerHTML = '<div class="loading">در حال بارگذاری…</div>';
    try {
      const [counts, messages] = await Promise.all([api('dashboard'), api('messages')]);
      const cards = [
        ['نمونه‌کار فعال', `${toFa(counts.projectsActive)} / ${toFa(counts.projects)}`],
        ['لینک‌های اجتماعی', toFa(counts.social)],
        ['زبان‌ها', toFa(counts.languages)],
        ['پیام‌های نخوانده', toFa(messages.unread)],
      ];
      const latest = (messages.items || []).slice(0, 4);
      views.innerHTML = `
        <section class="card">
          <header class="card__head"><div><h2>وضعیت محتوا</h2><p>همه داده‌ها مستقیماً از پایگاه داده سایت خوانده می‌شوند.</p></div></header>
          <div class="stats">${cards.map(([label, value]) => `<div class="stat"><strong>${value}</strong><span>${esc(label)}</span></div>`).join('')}</div>
        </section>
        <section class="card">
          <header class="card__head">
            <div><h2>آخرین پیام‌ها</h2><p>پیام‌های دریافتی از فرم تماس سایت</p></div>
            <span class="spacer"></span>
            <button class="abtn abtn--ghost abtn--sm" type="button" data-goto="messages">مشاهده همه</button>
          </header>
          ${
            latest.length
              ? latest
                  .map(
                    (m) => `<article class="msg-item ${Number(m.is_read) ? '' : 'is-unread'}">
                      <div class="msg-item__head"><strong>${esc(m.name || 'بدون نام')}</strong><span class="lat">${esc(m.email || '')}</span><span class="spacer"></span><span>${esc(m.created_at || '')}</span></div>
                      <p class="msg-item__body">${esc((m.body || '').slice(0, 220))}</p>
                    </article>`,
                  )
                  .join('')
              : '<div class="empty">هنوز پیامی دریافت نشده است.</div>'
          }
        </section>`;
    } catch (err) {
      views.innerHTML = `<div class="alert alert--error">${esc(err.message)}</div>`;
    }
  }

  async function renderProfile() {
    viewTitle.textContent = 'پروفایل';
    viewHint.textContent = 'اطلاعات اصلی شما در هیرو، بخش درباره من و تماس';
    views.innerHTML = '<div class="loading">در حال بارگذاری…</div>';
    try {
      const data = await api('profile');
      const p = data.profile;
      let stats = [];
      try {
        stats = JSON.parse(p.stats || '[]');
      } catch {
        stats = [];
      }
      views.innerHTML = `
        <section class="card">
          <header class="card__head"><div><h2>اطلاعات پروفایل</h2><p>این اطلاعات در چند بخش سایت استفاده می‌شود.</p></div></header>
          <form id="profileForm" class="grid-form">
            ${fieldHtml({ key: 'full_name', label: 'نام و نام خانوادگی', required: true }, p.full_name)}
            ${fieldHtml({ key: 'brand', label: 'نام برند (لاتین)', dir: 'ltr', required: true, hint: 'در هیرو با تایپوگرافی بزرگ نمایش داده می‌شود' }, p.brand)}
            ${fieldHtml({ key: 'role', label: 'عنوان شغلی', required: true, full: true }, p.role)}
            ${fieldHtml({ key: 'tagline', label: 'جمله معرفی کوتاه', full: true }, p.tagline)}
            ${fieldHtml({ key: 'bio', label: 'متن درباره من', type: 'textarea', rows: 6, full: true }, p.bio)}
            ${fieldHtml({ key: 'location', label: 'موقعیت' }, p.location)}
            ${fieldHtml({ key: 'availability', label: 'وضعیت همکاری' }, p.availability)}
            ${fieldHtml({ key: 'email', label: 'ایمیل', dir: 'ltr' }, p.email)}
            ${fieldHtml({ key: 'phone', label: 'تلفن', dir: 'ltr' }, p.phone)}
            ${fieldHtml({ key: 'years_active', label: 'سال‌های تجربه', type: 'number' }, p.years_active)}
            ${fieldHtml({ key: 'resume_url', label: 'آدرس فایل رزومه', dir: 'ltr', full: true, hint: 'اگر خالی باشد، دکمه «مشاهده رزومه» به بخش تجربه لینک می‌شود' }, p.resume_url)}
            ${fieldHtml({ key: 'photo_url', label: 'آدرس تصویر پروفایل (اختیاری)', dir: 'ltr' }, p.photo_url)}
            <div class="form-actions full">
              <button class="abtn abtn--primary" type="submit">${icon('check', 15)}<span>ذخیره پروفایل</span></button>
            </div>
          </form>
        </section>
        <section class="card">
          <header class="card__head">
            <div><h2>آمار هیرو</h2><p>اعدادی که زیر دکمه‌های هیرو نمایش داده می‌شوند (حداکثر ۸ مورد).</p></div>
            <span class="spacer"></span>
            <button class="abtn abtn--ghost abtn--sm" type="button" id="statAdd">${icon('plus', 15)}<span>افزودن</span></button>
          </header>
          <div id="statsList">${stats
            .map(
              (s, i) => `<div class="grid-form" data-stat="${i}" style="margin-block-end:.7rem">
                ${fieldHtml({ key: 'label', label: 'عنوان' }, s.label)}
                ${fieldHtml({ key: 'value', label: 'مقدار', type: 'number' }, s.value)}
                ${fieldHtml({ key: 'suffix', label: 'پسوند', placeholder: '+ یا %' }, s.suffix)}
                <div><button class="abtn abtn--danger abtn--sm" type="button" data-stat-remove="${i}">${icon('trash', 15)}<span>حذف</span></button></div>
              </div>`,
            )
            .join('') || '<div class="empty">آماری ثبت نشده است.</div>'}</div>
          <div class="form-actions">
            <button class="abtn abtn--primary" type="button" id="statsSave">${icon('check', 15)}<span>ذخیره آمار</span></button>
          </div>
        </section>`;

      $('#profileForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const body = Object.fromEntries(new FormData(e.target).entries());
        try {
          await api('profile', { method: 'PUT', body });
          toast('پروفایل ذخیره شد.', 'ok');
        } catch (err) {
          toast(err.message, 'error');
        }
      });

      $('#statAdd').addEventListener('click', () => {
        const host = $('#statsList');
        if (host.querySelector('.empty')) host.innerHTML = '';
        const index = $$('[data-stat]', host).length;
        const wrap = document.createElement('div');
        wrap.className = 'grid-form';
        wrap.dataset.stat = index;
        wrap.style.marginBlockEnd = '.7rem';
        wrap.innerHTML =
          fieldHtml({ key: 'label', label: 'عنوان' }, '') +
          fieldHtml({ key: 'value', label: 'مقدار', type: 'number' }, 0) +
          fieldHtml({ key: 'suffix', label: 'پسوند' }, '') +
          `<div><button class="abtn abtn--danger abtn--sm" type="button" data-stat-remove="${index}">${icon('trash', 15)}<span>حذف</span></button></div>`;
        host.appendChild(wrap);
      });

      $('#statsList').addEventListener('click', (e) => {
        const btn = e.target.closest('[data-stat-remove]');
        if (btn) btn.closest('[data-stat]').remove();
      });

      $('#statsSave').addEventListener('click', async () => {
        const stats = $$('[data-stat]', $('#statsList')).map((row) => ({
          label: row.querySelector('[name="label"]').value,
          value: Number(row.querySelector('[name="value"]').value) || 0,
          suffix: row.querySelector('[name="suffix"]').value,
        }));
        try {
          await api('profile', { method: 'PUT', body: { stats } });
          toast('آمار ذخیره شد.', 'ok');
        } catch (err) {
          toast(err.message, 'error');
        }
      });
    } catch (err) {
      views.innerHTML = `<div class="alert alert--error">${esc(err.message)}</div>`;
    }
  }

  async function renderMessages() {
    viewTitle.textContent = 'پیام‌ها';
    viewHint.textContent = 'پیام‌های ارسال‌شده از فرم تماس سایت';
    views.innerHTML = '<div class="loading">در حال بارگذاری…</div>';
    try {
      const data = await api('messages');
      const items = data.items || [];
      views.innerHTML = `
        <section class="card">
          <header class="card__head">
            <div><h2>صندوق پیام‌ها</h2><p>${toFa(items.length)} پیام • ${toFa(data.unread)} نخوانده</p></div>
            <span class="spacer"></span>
            <button class="abtn abtn--ghost abtn--sm" type="button" data-act="reload">${icon('refresh', 15)}<span>به‌روزرسانی</span></button>
          </header>
          ${
            items.length
              ? items
                  .map(
                    (m) => `<article class="msg-item ${Number(m.is_read) ? '' : 'is-unread'}" data-id="${m.id}">
                      <div class="msg-item__head">
                        <strong>${esc(m.name || 'بدون نام')}</strong>
                        <span class="lat">${esc(m.email || '')}</span>
                        <span>${esc(m.subject || '')}</span>
                        <span class="spacer"></span>
                        <span class="lat">${esc(m.created_at || '')}</span>
                      </div>
                      <p class="msg-item__body">${esc(m.body || '')}</p>
                      <div class="msg-item__foot">
                        <a class="abtn abtn--ghost abtn--sm" href="mailto:${esc(m.email || '')}">${icon('mail', 15)}<span>پاسخ با ایمیل</span></a>
                        ${Number(m.is_read) ? '' : `<button class="abtn abtn--ghost abtn--sm" type="button" data-act="read" data-id="${m.id}">${icon('check', 15)}<span>خوانده‌شده</span></button>`}
                        <button class="abtn abtn--danger abtn--sm" type="button" data-act="delete" data-id="${m.id}">${icon('trash', 15)}<span>حذف</span></button>
                      </div>
                    </article>`,
                  )
                  .join('')
              : '<div class="empty">هنوز پیامی دریافت نشده است.</div>'
          }
        </section>`;
    } catch (err) {
      views.innerHTML = `<div class="alert alert--error">${esc(err.message)}</div>`;
    }
  }

  async function renderSettings() {
    viewTitle.textContent = 'تنظیمات سایت';
    viewHint.textContent = 'سئو، متن‌های هیرو و امنیت پنل';
    views.innerHTML = '<div class="loading">در حال بارگذاری…</div>';
    try {
      const data = await api('settings');
      const s = data.settings;
      views.innerHTML = `
        <section class="card">
          <header class="card__head"><div><h2>سئو و متادیتا</h2><p>عنوان و توضیحات در نتایج جست‌وجو و شبکه‌های اجتماعی استفاده می‌شود.</p></div></header>
          <form id="settingsForm" class="grid-form">
            ${fieldHtml({ key: 'site_title', label: 'عنوان سایت (Title)', required: true, full: true, max: 160 }, s.site_title)}
            ${fieldHtml({ key: 'site_description', label: 'توضیحات سایت (Description)', type: 'textarea', rows: 3, full: true }, s.site_description)}
            ${fieldHtml({ key: 'keywords', label: 'کلمات کلیدی', full: true, hint: 'با کاما جدا کنید' }, s.keywords)}
            ${fieldHtml({ key: 'author', label: 'نویسنده' }, s.author)}
            ${fieldHtml({ key: 'locale', label: 'زبان (locale)', dir: 'ltr' }, s.locale)}
            ${fieldHtml({ key: 'og_image', label: 'آدرس تصویر OG', dir: 'ltr', full: true, hint: 'خالی بگذارید تا تصویر پیش‌فرض برند ساخته شود' }, s.og_image)}
            ${fieldHtml({ key: 'hero_kicker', label: 'متن بالای هیرو (لاتین)', dir: 'ltr' }, s.hero_kicker)}
            ${fieldHtml({ key: 'hero_subline', label: 'زیرعنوان هیرو (لاتین)', dir: 'ltr' }, s.hero_subline)}
            ${fieldHtml({ key: 'resume_url', label: 'آدرس رزومه (پیش‌فرض)', dir: 'ltr' }, s.resume_url)}
            ${fieldHtml({ key: 'contact_note', label: 'متن بخش تماس', type: 'textarea', rows: 2, full: true }, s.contact_note)}
            ${fieldHtml({ key: 'footer_note', label: 'متن پانویس', type: 'textarea', rows: 2, full: true }, s.footer_note)}
            <div class="form-actions full">
              <button class="abtn abtn--primary" type="submit">${icon('check', 15)}<span>ذخیره تنظیمات</span></button>
            </div>
          </form>
        </section>
        <section class="card">
          <header class="card__head"><div><h2>امنیت پنل</h2><p>با تغییر رمز، تمام نشست‌های فعال باطل می‌شوند.</p></div></header>
          <form id="passwordForm" class="grid-form">
            ${fieldHtml({ key: 'current_password', label: 'رمز فعلی', type: 'password', required: true, dir: 'ltr' }, '')}
            ${fieldHtml({ key: 'new_password', label: 'رمز جدید', type: 'password', required: true, dir: 'ltr', hint: 'حداقل ۸ کاراکتر، ترکیب حرف و عدد' }, '')}
            <div class="form-actions full">
              <button class="abtn abtn--ghost" type="submit">${icon('settings', 15)}<span>تغییر رمز عبور</span></button>
            </div>
          </form>
        </section>`;

      $('#settingsForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
          await api('settings', { method: 'PUT', body: Object.fromEntries(new FormData(e.target).entries()) });
          toast('تنظیمات ذخیره شد.', 'ok');
        } catch (err) {
          toast(err.message, 'error');
        }
      });

      $('#passwordForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const body = Object.fromEntries(new FormData(e.target).entries());
        try {
          await api('password', { method: 'PUT', body });
          toast('رمز عبور تغییر کرد.', 'ok');
          e.target.reset();
        } catch (err) {
          toast(err.message, 'error');
        }
      });
    } catch (err) {
      views.innerHTML = `<div class="alert alert--error">${esc(err.message)}</div>`;
    }
  }

  /* ------------------------------------------------- ENTITY INTERACTION */
  views.addEventListener('click', async (e) => {
    const goto = e.target.closest('[data-goto]');
    if (goto) {
      navigate(goto.dataset.goto);
      return;
    }

    const actionBtn = e.target.closest('[data-act]');
    if (!actionBtn) return;
    const action = actionBtn.dataset.act;
    const id = actionBtn.dataset.id ? Number(actionBtn.dataset.id) : null;

    if (action === 'reload') {
      navigate(currentView, true);
      return;
    }

    if (action === 'create') {
      const def = ENTITIES[currentView];
      const fields = await withRelations(currentView, def.fields);
      openModal({
        title: `افزودن ${def.title}`,
        fields,
        values: {},
        saveLabel: 'ایجاد',
        onSubmit: async (data) => {
          await api(currentView, { method: 'POST', body: data });
          toast('مورد جدید ایجاد شد.', 'ok');
          navigate(currentView, true);
        },
      });
      return;
    }

    if (!id) return;
    const rows = cache[currentView] || [];
    const row = rows.find((r) => Number(r.id) === id);

    if (action === 'edit' && row) {
      const def = ENTITIES[currentView];
      const fields = await withRelations(currentView, def.fields);
      openModal({
        title: `ویرایش ${def.title}`,
        fields,
        values: row,
        onSubmit: async (data) => {
          await api(`${currentView}/${id}`, { method: 'PUT', body: data });
          toast('تغییرات ذخیره شد.', 'ok');
          navigate(currentView, true);
        },
      });
      return;
    }

    if (action === 'delete') {
      askConfirm('این مورد برای همیشه حذف شود؟', async () => {
        await api(`${currentView}/${id}`, { method: 'DELETE' });
        toast('حذف شد.', 'ok');
        navigate(currentView, true);
      });
      return;
    }

    if (action === 'toggle') {
      try {
        await api(`${currentView}/${id}/toggle`, { method: 'POST' });
        toast('وضعیت نمایش تغییر کرد.', 'ok');
        navigate(currentView, true);
      } catch (err) {
        toast(err.message, 'error');
      }
      return;
    }

    if (action === 'up' || action === 'down') {
      const index = rows.findIndex((r) => Number(r.id) === id);
      const target = action === 'up' ? index - 1 : index + 1;
      if (target < 0 || target >= rows.length) return;
      const next = rows.map((r) => r.id);
      [next[index], next[target]] = [next[target], next[index]];
      try {
        await api(`${currentView}/reorder`, { method: 'POST', body: { ids: next } });
        navigate(currentView, true);
      } catch (err) {
        toast(err.message, 'error');
      }
      return;
    }

    if (currentView === 'messages' && action === 'read') {
      try {
        await api(`messages/${id}/read`, { method: 'POST' });
        renderMessages();
        refreshBadge();
      } catch (err) {
        toast(err.message, 'error');
      }
    }
  });

  async function withRelations(entityKey, fields) {
    const def = ENTITIES[entityKey];
    if (!def.relations) return fields;
    const out = fields.slice();
    for (const [fieldKey, rel] of Object.entries(def.relations)) {
      const relItems = cache[rel.entity] || (await fetchAll(rel.entity));
      const field = out.find((f) => f.key === fieldKey);
      if (field) {
        field.options = [{ value: '', label: '— بدون دسته —' }].concat(relItems.map((i) => ({ value: i.id, label: i[rel.labelKey] })));
      }
    }
    return out;
  }

  /* -------------------------------------------------------- NAVIGATION */
  const VIEW_TITLES = {
    dashboard: 'داشبورد',
    profile: 'پروفایل',
    projects: 'نمونه‌کارها',
    skills: 'مهارت‌ها',
    categories: 'دسته‌بندی مهارت',
    experience: 'تجربه کاری',
    education: 'تحصیلات',
    courses: 'دوره‌ها',
    languages: 'زبان‌ها',
    social: 'شبکه‌های اجتماعی',
    messages: 'پیام‌ها',
    settings: 'تنظیمات سایت',
  };

  async function navigate(view, force) {
    if (!VIEW_TITLES[view]) view = 'dashboard';
    if (view === currentView && !force) return;
    currentView = view;
    $$('.snav[data-view]').forEach((b) => b.classList.toggle('is-active', b.dataset.view === view));
    closeSidebar();
    if (view === 'dashboard') return renderDashboard();
    if (view === 'profile') return renderProfile();
    if (view === 'messages') return renderMessages();
    if (view === 'settings') return renderSettings();
    return renderEntityView(view);
  }

  $$('.snav[data-view]').forEach((btn) => btn.addEventListener('click', () => navigate(btn.dataset.view)));

  async function refreshBadge() {
    try {
      const data = await api('messages');
      const badge = $('#msgBadge');
      if (data.unread > 0) {
        badge.hidden = false;
        badge.textContent = toFa(data.unread);
      } else {
        badge.hidden = true;
      }
    } catch {
      /* نادیده گرفتن خطای badge */
    }
  }

  /* --------------------------------------------------------------- BOOT */
  (async function boot() {
    await navigate('dashboard', true);
    refreshBadge();
  })();
})();
