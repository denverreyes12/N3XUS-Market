/* ==========================================================================
   N3XUS Market — storefront JavaScript (one file, no libraries).
   Every feature here is an ENHANCEMENT: all forms and links also work
   without JavaScript, because the PHP pages handle normal form posts too.

   Sections:
     1. Helpers (fetch wrapper with CSRF token, toasts)
     2. Dialogs, dropdowns, confirm prompts
     3. Navigation + reveal-on-scroll
     4. Theme switch + effects: cursor ring, particles, card shine, count-up
     5. Cart (drawer, add/remove via api/cart.php)
     6. Wishlist, quick view, reviews, order status
     7. Forms: password visibility/rules, live email check
     8. Live product search (api/products.php)
   ========================================================================== */
(function () {
  'use strict';

  // ---------------------------------------------------------------- 1. Helpers
  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
  const BASE = document.body.dataset.baseUrl || '/';
  const CSRF = () => ($('meta[name="csrf-token"]') || {}).content || '';
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = window.matchMedia('(pointer: fine) and (hover: hover)').matches;

  /** fetch() wrapper: same-origin, sends the CSRF token, always resolves to {ok, status, body}. */
  async function api(path, { method = 'GET', data = null } = {}) {
    const opts = {
      method,
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-Token': CSRF() },
    };
    if (data) {
      const body = new URLSearchParams();
      Object.entries(data).forEach(([k, v]) => body.append(k, v));
      body.append('csrf_token', CSRF());
      opts.body = body;
    }
    try {
      const res = await fetch(BASE + path, opts);
      let body = null;
      try { body = await res.json(); } catch (_) { body = { success: false, message: 'Unexpected server response.' }; }
      return { ok: res.ok && body && body.success, status: res.status, body };
    } catch (err) {
      return { ok: false, status: 0, body: { success: false, message: 'Network error. Check your connection and try again.' } };
    }
  }

  /** Show a toast. Text is inserted with textContent, never as HTML (XSS-safe). */
  function toast(message, type = 'success') {
    const region = $('#toast-region');
    if (!region) return;
    const el = document.createElement('div');
    el.className = 'toast toast-' + type;
    el.setAttribute('data-toast', '');
    const p = document.createElement('p');
    p.className = 'flex-1';
    p.textContent = message;
    const close = document.createElement('button');
    close.type = 'button';
    close.className = 'toast-close';
    close.setAttribute('aria-label', 'Dismiss message');
    close.setAttribute('data-toast-close', '');
    close.textContent = '×';
    el.append(p, close);
    region.appendChild(el);
    scheduleDismiss(el, type === 'error' ? 8000 : 4500);
  }

  function dismissToast(el) {
    if (!el || el.classList.contains('is-leaving')) return;
    el.classList.add('is-leaving');
    setTimeout(() => el.remove(), 200);
  }
  function scheduleDismiss(el, ms) { setTimeout(() => dismissToast(el), ms); }

  // Toasts printed by PHP (flash messages)
  $$('[data-toast]').forEach((el) => scheduleDismiss(el, el.classList.contains('toast-error') ? 9000 : 6000));
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-toast-close]');
    if (btn) dismissToast(btn.closest('[data-toast]'));
  });

  function setLoading(btn, loading) {
    if (!btn) return;
    btn.dataset.loading = loading ? 'true' : 'false';
    btn.disabled = loading;
    btn.setAttribute('aria-busy', loading ? 'true' : 'false');
  }

  // ------------------------------------------------- 2. Dialogs + dropdowns
  // Native <dialog>: showModal() traps focus, Esc closes, focus returns to the opener.
  function openDialog(id) {
    const dlg = document.getElementById(id);
    if (dlg && !dlg.open) dlg.showModal();
    return dlg;
  }

  document.addEventListener('click', (e) => {
    const opener = e.target.closest('[data-dialog-open]');
    if (opener) {
      e.preventDefault();
      openDialog(opener.dataset.dialogOpen);
      return;
    }
    const closer = e.target.closest('[data-dialog-close]');
    if (closer) {
      const dlg = closer.closest('dialog');
      if (dlg) dlg.close();
    }
  });

  // Clicking the dark backdrop (outside the dialog box) closes it.
  $$('dialog').forEach((dlg) => {
    dlg.addEventListener('click', (e) => {
      if (e.target !== dlg) return;
      const r = dlg.getBoundingClientRect();
      const inside = e.clientX >= r.left && e.clientX <= r.right && e.clientY >= r.top && e.clientY <= r.bottom;
      if (!inside) dlg.close();
    });
  });

  // <details> dropdowns: close on outside click and Esc
  document.addEventListener('click', (e) => {
    $$('details[data-dropdown][open]').forEach((d) => { if (!d.contains(e.target)) d.removeAttribute('open'); });
  });
  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    $$('details[data-dropdown][open]').forEach((d) => { d.removeAttribute('open'); const s = $('summary', d); if (s) s.focus(); });
  });

  // Destructive actions: <form data-confirm="Delete this product?">
  let pendingConfirmForm = null;
  document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!form.matches('form[data-confirm]') || form.dataset.confirmed === '1') return;
    e.preventDefault();
    const dlg = $('#confirm-dialog');
    if (!dlg) { if (window.confirm(form.dataset.confirm)) { form.dataset.confirmed = '1'; form.submit(); } return; }
    pendingConfirmForm = form;
    $('[data-confirm-message]', dlg).textContent = form.dataset.confirm;
    const ok = $('[data-confirm-ok]', dlg);
    ok.textContent = form.dataset.confirmLabel || 'Confirm';
    dlg.showModal();
    ok.focus();
  }, true);
  document.addEventListener('click', (e) => {
    if (!e.target.closest('[data-confirm-ok]') || !pendingConfirmForm) return;
    const form = pendingConfirmForm;
    pendingConfirmForm = null;
    $('#confirm-dialog').close();
    form.dataset.confirmed = '1';
    if (form.requestSubmit) form.requestSubmit(); else form.submit();
  });

  // ------------------------------------------------- 3. Navigation + reveal
  const nav = $('#site-nav');
  if (nav && !nav.classList.contains('is-solid')) {
    const onScroll = () => nav.classList.toggle('is-scrolled', window.scrollY > 40);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  const reveals = $$('.reveal');
  // Cards in the same grid fade in one after another (small stagger, capped).
  reveals.forEach((el) => {
    if (!el.parentElement || el.classList.contains('reveal-stagger')) return;
    const sibs = Array.from(el.parentElement.children).filter((c) => c.classList.contains('reveal'));
    if (sibs.length > 1) el.style.transitionDelay = (sibs.indexOf(el) % 8) * 60 + 'ms';
  });
  $$('.reveal-stagger').forEach((list) => Array.from(list.children).forEach((c, i) => { if (!c.style.getPropertyValue('--i')) c.style.setProperty('--i', i); }));
  if (reduceMotion || !('IntersectionObserver' in window)) {
    reveals.forEach((el) => el.classList.add('is-visible'));
  } else {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => { if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); } });
    }, { rootMargin: '0px 0px -8% 0px' });
    reveals.forEach((el) => io.observe(el));
  }

  // ------------------------------------------------- 4. Theme switch
  const themeMeta = $('meta[name="theme-color"]');
  const syncThemeButtons = () => {
    const light = document.documentElement.dataset.theme === 'light';
    $$('[data-theme-toggle]').forEach((b) => {
      b.setAttribute('aria-pressed', light ? 'true' : 'false');
      b.setAttribute('aria-label', light ? 'Switch to dark theme' : 'Switch to light theme');
    });
    if (themeMeta) themeMeta.setAttribute('content', light ? '#cfeeff' : '#030e22');
  };
  syncThemeButtons();
  document.addEventListener('click', (e) => {
    if (!e.target.closest('[data-theme-toggle]')) return;
    const next = document.documentElement.dataset.theme === 'light' ? 'dark' : 'light';
    document.documentElement.dataset.theme = next;
    try { localStorage.setItem('n3-theme', next); } catch (_) {}
    syncThemeButtons();
    document.dispatchEvent(new CustomEvent('n3:themechange', { detail: next }));
  });
  const accentRgb = () => (getComputedStyle(document.documentElement).getPropertyValue('--rgb-accent').trim() || '91 140 255').split(/\s+/).join(',');

  // Team cards (About page): tilt in 3D toward the pointer
  if (finePointer && !reduceMotion) {
    $$('[data-tilt]').forEach((card) => {
      card.addEventListener('pointermove', (e) => {
        const r = card.getBoundingClientRect();
        const px = (e.clientX - r.left) / r.width - 0.5, py = (e.clientY - r.top) / r.height - 0.5;
        card.classList.add('is-tilting');
        card.style.setProperty('--ry', (px * 16).toFixed(2) + 'deg');
        card.style.setProperty('--rx', (-py * 12).toFixed(2) + 'deg');
      });
      card.addEventListener('pointerleave', () => {
        card.classList.remove('is-tilting');
        card.style.setProperty('--rx', '0deg'); card.style.setProperty('--ry', '0deg');
      });
    });
  }

  // ------------------------------------------------- 4b. Effects (desktop only)
  const effectsAllowed = finePointer && !reduceMotion && window.innerWidth >= 1024 && !document.body.classList.contains('no-effects');

  if (effectsAllowed) {
    // Cursor ring: a decoration that trails the NATIVE cursor, which always stays visible.
    // (BUG-001: the old version hid the real cursor, and it vanished over dialogs.)
    const ring = document.createElement('div');
    ring.className = 'cursor-ring';
    ring.setAttribute('aria-hidden', 'true');
    document.body.append(ring);
    let mx = -100, my = -100, rx = -100, ry = -100, raf = null;
    const loop = () => {
      rx += (mx - rx) * 0.2; ry += (my - ry) * 0.2;
      ring.style.transform = `translate3d(${rx}px, ${ry}px, 0)`;
      raf = (Math.abs(mx - rx) > 0.3 || Math.abs(my - ry) > 0.3) ? requestAnimationFrame(loop) : null;
    };
    document.addEventListener('mousemove', (e) => { mx = e.clientX; my = e.clientY; ring.classList.add('is-active'); if (!raf) raf = requestAnimationFrame(loop); }, { passive: true });
    document.addEventListener('mouseover', (e) => {
      ring.classList.toggle('is-hover', !!e.target.closest('a, button, summary, [role="button"], select, label, .pay-option, .dropzone'));
    });
    document.documentElement.addEventListener('mouseleave', () => ring.classList.remove('is-active'));

    // Product cards: a soft light follows the pointer
    document.addEventListener('pointermove', (e) => {
      const card = e.target.closest && e.target.closest('.product-card');
      if (!card) return;
      const r = card.getBoundingClientRect();
      card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
      card.style.setProperty('--my', (e.clientY - r.top) + 'px');
    }, { passive: true });

    // Hero art drifts a little with the mouse (parallax)
    const heroArt = $('.hero-art');
    if (heroArt) {
      document.addEventListener('mousemove', (e) => {
        const dx = (e.clientX / window.innerWidth - 0.5) * 18, dy = (e.clientY / window.innerHeight - 0.5) * 12;
        heroArt.style.transform = `translate(${dx}px, ${dy}px)`;
      }, { passive: true });
    }

    // Particle network: capped particle count, paused when the tab is hidden.
    const canvas = document.createElement('canvas');
    canvas.id = 'tech-particles';
    canvas.setAttribute('aria-hidden', 'true');
    document.body.prepend(canvas);
    const ctx = canvas.getContext('2d');
    let particles = [], running = true, rgb = accentRgb();
    document.addEventListener('n3:themechange', () => { rgb = accentRgb(); });
    const LINK = 120;
    const resize = () => {
      canvas.width = window.innerWidth; canvas.height = window.innerHeight;
      const count = Math.min(60, Math.floor((canvas.width * canvas.height) / 30000));
      particles = Array.from({ length: count }, () => ({
        x: Math.random() * canvas.width, y: Math.random() * canvas.height,
        dx: (Math.random() - 0.5) * 0.3, dy: (Math.random() - 0.5) * 0.3, r: Math.random() * 1.4 + 0.4,
      }));
    };
    const frame = () => {
      if (!running) return;
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      for (const p of particles) {
        p.x += p.dx; p.y += p.dy;
        if (p.x < 0 || p.x > canvas.width) p.dx *= -1;
        if (p.y < 0 || p.y > canvas.height) p.dy *= -1;
        ctx.beginPath(); ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2); ctx.fillStyle = `rgba(${rgb},0.5)`; ctx.fill();
      }
      ctx.lineWidth = 0.5;
      for (let a = 0; a < particles.length; a++) {
        for (let b = a + 1; b < particles.length; b++) {
          const dx = particles[a].x - particles[b].x, dy = particles[a].y - particles[b].y;
          const d = Math.sqrt(dx * dx + dy * dy);
          if (d < LINK) {
            ctx.strokeStyle = `rgba(${rgb},${(1 - d / LINK) * 0.35})`;
            ctx.beginPath(); ctx.moveTo(particles[a].x, particles[a].y); ctx.lineTo(particles[b].x, particles[b].y); ctx.stroke();
          }
        }
      }
      requestAnimationFrame(frame);
    };
    let resizeTimer;
    window.addEventListener('resize', () => { clearTimeout(resizeTimer); resizeTimer = setTimeout(resize, 200); });
    document.addEventListener('visibilitychange', () => { running = !document.hidden; if (running) requestAnimationFrame(frame); });
    resize();
    requestAnimationFrame(frame);
  }

  // Count-up numbers (homepage stats). The real number is already in the HTML.
  const counters = $$('[data-count-to]');
  if (counters.length && !reduceMotion && 'IntersectionObserver' in window) {
    const fmt = new Intl.NumberFormat('en-US');
    const cio = new IntersectionObserver((entries) => entries.forEach((en) => {
      if (!en.isIntersecting) return;
      cio.unobserve(en.target);
      const el = en.target, to = parseInt(el.dataset.countTo, 10) || 0, start = performance.now(), dur = 1400;
      const step = (now) => {
        const t = Math.min(1, (now - start) / dur), eased = 1 - Math.pow(1 - t, 3);
        el.textContent = fmt.format(Math.round(to * eased));
        if (t < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    }), { threshold: 0.6 });
    counters.forEach((c) => cio.observe(c));
  }

  // (Optional) hero video: never autoplay for reduced-motion users or on small screens (saves mobile data).
  $$('video[data-hero-video]').forEach((v) => {
    if (reduceMotion || window.innerWidth < 768) { v.removeAttribute('autoplay'); v.pause(); v.remove(); return; }
    const src = v.dataset.src;
    if (src && !v.src) { v.src = src; v.play().catch(() => {}); }
  });

  // ------------------------------------------------- 5. Cart
  function updateCartBadge(count) {
    $$('[data-cart-count]').forEach((b) => {
      const changed = b.textContent !== String(count);
      b.textContent = count; b.hidden = count < 1;
      if (changed && !reduceMotion) { b.classList.remove('is-bumped'); void b.offsetWidth; b.classList.add('is-bumped'); }
    });
    $$('[data-cart-open]').forEach((a) => a.setAttribute('aria-label', `Cart, ${count} item${count === 1 ? '' : 's'}`));
  }

  function renderCartDrawer(cart) {
    const box = $('[data-cart-items]');
    if (!box) return;
    box.replaceChildren();
    if (!cart.items.length) {
      const empty = document.createElement('div');
      empty.className = 'empty-state mt-4';
      const h = document.createElement('h3'); h.textContent = 'Your cart is empty';
      const p = document.createElement('p'); p.textContent = 'Browse the catalogue and add a pack you like.';
      const a = document.createElement('a'); a.href = BASE + 'products.php'; a.className = 'btn btn-secondary mt-2'; a.textContent = 'Browse products';
      empty.append(h, p, a);
      box.appendChild(empty);
    } else {
      const list = document.createElement('ul');
      list.className = 'space-y-3';
      cart.items.forEach((item) => {
        const li = document.createElement('li');
        li.className = 'flex items-center gap-3 rounded-xl border border-white/10 bg-white/[0.03] p-2.5';
        const img = document.createElement('img');
        img.src = item.image; img.alt = ''; img.width = 64; img.height = 48; img.loading = 'lazy';
        img.className = 'h-12 w-16 shrink-0 rounded-lg object-cover';
        const info = document.createElement('div');
        info.className = 'min-w-0 flex-1';
        const name = document.createElement('a');
        name.href = item.url; name.className = 'block truncate text-sm font-medium text-white hover:text-y2k-light'; name.textContent = item.name;
        const meta = document.createElement('p');
        meta.className = 'text-xs text-ink-faint'; meta.textContent = item.category + ' · ' + item.price_label;
        info.append(name, meta);
        const rm = document.createElement('button');
        rm.type = 'button'; rm.className = 'btn btn-ghost btn-icon btn-sm shrink-0'; rm.dataset.cartRemove = item.id;
        rm.setAttribute('aria-label', 'Remove ' + item.name + ' from cart');
        rm.innerHTML = '<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>';
        li.append(img, info, rm);
        list.appendChild(li);
      });
      box.appendChild(list);
    }
    const sub = $('[data-cart-subtotal]');
    if (sub) sub.textContent = cart.subtotal_label;
    const checkout = $('[data-cart-checkout]');
    if (checkout) {
      checkout.classList.toggle('pointer-events-none', !cart.items.length);
      checkout.setAttribute('aria-disabled', cart.items.length ? 'false' : 'true');
      checkout.tabIndex = cart.items.length ? 0 : -1;
    }
    updateCartBadge(cart.count);
  }

  async function loadCart() {
    const res = await api('api/cart.php');
    if (res.ok) renderCartDrawer(res.body.data);
    else {
      const box = $('[data-cart-items]');
      if (box) { box.replaceChildren(); const p = document.createElement('p'); p.className = 'alert alert-error'; p.textContent = res.body.message; box.appendChild(p); }
    }
  }

  document.addEventListener('click', (e) => {
    const opener = e.target.closest('[data-cart-open]');
    if (!opener || !$('#cart-drawer')) return;
    e.preventDefault();
    openDialog('cart-drawer');
    loadCart();
  });

  document.addEventListener('click', async (e) => {
    const rm = e.target.closest('[data-cart-remove]');
    if (!rm) return;
    setLoading(rm, true);
    const res = await api('api/cart.php', { method: 'POST', data: { action: 'remove', product_id: rm.dataset.cartRemove } });
    setLoading(rm, false);
    if (res.ok) {
      renderCartDrawer(res.body.data);
      toast(res.body.message, 'info');
      if (document.body.classList.contains('page-cart')) window.location.reload();
    } else toast(res.body.message, 'error');
  });

  /** Add to cart. Used by forms with [data-cart-add] and by the quick-view button. */
  async function addToCart(productId, btn) {
    setLoading(btn, true);
    const res = await api('api/cart.php', { method: 'POST', data: { action: 'add', product_id: productId } });
    setLoading(btn, false);
    if (res.ok) {
      updateCartBadge(res.body.data.count);
      toast(res.body.message, 'success');
      if (btn) {
        btn.dataset.added = 'true';
        const label = btn.querySelector('[data-btn-label]');
        if (label) label.textContent = 'In cart';
      }
    } else {
      toast(res.body.message, 'error');
    }
    return res.ok;
  }

  document.addEventListener('submit', (e) => {
    const form = e.target.closest('form[data-cart-add]');
    if (!form) return;
    e.preventDefault();
    addToCart(form.querySelector('[name="product_id"]').value, form.querySelector('button[type="submit"]'));
  });

  // ------------------------------------------------- 6. Wishlist, quick view, reviews
  document.addEventListener('submit', async (e) => {
    const form = e.target.closest('form[data-wishlist]');
    if (!form) return;
    e.preventDefault();
    const btn = form.querySelector('button');
    if (document.body.dataset.loggedIn !== '1') {
      window.location.href = BASE + 'login.php?redirect=' + encodeURIComponent(window.location.pathname.replace(BASE, '') + window.location.search);
      return;
    }
    setLoading(btn, true);
    const res = await api('api/wishlist.php', { method: 'POST', data: { product_id: form.querySelector('[name="product_id"]').value } });
    setLoading(btn, false);
    if (res.ok) {
      const on = res.body.data.in_wishlist;
      $$(`form[data-wishlist] [name="product_id"][value="${form.querySelector('[name="product_id"]').value}"]`).forEach((input) => {
        const b = input.closest('form').querySelector('button');
        b.setAttribute('aria-pressed', on ? 'true' : 'false');
        b.setAttribute('aria-label', (on ? 'Remove from' : 'Save to') + ' wishlist');
        const label = b.querySelector('[data-btn-label]');
        if (label) label.textContent = on ? 'Saved' : 'Save';
      });
      toast(res.body.message, on ? 'success' : 'info');
    } else toast(res.body.message, 'error');
  });

  let quickViewProductId = null;
  document.addEventListener('click', async (e) => {
    const trigger = e.target.closest('[data-quick-view]');
    if (!trigger) return;
    e.preventDefault();
    const dlg = openDialog('quick-view');
    if (!dlg) return;
    $('[data-qv-title]', dlg).textContent = 'Loading…';
    ['[data-qv-category]', '[data-qv-price]', '[data-qv-desc]', '[data-qv-software]', '[data-qv-rating]'].forEach((s) => { $(s, dlg).textContent = ''; });
    $('[data-qv-included]', dlg).replaceChildren();
    const img = $('[data-qv-image]', dlg); img.removeAttribute('src'); img.alt = '';
    const res = await api('api/product.php?slug=' + encodeURIComponent(trigger.dataset.quickView));
    if (!res.ok) { $('[data-qv-title]', dlg).textContent = res.body.message; return; }
    const p = res.body.data;
    quickViewProductId = p.id;
    img.src = p.image; img.alt = p.name + ' preview';
    $('[data-qv-category]', dlg).textContent = p.category;
    $('[data-qv-title]', dlg).textContent = p.name;
    $('[data-qv-price]', dlg).textContent = p.price_label;
    $('[data-qv-desc]', dlg).textContent = p.short_desc;
    $('[data-qv-rating]', dlg).textContent = p.review_count ? `★ ${p.rating.toFixed(1)} · ${p.review_count} review${p.review_count === 1 ? '' : 's'}` : 'No reviews yet';
    $('[data-qv-software]', dlg).textContent = p.software ? 'Works with: ' + p.software : '';
    p.included.slice(0, 4).forEach((line) => { const li = document.createElement('li'); li.textContent = '• ' + line; $('[data-qv-included]', dlg).appendChild(li); });
    $('[data-qv-link]', dlg).href = p.url;
    // Already bought (or waiting for payment check)? Show that instead of "Add to cart".
    const qvState = $('[data-qv-state]', dlg), qvBtn = $('[data-qv-add]', dlg);
    qvBtn.hidden = !!p.state || qvBtn.hasAttribute('data-admin-hide'); // admins can't buy
    qvState.hidden = !p.state;
    qvState.textContent = p.state === 'owned' ? 'Owned · Download' : p.state === 'pending' ? 'Payment being verified' : '';
    const qvLabel = $('[data-btn-label]', qvBtn); if (qvLabel) qvLabel.textContent = 'Add to cart';
  });
  const qvAdd = $('[data-qv-add]');
  if (qvAdd) qvAdd.addEventListener('click', async () => {
    if (quickViewProductId && await addToCart(quickViewProductId, qvAdd)) $('#quick-view').close();
  });

  // Review form (product page): enhanced submit, falls back to normal POST
  const reviewForm = $('form[data-review-form]');
  if (reviewForm) reviewForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = reviewForm.querySelector('button[type="submit"]');
    const data = Object.fromEntries(new FormData(reviewForm).entries());
    delete data.csrf_token;
    setLoading(btn, true);
    const res = await api('api/review.php', { method: 'POST', data });
    setLoading(btn, false);
    const out = $('[data-review-errors]', reviewForm);
    if (res.ok) { window.location.hash = 'reviews'; window.location.reload(); }
    else if (out) { out.hidden = false; out.textContent = Object.values(res.body.data?.errors || {})[0] || res.body.message; }
  });
  // Review helpful voting: AJAX submit with normal POST fallback
  document.addEventListener('submit', async (e) => {
    const form = e.target.closest('form[data-review-vote-form]');
    if (!form) return;

    e.preventDefault();

    const btn = form.querySelector('button[type="submit"]');
    const data = Object.fromEntries(new FormData(form).entries());
    delete data.csrf_token;

    setLoading(btn, true);
    const res = await api('api/review-vote.php', { method: 'POST', data });
    setLoading(btn, false);

    if (res.ok) {
      toast(res.body.message || 'Your vote was saved.', 'success');
      setTimeout(() => window.location.reload(), 700);
    } else if (res.status === 401 && res.body.data?.login_url) {
      window.location.href = res.body.data.login_url;
    } else {
      toast(res.body.message || 'Could not save your vote.', 'error');
    }
  });

  // "Check status" buttons for pending orders (api/order-status.php)
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-order-status]');
    if (!btn) return;
    setLoading(btn, true);
    const res = await api('api/order-status.php?order_no=' + encodeURIComponent(btn.dataset.orderStatus));
    setLoading(btn, false);
    if (!res.ok) { toast(res.body.message, 'error'); return; }
    const status = res.body.data.status;
    if (status !== btn.dataset.current) { toast('Order status changed to ' + status + '. Reloading…', 'success'); setTimeout(() => window.location.reload(), 900); }
    else toast('Still ' + status + '. An admin verifies payments shortly after checkout.', 'info');
  });

  // ------------------------------------------------- 7. Form helpers
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-toggle-password]');
    if (!btn) return;
    const input = btn.closest('.input-group').querySelector('input');
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.setAttribute('aria-pressed', show ? 'true' : 'false');
    btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
  });

  // Live password checklist (the SAME rules are enforced again in PHP)
  $$('[data-password-rules]').forEach((list) => {
    const input = document.getElementById(list.dataset.passwordRules);
    const confirm = list.dataset.confirm ? document.getElementById(list.dataset.confirm) : null;
    if (!input) return;
    const rules = {
      len: (v) => v.length >= 8, upper: (v) => /[A-Z]/.test(v), lower: (v) => /[a-z]/.test(v), num: (v) => /\d/.test(v),
      match: (v) => !!confirm && v.length > 0 && v === confirm.value,
    };
    const check = () => {
      $$('[data-rule]', list).forEach((li) => {
        const ok = rules[li.dataset.rule](input.value);
        li.dataset.ok = ok ? 'true' : 'false';
        li.classList.toggle('text-success', ok);
        li.classList.toggle('text-ink-faint', !ok);
      });
    };
    input.addEventListener('input', check);
    if (confirm) confirm.addEventListener('input', check);
    check();
  });

  // Live "email already registered" check (api/check-email.php)
  $$('input[data-check-email]').forEach((input) => {
    const out = document.getElementById(input.dataset.checkEmail);
    let timer;
    input.addEventListener('input', () => {
      clearTimeout(timer);
      if (out) { out.textContent = ''; out.className = 'help'; }
      const v = input.value.trim();
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) return;
      timer = setTimeout(async () => {
        const res = await api('api/check-email.php?email=' + encodeURIComponent(v));
        if (!out || !res.body || !res.body.data) return;
        if (res.body.data.available) { out.textContent = 'Email is available.'; out.className = 'help text-success'; }
        else { out.textContent = 'This email is already registered. Log in instead?'; out.className = 'field-error'; }
      }, 400);
    });
  });

  // Character counters: <textarea data-maxlength-counter="id">
  $$('[data-counter]').forEach((field) => {
    const out = document.getElementById(field.dataset.counter);
    const max = parseInt(field.getAttribute('maxlength'), 10);
    const update = () => { if (out) out.textContent = `${field.value.length} / ${max}`; };
    field.addEventListener('input', update); update();
  });

  // Checkout: switch the account details + reference hint with the payment method
  $$('input[data-ref-hint]').forEach((radio) => radio.addEventListener('change', () => {
    const out = $('[data-ref-hint-out]');
    if (out) out.textContent = radio.dataset.refHint;
    $$('[data-pay-account]').forEach((box) => { box.hidden = box.dataset.payAccount !== radio.value; });
    const payerLabel = $('[data-payer-label]');
    if (payerLabel) payerLabel.textContent = radio.value === 'bank' ? 'Your account number' : 'Your mobile number';
  }));

  // Copy buttons (account numbers)
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-copy]');
    if (!btn) return;
    try { await navigator.clipboard.writeText(btn.dataset.copy); toast('Copied ' + btn.dataset.copy, 'success'); }
    catch (_) { toast('Copy failed. Select the number and copy it manually.', 'error'); }
  });

  // Back button: return to the previous page of this site when there is one; otherwise the
  // link's own href (a sensible parent page) is followed.
  document.addEventListener('click', (e) => {
    const back = e.target.closest('[data-back]');
    if (!back || e.metaKey || e.ctrlKey || e.shiftKey) return;
    let ref = null;
    try { ref = document.referrer ? new URL(document.referrer) : null; } catch (_) { ref = null; }
    const sameSite = ref && ref.origin === window.location.origin;
    const samePage = ref && ref.pathname + ref.search === window.location.pathname + window.location.search;
    if (sameSite && !samePage && window.history.length > 1) { e.preventDefault(); window.history.back(); }
  });

  // First download of an item unlocks rating it: refresh the order page once the download has started.
  $$('[data-refresh-after-download]').forEach((a) => a.addEventListener('click', () => {
    setTimeout(() => window.location.reload(), 1800);
  }));

  // Receipt drop zone: preview the chosen image, accept drag & drop
  $$('[data-dropzone]').forEach((zone) => {
    const input = $('input[type="file"]', zone);
    const preview = $('[data-dropzone-preview]', zone);
    const empty = $('[data-dropzone-empty]', zone);
    const nameOut = $('[data-dropzone-name]', zone);
    const show = () => {
      const file = input.files && input.files[0];
      if (!file) return;
      if (!/^image\/(jpeg|png|webp)$/.test(file.type)) { toast('Choose a JPG, PNG or WebP image.', 'error'); input.value = ''; return; }
      if (file.size > 5 * 1024 * 1024) { toast('That image is larger than 5 MB.', 'error'); input.value = ''; return; }
      if (preview.src.startsWith('blob:')) URL.revokeObjectURL(preview.src);
      preview.src = URL.createObjectURL(file); preview.alt = 'Preview of ' + file.name; preview.hidden = false;
      empty.hidden = true; nameOut.hidden = false; nameOut.textContent = file.name + ' · click to change';
      input.removeAttribute('aria-invalid');
    };
    input.addEventListener('change', show);
    ['dragenter', 'dragover'].forEach((t) => zone.addEventListener(t, (e) => { e.preventDefault(); zone.classList.add('is-dragging'); }));
    ['dragleave', 'drop'].forEach((t) => zone.addEventListener(t, (e) => { e.preventDefault(); zone.classList.remove('is-dragging'); }));
    zone.addEventListener('drop', (e) => {
      if (!e.dataTransfer || !e.dataTransfer.files.length) return;
      const dt = new DataTransfer(); dt.items.add(e.dataTransfer.files[0]); input.files = dt.files; show();
    });
  });

  // Prevent double submits on normal forms
  document.addEventListener('submit', (e) => {
    const form = e.target;
    if (e.defaultPrevented || form.dataset.noLock !== undefined) return;
    const btn = form.querySelector('button[type="submit"]:not([data-no-lock])');
    if (btn) setTimeout(() => setLoading(btn, true), 0);
  });

  // ------------------------------------------------- 8. Live product search
  // The form works without JS (normal GET). With JS, results update as you type.
  // Cards come back from api/products.php already rendered (and escaped) by the same
  // PHP partial the page uses, so owned / wishlist states always match.
  const filterForm = $('#catalog-filters');
  const grid = $('#product-results');
  if (filterForm && grid) {
    let timer, seqCounter = 0;
    const countEl = $('#result-count');
    const pager = $('#product-pagination');
    const empty = $('#no-results');

    const run = async () => {
      const params = new URLSearchParams(new FormData(filterForm));
      [...params.keys()].forEach((k) => { if (!params.get(k) || (k === 'sort' && params.get(k) === 'newest')) params.delete(k); });
      const seq = ++seqCounter;
      grid.setAttribute('aria-busy', 'true');
      const res = await api('api/products.php?' + params.toString());
      if (seq !== seqCounter) return; // a newer search started: ignore this answer
      grid.setAttribute('aria-busy', 'false');
      if (!res.ok) { toast(res.body.message, 'error'); return; }
      const d = res.body.data;
      grid.innerHTML = d.html;
      $$('.reveal', grid).forEach((el) => el.classList.add('is-visible'));
      if (empty) empty.hidden = d.total > 0;
      grid.hidden = d.total === 0;
      if (countEl) countEl.textContent = d.total === 1 ? '1 product' : `${d.total} products`;
      if (pager) pager.innerHTML = d.pagination_html;
      // Keep the search text when switching category.
      $$('[data-category-chip]').forEach((chip) => {
        const u = new URL(chip.href);
        if (params.get('q')) u.searchParams.set('q', params.get('q')); else u.searchParams.delete('q');
        chip.href = u.toString();
      });
      const qs = params.toString();
      history.replaceState(null, '', qs ? '?' + qs : window.location.pathname);
    };

    filterForm.addEventListener('input', (e) => {
      if (e.target.name !== 'q') return;
      clearTimeout(timer);
      timer = setTimeout(run, 300);
    });
    filterForm.addEventListener('change', (e) => { if (e.target.name !== 'q') run(); });
    filterForm.addEventListener('submit', (e) => { e.preventDefault(); clearTimeout(timer); run(); });
    // Category chips are normal links (full page load) so the heading and description update too.
  }
})();
