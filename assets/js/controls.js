/* Hotel Hrádok – vlastné ovládacie prvky: rozbaľovací zoznam a kalendár.
   Pôvodné <select> / <input type="date"> zostávajú v DOM (skryté), takže odosielanie formulárov,
   validácia aj ostatné skripty fungujú ďalej. Bez JS sa použijú natívne prvky. */
(() => {
  'use strict';
  const MONTHS = ['január', 'február', 'marec', 'apríl', 'máj', 'jún', 'júl', 'august', 'september', 'október', 'november', 'december'];
  const DOW = ['Po', 'Ut', 'St', 'Št', 'Pi', 'So', 'Ne'];
  const CHEV = '<svg class="cs__chev" viewBox="0 0 20 20" aria-hidden="true"><path d="m5 8 5 5 5-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
  const CAL = '<svg viewBox="0 0 20 20" aria-hidden="true"><rect x="3" y="4.5" width="14" height="12.5" rx="2.5" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M3 8.5h14M7 2.8v3.4M13 2.8v3.4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>';
  const pad = (n) => String(n).padStart(2, '0');
  const iso = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
  const parse = (s) => { const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(s || ''); return m ? new Date(+m[1], +m[2] - 1, +m[3]) : null; };
  let uid = 0, current = null;

  const closeCurrent = () => current && current.close();
  document.addEventListener('pointerdown', (e) => { if (current && !current.owns(e.target)) current.close(); }, true);
  addEventListener('resize', closeCurrent);
  addEventListener('blur', closeCurrent);

  /* umiestnenie okna pod ovládacím prvkom (alebo nad ním, ak dole nie je miesto) */
  const place = (pop, anchor, minW) => {
    const r = anchor.getBoundingClientRect();
    if (minW) pop.style.minWidth = r.width + 'px';
    const w = pop.offsetWidth, h = pop.offsetHeight;
    let left = r.left + scrollX; left = Math.max(scrollX + 8, Math.min(left, scrollX + innerWidth - w - 8));
    const below = r.bottom + 6 + h <= innerHeight || r.top - h - 6 < 0;
    pop.style.left = left + 'px';
    pop.style.top = (below ? r.bottom + scrollY + 6 : r.top + scrollY - h - 6) + 'px';
  };

  /* spoločný základ: obal, tlačidlo, prepojenie na label a natívny prvok */
  const base = (el, inner) => {
    const wrap = document.createElement('div'); wrap.className = 'cs';
    el.before(wrap); wrap.append(el);
    el.classList.add('cs-native'); el.tabIndex = -1; el.setAttribute('aria-hidden', 'true');
    const btn = document.createElement('button'); btn.type = 'button'; btn.className = 'cs__btn'; btn.innerHTML = inner;
    btn.setAttribute('aria-expanded', 'false');
    const lab = el.id && document.querySelector(`label[for="${el.id}"]`);
    if (lab) { if (!lab.id) lab.id = el.id + '-lbl'; btn.setAttribute('aria-labelledby', lab.id); }
    wrap.append(btn);
    el.addEventListener('focus', () => btn.focus());           /* klik na label / chybová bublina */
    return { wrap, btn, val: btn.querySelector('.cs__val') };
  };
  const hook = (el, proto, sync) => {                            /* programové zmeny .value sa prejavia aj na tlačidle */
    const d = Object.getOwnPropertyDescriptor(proto, 'value');
    Object.defineProperty(el, 'value', { get() { return d.get.call(el); }, set(v) { d.set.call(el, v); sync(); }, configurable: true });
    el.addEventListener('change', sync);
    if (el.form) el.form.addEventListener('reset', () => setTimeout(sync));
  };
  const fire = (el) => { el.dispatchEvent(new Event('input', { bubbles: true })); el.dispatchEvent(new Event('change', { bubbles: true })); };

  /* ---------- rozbaľovací zoznam ---------- */
  function enhanceSelect(sel) {
    if (sel.dataset.cs || sel.multiple || sel.size > 1) return;
    sel.dataset.cs = '1';
    const { wrap, btn, val } = base(sel, '<span class="cs__val"></span>' + CHEV);
    btn.setAttribute('aria-haspopup', 'listbox');
    const sync = () => {
      const o = sel.options[sel.selectedIndex];
      val.textContent = (o && o.textContent.trim()) || 'Vyberte…';
      btn.classList.toggle('is-empty', !sel.value);
      btn.disabled = sel.disabled;
    };
    hook(sel, HTMLSelectElement.prototype, sync); sync();

    let pop = null, items = [], act = -1, typed = '', typedT = 0;
    const setAct = (i) => {
      if (items[act]) items[act].classList.remove('is-act');
      act = i; const li = items[i]; if (!li) return;
      li.classList.add('is-act'); btn.setAttribute('aria-activedescendant', li.id); li.scrollIntoView({ block: 'nearest' });
    };
    const step = (from, dir) => { let i = from; do { i += dir; } while (items[i] && items[i].getAttribute('aria-disabled')); return items[i] ? i : from; };
    const choose = (i) => { if (!items[i] || items[i].getAttribute('aria-disabled')) return; sel.selectedIndex = i; fire(sel); sync(); close(); btn.focus(); };
    const close = () => {
      if (!pop) return;
      pop.remove(); pop = null; btn.setAttribute('aria-expanded', 'false'); btn.removeAttribute('aria-activedescendant');
      if (current === api) current = null;
    };
    const open = () => {
      closeCurrent();
      pop = document.createElement('ul'); pop.className = 'cs__pop cs__list'; pop.setAttribute('role', 'listbox'); pop.id = 'cs' + (++uid);
      items = [...sel.options].map((o, i) => {
        const li = document.createElement('li'); li.setAttribute('role', 'option'); li.id = pop.id + '-' + i; li.textContent = o.textContent.trim();
        if (o.disabled) li.setAttribute('aria-disabled', 'true');
        if (i === sel.selectedIndex) li.setAttribute('aria-selected', 'true');
        pop.append(li); return li;
      });
      document.body.append(pop); place(pop, wrap, true);
      btn.setAttribute('aria-expanded', 'true'); current = api;
      setAct(Math.max(0, sel.selectedIndex));
      pop.addEventListener('pointerdown', (e) => { e.preventDefault(); const li = e.target.closest('li'); if (li) choose(items.indexOf(li)); });
      pop.addEventListener('pointermove', (e) => { const li = e.target.closest('li'); if (li && !li.getAttribute('aria-disabled')) setAct(items.indexOf(li)); });
    };
    const api = { close, owns: (t) => wrap.contains(t) || (pop && pop.contains(t)) };

    btn.addEventListener('click', () => (pop ? close() : open()));
    btn.addEventListener('keydown', (e) => {
      const k = e.key;
      if (!pop) { if (['ArrowDown', 'ArrowUp', 'Enter', ' '].includes(k)) { e.preventDefault(); open(); } return; }
      if (k === 'Escape') { e.preventDefault(); close(); }
      else if (k === 'Tab') close();
      else if (k === 'ArrowDown') { e.preventDefault(); setAct(step(act, 1)); }
      else if (k === 'ArrowUp') { e.preventDefault(); setAct(step(act, -1)); }
      else if (k === 'Home') { e.preventDefault(); setAct(step(-1, 1)); }
      else if (k === 'End') { e.preventDefault(); setAct(step(items.length, -1)); }
      else if (k === 'Enter' || k === ' ') { e.preventDefault(); choose(act); }
      else if (k.length === 1) {                                  /* písanie prvých písmen */
        clearTimeout(typedT); typed += k.toLowerCase(); typedT = setTimeout(() => (typed = ''), 700);
        const i = items.findIndex((li) => li.textContent.trim().toLowerCase().startsWith(typed)); if (i > -1) setAct(i);
      }
    });
  }

  /* ---------- kalendár ---------- */
  function enhanceDate(inp) {
    if (inp.dataset.cs) return;
    inp.dataset.cs = '1';
    const { wrap, btn, val } = base(inp, '<span class="cs__val"></span>' + CAL);
    btn.setAttribute('aria-haspopup', 'dialog');
    const sync = () => {
      const d = parse(inp.value);
      val.textContent = d ? d.toLocaleDateString('sk-SK', { day: 'numeric', month: 'long', year: 'numeric' }) : 'Vyberte dátum';
      btn.classList.toggle('is-empty', !d);
      btn.disabled = inp.disabled;
    };
    hook(inp, HTMLInputElement.prototype, sync); sync();

    let pop = null, view = null, focus = null, kb = false;
    const today = () => { const t = new Date(); return new Date(t.getFullYear(), t.getMonth(), t.getDate()); };
    const lim = () => ({ min: parse(inp.min), max: parse(inp.max) });
    const clampD = (d) => { const { min, max } = lim(); if (min && d < min) return min; if (max && d > max) return max; return d; };
    const close = () => {
      if (!pop) return;
      pop.remove(); pop = null; btn.setAttribute('aria-expanded', 'false'); btn.removeAttribute('aria-activedescendant');
      if (current === api) current = null;
    };
    const pick = (d) => { inp.value = iso(d); fire(inp); close(); btn.focus(); };
    const render = () => {
      const { min, max } = lim(), sel = parse(inp.value), t = today();
      const y = view.getFullYear(), m = view.getMonth(), first = new Date(y, m, 1);
      const lead = (first.getDay() + 6) % 7, days = new Date(y, m + 1, 0).getDate();
      let h = `<div class="cs__head"><button type="button" class="cs__nav" data-nav="-1" aria-label="Predchádzajúci mesiac"${min && new Date(y, m, 0) < min ? ' disabled' : ''}>‹</button>` +
        `<strong aria-live="polite">${MONTHS[m]} ${y}</strong>` +
        `<button type="button" class="cs__nav" data-nav="1" aria-label="Nasledujúci mesiac"${max && new Date(y, m + 1, 1) > max ? ' disabled' : ''}>›</button></div><div class="cs__grid" role="grid">`;
      DOW.forEach((d) => (h += `<span class="cs__dow" aria-hidden="true">${d}</span>`));
      for (let i = 0; i < lead; i++) h += '<span></span>';
      for (let d = 1; d <= days; d++) {
        const cur = new Date(y, m, d), off = (min && cur < min) || (max && cur > max);
        const c = ['cs__day', sel && +cur === +sel ? 'is-sel' : '', +cur === +t ? 'is-today' : '', kb && focus && +cur === +focus ? 'is-focus' : ''].filter(Boolean).join(' ');
        h += `<button type="button" class="${c}" data-d="${iso(cur)}"${off ? ' disabled' : ''}${sel && +cur === +sel ? ' aria-pressed="true"' : ''} aria-label="${cur.toLocaleDateString('sk-SK', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })}">${d}</button>`;
      }
      h += `</div><div class="cs__foot"><button type="button" data-today${(min && t < min) || (max && t > max) ? ' disabled' : ''}>Dnes</button>${inp.required ? '' : '<button type="button" data-clear>Zrušiť výber</button>'}</div>`;
      pop.innerHTML = h;
      place(pop, wrap, false);
    };
    const open = () => {
      closeCurrent();
      const sel = parse(inp.value);
      focus = clampD(sel || today()); view = new Date(focus.getFullYear(), focus.getMonth(), 1); kb = false;
      pop = document.createElement('div'); pop.className = 'cs__pop cs__cal'; pop.setAttribute('role', 'dialog'); pop.setAttribute('aria-label', 'Výber dátumu');
      document.body.append(pop); render();
      btn.setAttribute('aria-expanded', 'true'); current = api;
      pop.addEventListener('pointerdown', (e) => {
        e.preventDefault();                                       /* fokus ostane na tlačidle */
        const n = e.target.closest('[data-nav]'), d = e.target.closest('[data-d]');
        if (n && !n.disabled) { view = new Date(view.getFullYear(), view.getMonth() + +n.dataset.nav, 1); render(); }
        else if (d && !d.disabled) pick(parse(d.dataset.d));
        else if (e.target.closest('[data-today]') && !e.target.closest('[data-today]').disabled) pick(today());
        else if (e.target.closest('[data-clear]')) { inp.value = ''; fire(inp); close(); btn.focus(); }
      });
    };
    const api = { close, owns: (t) => wrap.contains(t) || (pop && pop.contains(t)) };
    const move = (days, months) => {
      const d = new Date(focus.getFullYear(), focus.getMonth() + (months || 0), focus.getDate() + (days || 0));
      focus = clampD(d); view = new Date(focus.getFullYear(), focus.getMonth(), 1); kb = true; render();
    };

    btn.addEventListener('click', () => (pop ? close() : open()));
    btn.addEventListener('keydown', (e) => {
      const k = e.key;
      if (!pop) { if (['ArrowDown', 'Enter', ' '].includes(k)) { e.preventDefault(); open(); } return; }
      if (k === 'Escape') { e.preventDefault(); close(); }
      else if (k === 'Tab') close();
      else if (k === 'ArrowLeft') { e.preventDefault(); move(-1); }
      else if (k === 'ArrowRight') { e.preventDefault(); move(1); }
      else if (k === 'ArrowUp') { e.preventDefault(); move(-7); }
      else if (k === 'ArrowDown') { e.preventDefault(); move(7); }
      else if (k === 'PageUp') { e.preventDefault(); move(0, -1); }
      else if (k === 'PageDown') { e.preventDefault(); move(0, 1); }
      else if (k === 'Enter' || k === ' ') { e.preventDefault(); const { min, max } = lim(); if (!((min && focus < min) || (max && focus > max))) pick(focus); }
    });
  }

  const init = () => {
    document.querySelectorAll('select').forEach((s) => { if (!s.closest('[data-native]')) enhanceSelect(s); });
    document.querySelectorAll('input[type="date"]').forEach((i) => { if (!i.closest('[data-native]')) enhanceDate(i); });
  };
  document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', init) : init();
})();
