/*
 * admin.js — small enhancements for the admin panel (loaded after app.js).
 * Everything here is optional: every admin action is a normal form that also works without JS.
 */
(() => {
  'use strict';
  const $ = (s, el = document) => el.querySelector(s);
  const $$ = (s, el = document) => [...el.querySelectorAll(s)];
  const BASE = document.body.dataset.baseUrl || '/';
  const CSRF = () => (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

  async function api(path, { method = 'GET', data = null } = {}) {
    const opts = { method, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json', 'X-CSRF-Token': CSRF() } };
    if (data) { const b = new URLSearchParams(data); b.append('csrf_token', CSRF()); opts.body = b; }
    try {
      const res = await fetch(BASE + path, opts);
      const body = await res.json().catch(() => ({ success: false, message: 'Unexpected server response.' }));
      return { ok: res.ok && body.success, body };
    } catch (_) {
      return { ok: false, body: { success: false, message: 'Network error. Check your connection.' } };
    }
  }

  function toast(message, type = 'success') {
    const region = $('#toast-region');
    if (!region) return;
    const el = document.createElement('div');
    el.className = 'toast toast-' + type;
    const p = document.createElement('p'); p.className = 'flex-1'; p.textContent = message;
    const x = document.createElement('button'); x.type = 'button'; x.className = 'toast-close'; x.setAttribute('aria-label', 'Dismiss message'); x.textContent = '×';
    x.addEventListener('click', () => el.remove());
    el.append(p, x);
    region.appendChild(el);
    setTimeout(() => el.remove(), type === 'error' ? 8000 : 4500);
  }

  // ---------------------------------------------------------------- Sidebar (mobile)
  const sidebar = $('#admin-sidebar');
  const menuBtn = $('[data-admin-menu]');
  const backdrop = $('[data-admin-backdrop]');
  const setMenu = (open) => {
    if (!sidebar) return;
    sidebar.classList.toggle('is-open', open);
    if (backdrop) backdrop.classList.toggle('hidden', !open);
    if (menuBtn) menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open) { const first = $('a', sidebar); if (first) first.focus(); }
  };
  if (menuBtn) menuBtn.addEventListener('click', () => setMenu(!sidebar.classList.contains('is-open')));
  if (backdrop) backdrop.addEventListener('click', () => setMenu(false));
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && sidebar && sidebar.classList.contains('is-open')) { setMenu(false); if (menuBtn) menuBtn.focus(); }
  });

  // ---------------------------------------------------------------- Sales chart (inline SVG, no library)
  const chartBox = $('[data-sales-chart]');
  const NS = 'http://www.w3.org/2000/svg';
  const peso = (n) => '₱' + Number(n).toLocaleString('en-PH', { minimumFractionDigits: 0, maximumFractionDigits: 0 });

  function drawChart(stats) {
    if (!chartBox) return;
    const W = Math.max(chartBox.clientWidth, 280), H = chartBox.clientHeight || 256;
    const pad = { l: 56, r: 12, t: 12, b: 28 };
    const series = stats.series;
    const max = Math.max(100, ...series.map((d) => d.revenue));
    const niceMax = Math.ceil(max / Math.pow(10, Math.floor(Math.log10(max)))) * Math.pow(10, Math.floor(Math.log10(max)));
    const iw = W - pad.l - pad.r, ih = H - pad.t - pad.b;
    const bw = iw / series.length;

    const svg = document.createElementNS(NS, 'svg');
    svg.setAttribute('viewBox', `0 0 ${W} ${H}`);
    svg.setAttribute('width', '100%'); svg.setAttribute('height', '100%');
    svg.setAttribute('role', 'img');
    svg.setAttribute('aria-label', `Revenue per day for the last ${stats.days} days, total ${stats.revenue_label}`);

    for (let i = 0; i <= 4; i++) { // grid lines + y labels
      const y = pad.t + ih - (ih * i) / 4;
      const line = document.createElementNS(NS, 'line');
      line.setAttribute('x1', pad.l); line.setAttribute('x2', W - pad.r); line.setAttribute('y1', y); line.setAttribute('y2', y);
      line.setAttribute('stroke', 'rgba(255,255,255,0.07)');
      svg.appendChild(line);
      const t = document.createElementNS(NS, 'text');
      t.setAttribute('x', pad.l - 8); t.setAttribute('y', y + 4); t.setAttribute('text-anchor', 'end');
      t.setAttribute('fill', '#8a93a8'); t.setAttribute('font-size', '11');
      t.textContent = peso((niceMax * i) / 4);
      svg.appendChild(t);
    }

    const labelEvery = Math.ceil(series.length / 8);
    series.forEach((d, i) => {
      const h = (d.revenue / niceMax) * ih;
      const x = pad.l + i * bw + bw * 0.18;
      const rect = document.createElementNS(NS, 'rect');
      rect.setAttribute('x', x); rect.setAttribute('y', pad.t + ih - h);
      rect.setAttribute('width', Math.max(bw * 0.64, 1)); rect.setAttribute('height', Math.max(h, d.revenue > 0 ? 2 : 0));
      rect.setAttribute('rx', Math.min(4, bw * 0.2));
      rect.setAttribute('fill', d.revenue > 0 ? 'var(--blue)' : 'transparent'); // follows the theme
      const title = document.createElementNS(NS, 'title');
      title.textContent = `${d.label}: ${peso(d.revenue)} · ${d.orders} order${d.orders === 1 ? '' : 's'}`;
      rect.appendChild(title);
      svg.appendChild(rect);
      if (i % labelEvery === 0) {
        const t = document.createElementNS(NS, 'text');
        t.setAttribute('x', pad.l + i * bw + bw / 2); t.setAttribute('y', H - 8); t.setAttribute('text-anchor', 'middle');
        t.setAttribute('fill', '#8a93a8'); t.setAttribute('font-size', '11');
        t.textContent = d.label;
        svg.appendChild(t);
      }
    });
    chartBox.replaceChildren(svg);
  }

  function fillChartTable(stats) {
    const tbody = $('[data-chart-table] tbody');
    if (!tbody) return;
    tbody.replaceChildren(...[...stats.series].reverse().map((d) => {
      const tr = document.createElement('tr');
      [d.label, String(d.orders), '₱' + d.revenue.toFixed(2)].forEach((v, i) => {
        const td = document.createElement('td'); td.textContent = v; if (i) td.className = 'num'; tr.appendChild(td);
      });
      return tr;
    }));
  }

  if (chartBox) {
    let current = JSON.parse(($('#initial-stats') || {}).textContent || 'null');
    if (current) drawChart(current);
    let t;
    window.addEventListener('resize', () => { clearTimeout(t); t = setTimeout(() => current && drawChart(current), 150); });
    $$('[data-chart-days]').forEach((btn) => btn.addEventListener('click', async () => {
      $$('[data-chart-days]').forEach((b) => b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'));
      const res = await api('admin/api/stats.php?days=' + btn.dataset.chartDays);
      if (!res.ok) { toast(res.body.message, 'error'); return; }
      current = res.body.data;
      drawChart(current);
      fillChartTable(current);
      const total = $('[data-chart-total]'); if (total) total.textContent = current.revenue_label;
      const orders = $('[data-chart-orders]'); if (orders) orders.textContent = current.orders;
    }));
  }

  // ---------------------------------------------------------------- Quick order status ("Mark paid")
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-quick-status]');
    if (!btn) return;
    e.preventDefault(); // the button sits in a fallback <form>; JS handles it instead
    btn.disabled = true;
    const res = await api('admin/api/order-status.php', { method: 'POST', data: { order_id: btn.dataset.orderId, status: btn.dataset.quickStatus } });
    if (!res.ok) { btn.disabled = false; toast(res.body.message, 'error'); return; }
    toast(res.body.message, 'success');
    const row = btn.closest('[data-order-row]');
    if (row) {
      const badge = $('[data-status-badge]', row);
      if (badge) { badge.textContent = res.body.data.status.charAt(0).toUpperCase() + res.body.data.status.slice(1); badge.className = 'badge badge-info'; }
      btn.remove();
    }
  });

  // ---------------------------------------------------------------- Forms
  // Slug follows the name until the admin edits the slug by hand.
  const nameInput = $('[data-slug-source]');
  const slugInput = $('[data-slug-target]');
  if (nameInput && slugInput) {
    let manual = slugInput.value !== '';
    slugInput.addEventListener('input', () => { manual = slugInput.value !== ''; });
    nameInput.addEventListener('input', () => {
      if (manual) return;
      slugInput.value = nameInput.value.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '')
        .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 140);
    });
  }

  // Image preview before upload
  $$('input[type="file"][data-preview]').forEach((input) => {
    const img = document.getElementById(input.dataset.preview);
    input.addEventListener('change', () => {
      const f = input.files && input.files[0];
      if (!f || !img) return;
      if (f.size > Number(input.dataset.maxBytes || Infinity)) { toast('That image is too large.', 'error'); input.value = ''; return; }
      img.src = URL.createObjectURL(f);
      img.hidden = false;
    });
  });

  // Copy-to-clipboard buttons (reset codes)
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-copy]');
    if (!btn) return;
    const src = document.getElementById(btn.dataset.copy);
    if (!src) return;
    try { await navigator.clipboard.writeText(src.value || src.textContent); toast('Copied.', 'success'); }
    catch (_) { src.select && src.select(); toast('Press Ctrl+C to copy.', 'info'); }
  });

  // Auto-submit filter selects (the Filter button still works without JS)
  $$('form[data-auto-submit] select').forEach((sel) => sel.addEventListener('change', () => sel.form.requestSubmit ? sel.form.requestSubmit() : sel.form.submit()));
})();
