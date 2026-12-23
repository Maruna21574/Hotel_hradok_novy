/* Plánovač akcie – Hotel Hrádok */
(() => {
  'use strict';
  const root = document.querySelector('[data-cfg]');
  if (!root) return;
  const $ = (s, c = root) => c.querySelector(s);
  const $$ = (s, c = root) => [...c.querySelectorAll(s)];
  const presets = JSON.parse(root.dataset.presets);
  const typeNames = { svadba: 'Svadba', firma: 'Firemná akcia', oslava: 'Oslava / jubileum', tabor: 'Detský tábor / športové sústredenie' };
  const steps = $$('[data-step]'), navItems = $$('[data-cfg-nav] li');
  const prev = $('[data-prev]'), next = $('[data-next]'), footer = $('.cfg__footer');
  const form = $('.cfg__form');
  const MAX_EVENT = 80, MAX_BEDS = 43, AVG = 3.25;
  let cur = 0;
  const ROOMS = JSON.parse(root.dataset.rooms);
  let groups = [], selected = null, gid = 1;

  const val = (k) => $(`[data-in="${k}"]`);
  const num = (k) => Math.max(0, parseInt(val(k).value, 10) || 0);
  const fmtDate = (d) => d ? new Date(d + 'T00:00:00').toLocaleDateString('sk-SK', { day: 'numeric', month: 'numeric', year: 'numeric' }) : '';
  const checked = (sel) => $$(sel).filter((i) => i.checked);
  const type = () => ($('[data-type]:checked') || {}).value || '';

  const spaceBoxes = () => $$('[data-space]');
  const allBox = $('[data-all]');
  const syncAll = () => { allBox.checked = spaceBoxes().every((i) => i.checked); };
  allBox.addEventListener('change', () => { spaceBoxes().forEach((i) => (i.checked = allBox.checked)); summary(); });
  spaceBoxes().forEach((i) => i.addEventListener('change', () => { syncAll(); summary(); }));

  function applyPreset(t) {
    const p = presets[t]; if (!p) return;
    $$('[data-space]').forEach((i) => (i.checked = p.spaces.includes(i.value)));
    $$('[data-service]').forEach((i) => (i.checked = p.services.includes(i.value)));
    val('guests').value = p.guests; val('sleep').value = p.sleep;
    syncAll();
  }

  function meter(k, max) {
    const n = num(k), m = $(`[data-meter="${k}"]`), note = $(`[data-note="${k}"]`);
    m.style.setProperty('--p', Math.min(100, (n / max) * 100) + '%');
    m.classList.toggle('is-over', n > max);
    if (k === 'guests') note.textContent = n > max ? 'Nad 80 hostí nás prosím kontaktujte, riešenie nájdeme.' : n ? `Zmestíte sa. Zostáva ${max - n} voľných miest.` : '';
    else note.textContent = n > max ? `Pri viac ako ${max} hosťoch spolupracujeme s Penziónom Eso, zariadime to.` : n ? `Orientačne ${Math.max(1, Math.ceil(n / AVG))} z 12 izieb.` : 'Bez ubytovania.';
  }


  /* ---------- Plánovač izieb ---------- */
  const roomGrid = $('[data-room-grid]'), poolChips = $('[data-pool-chips]'), pool = $('[data-pool]');
  const planNone = $('[data-plan-none]'), planMain = $('[data-plan-main]'), planStatus = $('[data-plan-status]');
  const gName = $('[data-g-name]'), gN = $('[data-g-n]');
  const roomCap = (r) => r.beds + r.extra;
  const roomUsed = (id) => groups.filter((g) => g.room === id).reduce((a, g) => a + g.n, 0);
  const esc = (s) => String(s).replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
  const shortType = (t) => t.replace('Rodinná dvojspálňová', 'Rodinná, 2 spálne');
  const say = (m) => { planStatus.textContent = m; };

  function chip(g) {
    return '<button type="button" class="gchip' + (selected === g.id ? ' is-sel' : '') + '" draggable="true" data-gid="' + g.id + '"><b>' + esc(g.name) + '</b><i>' + g.n + '</i><span class="gchip__x" data-gx="' + g.id + '" role="button" aria-label="Odstrániť skupinu">×</span></button>';
  }
  function renderPlan() {
    const sleep = num('sleep');
    planNone.hidden = sleep > 0 || groups.length > 0; planMain.hidden = !planNone.hidden;
    const free = groups.filter((g) => !g.room);
    poolChips.innerHTML = free.length ? free.map(chip).join('') : '<span class="plan__hint">' + (groups.length ? 'Všetci hostia sú pridelení.' : 'Zatiaľ žiadne skupiny. Pridajte ich hore alebo nechajte rozdeliť ' + sleep + ' hostí automaticky.') + '</span>';
    roomGrid.innerHTML = ROOMS.map((r) => {
      const used = roomUsed(r.n), cap = roomCap(r);
      const dots = Array.from({ length: cap }, (_, i) => '<i class="' + (i < used ? 'on ' : '') + (i >= r.beds ? 'x' : '') + '"></i>').join('');
      const inside = groups.filter((g) => g.room === r.n).map(chip).join('');
      return '<div class="room' + (used ? ' has' : '') + (used > r.beds ? ' extra' : '') + '" data-room="' + r.n + '"><div class="room__h"><b>Izba ' + r.n + '</b><span>' + esc(shortType(r.type)) + '</span></div><div class="room__dots" title="' + r.beds + ' lôžok' + (r.extra ? ' + ' + r.extra + ' prístelka' : '') + '">' + dots + '<em>' + used + '/' + r.beds + (r.extra ? ' +' + r.extra : '') + '</em></div><div class="room__in">' + inside + '</div></div>';
    }).join('');
    const placed = groups.filter((g) => g.room).reduce((a, g) => a + g.n, 0), total = groups.reduce((a, g) => a + g.n, 0);
    const rooms = new Set(groups.filter((g) => g.room).map((g) => g.room)).size;
    say(total ? 'Pridelených ' + placed + ' z ' + total + ' hostí, obsadených ' + rooms + ' z 12 izieb.' : '');
    summary();
  }
  function assign(id, room) {
    const g = groups.find((x) => x.id === id); if (!g) return;
    if (room === null) { g.room = null; selected = null; renderPlan(); return; }
    const r = ROOMS.find((x) => x.n === room), left = roomCap(r) - roomUsed(room) + (g.room === room ? g.n : 0);
    if (g.n > left) { say('Izba ' + room + ' má voľných len ' + Math.max(0, left) + ' miest (skupina má ' + g.n + ').'); const el = roomGrid.querySelector('[data-room="' + room + '"]'); el && el.classList.add('is-no'); setTimeout(() => el && el.classList.remove('is-no'), 500); return; }
    g.room = room; selected = null; renderPlan();
  }
  function addGroup(name, n) {
    n = Math.max(1, Math.min(8, n | 0));
    groups.push({ id: gid++, name: (name || '').trim() || 'Skupina ' + gid, n, room: null }); renderPlan();
  }
  function autoPlan() {
    const sleep = num('sleep');
    if (!groups.length && sleep) { let left = sleep, i = 1; while (left > 0) { const n = Math.min(2, left); groups.push({ id: gid++, name: 'Hostia ' + i++, n, room: null }); left -= n; } }
    groups.filter((g) => !g.room).sort((a, b) => b.n - a.n).forEach((g) => {
      const fit = (useExtra) => ROOMS.filter((r) => (useExtra ? roomCap(r) : r.beds) - roomUsed(r.n) >= g.n).sort((a, b) => (roomCap(a) - roomUsed(a.n)) - (roomCap(b) - roomUsed(b.n)));
      const r = fit(false)[0] || fit(true)[0]; if (r) g.room = r.n;
    });
    renderPlan();
    const left = groups.filter((g) => !g.room); if (left.length) say('Nezmestilo sa ' + left.reduce((a, g) => a + g.n, 0) + ' hostí. Pri väčšej skupine spolupracujeme s Penziónom Eso.');
  }
  function planText() {
    if (!groups.length) return '';
    const lines = ['Rozdelenie do izieb:'];
    ROOMS.forEach((r) => { const gs = groups.filter((g) => g.room === r.n); if (gs.length) lines.push('  Izba ' + r.n + ' (' + r.type + ', ' + r.beds + (r.extra ? '+' + r.extra : '') + ' lôžok): ' + gs.map((g) => g.name + ' (' + g.n + ')').join(', ')); });
    const f = groups.filter((g) => !g.room); if (f.length) lines.push('  Nepridelení: ' + f.map((g) => g.name + ' (' + g.n + ')').join(', '));
    return lines.join('\n');
  }
  function planSum() {
    if (!groups.length) return '—';
    const placed = groups.filter((g) => g.room).reduce((a, g) => a + g.n, 0), total = groups.reduce((a, g) => a + g.n, 0);
    return placed + ' z ' + total + ' hostí v ' + new Set(groups.filter((g) => g.room).map((g) => g.room)).size + ' izbách';
  }
  $('[data-g-add]').addEventListener('click', () => { addGroup(gName.value, +gN.value); gName.value = ''; gName.focus(); });
  $('[data-g-inc]').addEventListener('click', () => { gN.value = Math.min(8, (+gN.value || 1) + 1); });
  $('[data-g-dec]').addEventListener('click', () => { gN.value = Math.max(1, (+gN.value || 1) - 1); });
  [gName, gN].forEach((el) => el.addEventListener('keydown', (e) => { if (e.key === 'Enter') { e.preventDefault(); e.stopPropagation(); addGroup(gName.value, +gN.value); gName.value = ''; } }));
  $('[data-plan-auto]').addEventListener('click', autoPlan);
  $('[data-plan-clear]').addEventListener('click', () => { groups = []; selected = null; renderPlan(); });
  const plan = $('[data-plan]');
  plan.addEventListener('click', (e) => {
    const x = e.target.closest('[data-gx]'); if (x) { groups = groups.filter((g) => g.id !== +x.dataset.gx); selected = null; renderPlan(); return; }
    const c = e.target.closest('[data-gid]');
    if (c) { const id = +c.dataset.gid, g = groups.find((y) => y.id === id); if (g.room) { assign(id, null); } else { selected = selected === id ? null : id; renderPlan(); say(selected ? 'Vybraná skupina. Teraz klepnite na izbu.' : ''); } return; }
    const rm = e.target.closest('[data-room]'); if (rm && selected) assign(selected, +rm.dataset.room);
  });
  plan.addEventListener('dragstart', (e) => { const c = e.target.closest('[data-gid]'); if (!c) return; e.dataTransfer.setData('text/plain', c.dataset.gid); e.dataTransfer.effectAllowed = 'move'; c.classList.add('is-drag'); });
  plan.addEventListener('dragend', (e) => { const c = e.target.closest('[data-gid]'); c && c.classList.remove('is-drag'); $$('.is-over', plan).forEach((x) => x.classList.remove('is-over')); });
  plan.addEventListener('dragover', (e) => { const t = e.target.closest('[data-room],[data-pool]'); if (t) { e.preventDefault(); t.classList.add('is-over'); } });
  plan.addEventListener('dragleave', (e) => { const t = e.target.closest('[data-room],[data-pool]'); t && t.classList.remove('is-over'); });
  plan.addEventListener('drop', (e) => {
    const t = e.target.closest('[data-room],[data-pool]'); if (!t) return; e.preventDefault(); t.classList.remove('is-over');
    const id = +e.dataTransfer.getData('text/plain'); if (!id) return;
    if (t.hasAttribute('data-pool')) assign(id, null); else assign(id, +t.dataset.room);
  });

  function summary() {
    const t = type(), g = num('guests'), s = num('sleep');
    const from = val('from').value, to = val('to').value;
    const sp = allBox.checked ? ['Celý areál (všetky priestory)'] : checked('[data-space]').map((i) => i.dataset.label), sv = checked('[data-service]').map((i) => i.dataset.label);
    const set = (k, v) => { const el = $(`[data-sum="${k}"]`); el.textContent = v; el.classList.toggle('is-empty', v === '—' || v === 'Neurčený'); };
    set('type', typeNames[t] || '—');
    set('date', from ? fmtDate(from) + (to && to !== from ? ' – ' + fmtDate(to) : '') : 'Neurčený');
    set('guests', g ? g + ' osôb' : '—');
    set('sleep', s ? s + ' osôb' : 'Bez ubytovania');
    set('spaces', sp.length ? sp.join(', ') : '—');
    set('services', sv.length ? sv.join(', ') : '—');
    set('plan', planSum());
    $('[data-sum="rooms"]').textContent = s ? `Odhad: približne ${Math.max(1, Math.ceil(s / AVG))} z 12 izieb` : 'Ubytovanie nepotrebujete';
    const img = $(`[data-type]:checked`);
    if (img) { const src = img.closest('.type-card').querySelector('img'); const box = $('[data-sum-img]'); if (src) box.style.backgroundImage = `url("${src.currentSrc || src.src}")`; }
    // skryté polia pre odoslanie
    $('[data-out="type"]').value = typeNames[t] || '';
    $('[data-out="from"]').value = from; $('[data-out="to"]').value = to;
    $('[data-out="guests"]').value = g || '';
    const note = (val('note').value || '').trim();
    $('[data-out="message"]').value = [
      'NÁVRH AKCIE Z PLÁNOVAČA',
      'Podujatie: ' + (typeNames[t] || '—'),
      'Termín: ' + (from ? fmtDate(from) + (to ? ' – ' + fmtDate(to) : '') : 'neurčený'),
      'Hostia na akcii: ' + (g || '—') + (g > MAX_EVENT ? ' (nad 80, treba riešiť)' : ''),
      'Hostia na prenocovanie: ' + (s || 'bez ubytovania') + (s ? ` (orientačne ${Math.max(1, Math.ceil(s / AVG))} izieb)` : '') + (s > MAX_BEDS ? ' (nad 43 lôžok, Penzión Eso)' : ''),
      'Priestory: ' + (sp.join(', ') || '—'),
      'Služby: ' + (sv.join(', ') || '—'),
      planText(),
      note ? 'Poznámka: ' + note : '',
    ].filter(Boolean).join('\n');
    meter('guests', MAX_EVENT); meter('sleep', MAX_BEDS);
  }

  function go(n) {
    cur = Math.max(0, Math.min(steps.length - 1, n));
    steps.forEach((s, i) => { s.hidden = i !== cur; s.classList.toggle('is-active', i === cur); });
    navItems.forEach((li, i) => { li.classList.toggle('is-active', i === cur); li.classList.toggle('is-done', i < cur); });
    if (cur === 3) renderPlan();
    prev.hidden = cur === 0;
    next.hidden = cur === steps.length - 1;
    footer.hidden = false;
    if (cur === steps.length - 1) footer.hidden = false;
    const top = root.getBoundingClientRect().top + scrollY - 110;
    if (top < scrollY) scrollTo({ top, behavior: 'smooth' });
  }

  $$('[data-go]').forEach((b) => b.addEventListener('click', () => go(+b.dataset.go)));
  prev.addEventListener('click', () => go(cur - 1));
  next.addEventListener('click', () => go(cur + 1));
  form.addEventListener('keydown', (e) => { if (e.key === 'Enter' && e.target.tagName === 'INPUT' && cur < steps.length - 1) { e.preventDefault(); go(cur + 1); } });

  $$('[data-type]').forEach((r) => r.addEventListener('change', () => { applyPreset(r.value); summary(); }));
  $$('[data-inc]').forEach((b) => b.addEventListener('click', () => { const i = val(b.dataset.inc); i.value = Math.min(300, num(b.dataset.inc) + 5); summary(); }));
  $$('[data-dec]').forEach((b) => b.addEventListener('click', () => { const i = val(b.dataset.dec); i.value = Math.max(0, num(b.dataset.dec) - 5); summary(); }));
  root.addEventListener('input', summary);
  root.addEventListener('change', summary);
  val('from').addEventListener('change', () => { const to = val('to'); to.min = val('from').value || to.min; if (to.value && to.value < val('from').value) to.value = val('from').value; });

  // predvolená voľba z URL (?typ=) alebo svadba
  let t0 = $('[data-type]:checked');
  if (!t0) { t0 = $('[data-type][value="svadba"]'); t0.checked = true; }
  applyPreset(t0.value);
  const q = new URLSearchParams(location.search);
  if (q.get('guests') && /^\d+$/.test(q.get('guests'))) val('guests').value = q.get('guests');
  const params = () => {
    const u = new URLSearchParams();
    u.set('typ', type()); if (val('from').value) u.set('dateFrom', val('from').value); if (val('to').value) u.set('dateTo', val('to').value);
    u.set('guests', num('guests')); u.set('sleep', num('sleep'));
    u.set('spaces', checked('[data-space]').map((i) => i.value).join(',')); u.set('services', checked('[data-service]').map((i) => i.value).join(','));
    if (groups.length) u.set('plan', groups.map((g) => [g.name, g.n, g.room || 0].map(encodeURIComponent).join('~')).join('|'));
    u.set('krok', 6); return u;
  };
  const rs = q.get('spaces'), rv = q.get('services');
  if (q.get('sleep') && /^\d+$/.test(q.get('sleep'))) val('sleep').value = q.get('sleep');
  if (rs !== null) { const a = rs.split(','); spaceBoxes().forEach((i) => (i.checked = a.includes(i.value))); syncAll(); }
  if (rv !== null) { const a = rv.split(','); $$('[data-service]').forEach((i) => (i.checked = a.includes(i.value))); }
  if (/^\d{4}-\d{2}-\d{2}$/.test(q.get('dateFrom') || '')) val('from').value = q.get('dateFrom');
  if (/^\d{4}-\d{2}-\d{2}$/.test(q.get('dateTo') || '')) val('to').value = q.get('dateTo');
  const rp = q.get('plan');
  if (rp) { rp.split('|').forEach((s) => { const [nm, n, r] = s.split('~').map(decodeURIComponent); if (nm && +n > 0 && +n <= 8) groups.push({ id: gid++, name: nm.slice(0, 30), n: +n, room: ROOMS.some((x) => x.n === +r) ? +r : null }); }); }
  const shareBtn = $('[data-share]');
  shareBtn.addEventListener('click', async () => {
    const url = location.origin + location.pathname + '?' + params().toString();
    try { await navigator.clipboard.writeText(url); } catch { prompt('Skopírujte odkaz:', url); }
    const s = $('span', shareBtn), old = s.textContent; s.textContent = 'Odkaz skopírovaný'; setTimeout(() => (s.textContent = old), 2000);
  });
  $('[data-print]').addEventListener('click', () => print());
  summary();
  go(/^[1-6]$/.test(q.get('krok') || '') ? +q.get('krok') - 1 : (q.get('typ') || q.get('dateFrom') || q.get('guests') ? 1 : 0));
})();
