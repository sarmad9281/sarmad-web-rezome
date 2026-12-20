
/* ==========================================================================
   SARMAD — Frontend interactions
   بدون هیچ کتابخانه خارجی. همه افکت‌ها با IntersectionObserver + rAF
   و با احترام کامل به prefers-reduced-motion و دستگاه‌های لمسی.
   ========================================================================== */
(function () {
  'use strict';

  const doc = document;
  const root = doc.documentElement;
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isTouch = window.matchMedia('(hover: none)').matches || 'ontouchstart' in window;
  const isSmall = () => window.innerWidth < 860;

  const on = (sel, ev, fn, opts) => doc.querySelectorAll(sel).forEach((el) => el.addEventListener(ev, fn, opts));
  const $$ = (sel, ctx) => Array.from((ctx || doc).querySelectorAll(sel));

  /* ------------------------------------------------------------ HEADER */
  const header = doc.getElementById('siteHeader');
  const nav = doc.getElementById('siteNav');
  const navToggle = doc.getElementById('navToggle');
  const scrim = doc.getElementById('navScrim');
  const progress = doc.getElementById('scrollProgress');

  let lastScroll = 0;
  let ticking = false;

  function onScroll() {
    const y = window.scrollY;
    if (header) header.classList.toggle('is-scrolled', y > 24);
    if (progress) {
      const max = doc.body.scrollHeight - window.innerHeight;
      const pct = max > 0 ? Math.min(100, (y / max) * 100) : 0;
      progress.firstElementChild.style.width = pct.toFixed(2) + '%';
    }
    lastScroll = y;
    ticking = false;
  }

  window.addEventListener(
    'scroll',
    () => {
      if (!ticking) {
        ticking = true;
        window.requestAnimationFrame(onScroll);
      }
    },
    { passive: true },
  );
  onScroll();

  function closeNav() {
    if (!nav) return;
    nav.classList.remove('is-open');
    navToggle?.setAttribute('aria-expanded', 'false');
    if (scrim) scrim.hidden = true;
    doc.body.style.overflow = '';
  }

  navToggle?.addEventListener('click', () => {
    const open = nav.classList.toggle('is-open');
    navToggle.setAttribute('aria-expanded', String(open));
    if (scrim) scrim.hidden = !open;
    doc.body.style.overflow = open ? 'hidden' : '';
  });
  scrim?.addEventListener('click', closeNav);
  $$('#siteNav a').forEach((a) => a.addEventListener('click', closeNav));
  doc.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeNav();
  });

  /* --------------------------------------------------- SECTION TRACKING */
  const navLinks = $$('.site-nav__link');
  if ('IntersectionObserver' in window && navLinks.length) {
    const sections = $$('[data-section]');
    const spy = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          const id = entry.target.dataset.section;
          navLinks.forEach((link) => link.classList.toggle('is-active', link.dataset.nav === id));
        });
      },
      { rootMargin: '-45% 0px -50% 0px', threshold: 0 },
    );
    sections.forEach((s) => spy.observe(s));
  }

  /* ------------------------------------------------------- REVEAL ON SCROLL */
  const revealables = $$('.reveal');
  if ('IntersectionObserver' in window && !reduceMotion) {
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-in');
            io.unobserve(entry.target);
          }
        });
      },
      { rootMargin: '0px 0px -12% 0px', threshold: 0.08 },
    );
    revealables.forEach((el) => io.observe(el));
  } else {
    revealables.forEach((el) => el.classList.add('is-in'));
  }

  /* ------------------------------------------------------- SKILL / LANG BARS */
  const bars = $$('.skill__fill, .lang__fill');
  if ('IntersectionObserver' in window) {
    const bio = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          const el = entry.target;
          const level = Math.max(0, Math.min(100, Number(el.dataset.level) || 0));
          window.requestAnimationFrame(() => {
            el.style.width = level + '%';
          });
          bio.unobserve(el);
        });
      },
      { threshold: 0.4 },
    );
    bars.forEach((b) => bio.observe(b));
  } else {
    bars.forEach((b) => (b.style.width = (Number(b.dataset.level) || 0) + '%'));
  }

  /* ----------------------------------------------------------- COUNTERS */
  const counters = $$('.count');
  const toFa = (n) => String(n).replace(/[0-9]/g, (d) => '۰۱۲۳۴۵۶۷۸۹'[Number(d)]);

  function runCounter(el) {
    const target = Number(el.dataset.count) || 0;
    if (reduceMotion) {
      el.textContent = toFa(target);
      return;
    }
    const duration = 1200;
    const start = performance.now();
    function tick(now) {
      const p = Math.min(1, (now - start) / duration);
      const eased = 1 - Math.pow(1 - p, 3);
      el.textContent = toFa(Math.round(target * eased));
      if (p < 1) window.requestAnimationFrame(tick);
    }
    window.requestAnimationFrame(tick);
  }

  if ('IntersectionObserver' in window) {
    const cio = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            runCounter(entry.target);
            cio.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.6 },
    );
    counters.forEach((c) => cio.observe(c));
  } else {
    counters.forEach(runCounter);
  }

  /* ------------------------------------------------------- 3D TILT CARDS */
  if (!isTouch && !reduceMotion) {
    const cards = $$('[data-tilt]');
    const state = new WeakMap();

    cards.forEach((card) => {
      let frame = 0;

      function apply() {
        const s = state.get(card);
        if (!s) return;
        card.style.setProperty('--tilt-x', s.x.toFixed(2) + 'deg');
        card.style.setProperty('--tilt-y', s.y.toFixed(2) + 'deg');
        frame = 0;
      }

      card.addEventListener('pointermove', (e) => {
        const rect = card.getBoundingClientRect();
        const px = (e.clientX - rect.left) / rect.width;
        const py = (e.clientY - rect.top) / rect.height;
        const strength = isSmall() ? 3 : 6;
        state.set(card, { x: (0.5 - py) * strength, y: (px - 0.5) * strength });
        card.style.setProperty('--mx', (px * 100).toFixed(1) + '%');
        card.style.setProperty('--my', (py * 100).toFixed(1) + '%');
        if (!frame) frame = window.requestAnimationFrame(apply);
      });

      card.addEventListener('pointerleave', () => {
        state.set(card, { x: 0, y: 0 });
        card.style.setProperty('--mx', '50%');
        card.style.setProperty('--my', '0%');
        if (!frame) frame = window.requestAnimationFrame(apply);
      });
    });
  }

  /* -------------------------------------------- WORDMARK: tilt + scramble */
  const wordmark = doc.querySelector('.wordmark');
  const tiltEl = doc.getElementById('wordTilt');

  if (wordmark && tiltEl && !isTouch && !reduceMotion) {
    const hero = doc.querySelector('.hero');
    let frame = 0;
    let targetX = 0;
    let targetY = 0;
    let curX = 0;
    let curY = 0;

    function loop() {
      curX += (targetX - curX) * 0.09;
      curY += (targetY - curY) * 0.09;
      tiltEl.style.setProperty('--tilt-x', curX.toFixed(2) + 'deg');
      tiltEl.style.setProperty('--tilt-y', curY.toFixed(2) + 'deg');
      if (Math.abs(targetX - curX) > 0.01 || Math.abs(targetY - curY) > 0.01) {
        frame = window.requestAnimationFrame(loop);
      } else {
        frame = 0;
      }
    }

    (hero || doc).addEventListener('pointermove', (e) => {
      const cx = window.innerWidth / 2;
      const cy = window.innerHeight / 2;
      targetY = ((e.clientX - cx) / cx) * 9;
      targetX = ((cy - e.clientY) / cy) * 6;
      if (!frame) frame = window.requestAnimationFrame(loop);
    });

    const glyphs = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ#$%&*+<>/\\';
    const faces = $$('.wordmark__face', wordmark);
    const originals = faces.map((f) => f.textContent);
    let scrambling = false;

    function scramble() {
      if (scrambling || reduceMotion) return;
      scrambling = true;
      wordmark.classList.add('is-scrambling');
      let frameCount = 0;
      const total = 26;
      const timer = window.setInterval(() => {
        faces.forEach((face, i) => {
          const revealAt = 4 + i * 2.6;
          face.textContent = frameCount > revealAt ? originals[i] : glyphs[Math.floor(Math.random() * glyphs.length)];
        });
        frameCount += 1;
        if (frameCount > total) {
          window.clearInterval(timer);
          faces.forEach((face, i) => (face.textContent = originals[i]));
          wordmark.classList.remove('is-scrambling');
          scrambling = false;
        }
      }, 34);
    }

    window.setTimeout(scramble, 620);
    wordmark.addEventListener('pointerenter', scramble);
  }

  /* -------------------------------------------------- HERO PARTICLE FIELD */
  const canvas = doc.getElementById('heroParticles');
  if (canvas && !reduceMotion && !isSmall()) {
    const ctx = canvas.getContext('2d');
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    let particles = [];
    let width = 0;
    let height = 0;
    let raf = 0;
    let running = false;

    function resize() {
      const rect = canvas.getBoundingClientRect();
      width = rect.width;
      height = rect.height;
      canvas.width = Math.floor(width * dpr);
      canvas.height = Math.floor(height * dpr);
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      const count = Math.min(70, Math.floor((width * height) / 22000));
      particles = Array.from({ length: count }, () => ({
        x: Math.random() * width,
        y: Math.random() * height,
        z: Math.random() * 0.8 + 0.2,
        r: Math.random() * 1.6 + 0.4,
        vx: (Math.random() - 0.5) * 0.18,
        vy: (Math.random() - 0.5) * 0.18,
      }));
    }

    function draw() {
      ctx.clearRect(0, 0, width, height);
      for (let i = 0; i < particles.length; i += 1) {
        const p = particles[i];
        p.x += p.vx * p.z;
        p.y += p.vy * p.z;
        if (p.x < -20) p.x = width + 20;
        if (p.x > width + 20) p.x = -20;
        if (p.y < -20) p.y = height + 20;
        if (p.y > height + 20) p.y = -20;

        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r * p.z, 0, Math.PI * 2);
        ctx.fillStyle = i % 5 === 0 ? 'rgba(164,131,255,.55)' : 'rgba(126,240,255,.5)';
        ctx.globalAlpha = 0.25 + p.z * 0.5;
        ctx.fill();

        for (let j = i + 1; j < particles.length; j += 1) {
          const q = particles[j];
          const dx = p.x - q.x;
          const dy = p.y - q.y;
          const dist = dx * dx + dy * dy;
          if (dist < 15000) {
            ctx.globalAlpha = (1 - dist / 15000) * 0.16;
            ctx.strokeStyle = 'rgba(126,240,255,1)';
            ctx.lineWidth = 0.6;
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            ctx.lineTo(q.x, q.y);
            ctx.stroke();
          }
        }
      }
      ctx.globalAlpha = 1;
      raf = window.requestAnimationFrame(draw);
    }

    function start() {
      if (running) return;
      running = true;
      raf = window.requestAnimationFrame(draw);
    }
    function stop() {
      running = false;
      window.cancelAnimationFrame(raf);
    }

    resize();
    start();
    window.addEventListener('resize', resize, { passive: true });
    doc.addEventListener('visibilitychange', () => (doc.hidden ? stop() : start()));
    if ('IntersectionObserver' in window) {
      new IntersectionObserver((entries) => (entries[0].isIntersecting ? start() : stop()), { threshold: 0.05 }).observe(canvas);
    }
  }

  /* -------------------------------------------------------------- COPY */
  on('.copy-btn', 'click', async (e) => {
    const btn = e.currentTarget;
    const value = btn.dataset.copy || '';
    try {
      await navigator.clipboard.writeText(value);
    } catch {
      const tmp = doc.createElement('textarea');
      tmp.value = value;
      doc.body.appendChild(tmp);
      tmp.select();
      doc.execCommand('copy');
      tmp.remove();
    }
    btn.classList.add('is-done');
    window.setTimeout(() => btn.classList.remove('is-done'), 1600);
  });

  /* ------------------------------------------------------ CONTACT FORM */
  const form = doc.getElementById('contactForm');
  if (form) {
    const status = doc.getElementById('formStatus');
    const button = form.querySelector('button[type="submit"]');

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      status.className = 'form__status';
      status.textContent = '';

      const data = Object.fromEntries(new FormData(form).entries());
      let valid = true;
      ['name', 'email', 'message'].forEach((field) => {
        const input = form.elements[field];
        const ok = field === 'email' ? /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(String(data[field] || '')) : String(data[field] || '').trim().length > 1;
        input.classList.toggle('is-invalid', !ok);
        if (!ok) valid = false;
      });

      if (!valid) {
        status.textContent = 'لطفاً فیلدهای مشخص‌شده را کامل و درست پر کنید.';
        status.classList.add('is-error');
        return;
      }

      button.disabled = true;
      status.textContent = 'در حال ارسال…';
      try {
        const res = await fetch('/api/contact', {
          method: 'POST',
          headers: { 'content-type': 'application/json', accept: 'application/json' },
          body: JSON.stringify(data),
        });
        const payload = await res.json();
        if (!res.ok || !payload.ok) throw new Error(payload.error || 'خطای ناشناخته');
        status.textContent = payload.message || 'پیام شما ثبت شد. به‌زودی پاسخ می‌دهم.';
        status.classList.add('is-ok');
        form.reset();
      } catch (err) {
        status.textContent = err.message || 'ارسال پیام ناموفق بود. دوباره تلاش کنید.';
        status.classList.add('is-error');
      } finally {
        button.disabled = false;
      }
    });
  }

  /* ------------------------------------------- PROJECT DETAILS (MODAL) */
  const modals = $$('[data-project-modal]');

  if (modals.length) {
    let openModal = null;
    let lastFocus = null;
    let scrollLocked = false;

    const isHidden = (el) => el.hidden || el.getAttribute('aria-hidden') === 'true';
    const setHidden = (el, value) => {
      el.hidden = value;
      if (value) el.setAttribute('aria-hidden', 'true');
      else el.removeAttribute('aria-hidden');
    };

    function lockScroll(on) {
      if (scrollLocked === on) return;
      scrollLocked = on;
      doc.body.style.overflow = on ? 'hidden' : '';
    }

    function openProjectModal(id) {
      const target = modals.find((m) => m.dataset.projectModal === String(id));
      if (!target) return false;
      lastFocus = doc.activeElement;
      if (openModal && openModal !== target) setHidden(openModal, true);
      setHidden(target, false);
      openModal = target;
      lockScroll(true);
      const focusable = target.querySelector('.modal__close') || target.querySelector('a, button');
      if (focusable) focusable.focus({ preventScroll: true });
      return true;
    }

    function closeProjectModal() {
      if (!openModal) return;
      setHidden(openModal, true);
      openModal = null;
      lockScroll(false);
      if (lastFocus && typeof lastFocus.focus === 'function') lastFocus.focus({ preventScroll: true });
    }

    // دکمه‌های «جزئیات» — با delegation تا حتی بعد از رندر مجدد هم کار کنند
    doc.addEventListener('click', (e) => {
      const trigger = e.target.closest ? e.target.closest('[data-project-open]') : null;
      if (!trigger) return;
      e.preventDefault();
      openProjectModal(trigger.dataset.projectOpen);
    });

    // بستن با کلیک روی پس‌زمینه یا دکمه بستن
    modals.forEach((modal) => {
      modal.addEventListener('click', (e) => {
        if (e.target.closest('[data-modal-close]')) closeProjectModal();
      });
    });

    doc.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && openModal) closeProjectModal();
    });

    // اگر با hash وارد صفحه شد (مثلاً #project-3) مودال مربوطه باز شود
    const hashMatch = /^#project-(d+)$/.exec(window.location.hash || '');
    if (hashMatch) window.setTimeout(() => openProjectModal(hashMatch[1]), 400);
  }


  /* --------------------------------------------------------- SMOOTH NAV */
  $$('a[href^="#"]').forEach((link) => {
    link.addEventListener('click', (e) => {
      const id = link.getAttribute('href');
      if (!id || id === '#') return;
      const target = doc.querySelector(id);
      if (!target) return;
      e.preventDefault();
      const top = target.getBoundingClientRect().top + window.scrollY - (isSmall() ? 70 : 88);
      window.scrollTo({ top, behavior: reduceMotion ? 'auto' : 'smooth' });
      history.replaceState(null, '', id);
    });
  });

  root.classList.add('ready');
})();
