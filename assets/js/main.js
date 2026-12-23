/* Hotel Hrádok – vanilla JS (bez knižníc) */
(() => {
  'use strict';
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* --- Hlavička: priehľadná -> plná po scrolle --- */
  const header = $('[data-header]');
  const onScroll = () => header.classList.toggle('is-scrolled', scrollY > 40);
  onScroll();
  addEventListener('scroll', onScroll, { passive: true });

  /* --- Podmenu v hlavičke --- */
  const subs = $$('.nav .has-sub');
  const closeSubs = (except) => subs.forEach((li) => { if (li !== except) { li.classList.remove('is-open'); $('a', li).setAttribute('aria-expanded', 'false'); } });
  subs.forEach((li) => {
    const a = $('a', li);
    li.addEventListener('mouseenter', () => a.setAttribute('aria-expanded', 'true'));
    li.addEventListener('mouseleave', () => a.setAttribute('aria-expanded', li.classList.contains('is-open')));
    a.addEventListener('click', (e) => {
      if (!matchMedia('(hover: none)').matches) return;
      if (!li.classList.contains('is-open')) { e.preventDefault(); closeSubs(li); li.classList.add('is-open'); a.setAttribute('aria-expanded', 'true'); }
    });
  });
  document.addEventListener('click', (e) => { if (!e.target.closest('.has-sub')) closeSubs(); });
  addEventListener('keydown', (e) => { if (e.key === 'Escape') closeSubs(); });

  /* --- Mobilné menu --- */
  const toggle = $('.nav-toggle'), menu = $('#mobile-menu');
  const setMenu = (open) => {
    toggle.setAttribute('aria-expanded', open);
    toggle.setAttribute('aria-label', open ? 'Zavrieť menu' : 'Otvoriť menu');
    header.classList.toggle('menu-open', open);
    document.body.style.overflow = open ? 'hidden' : '';
    if (open) { menu.hidden = false; requestAnimationFrame(() => menu.classList.add('is-open')); }
    else { menu.classList.remove('is-open'); }
  };
  toggle.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));
  menu.addEventListener('click', (e) => { if (e.target.closest('a')) setMenu(false); });
  addEventListener('keydown', (e) => { if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') setMenu(false); });
  matchMedia('(min-width:1200px)').addEventListener('change', (e) => e.matches && setMenu(false));

  /* --- Scroll reveal --- */
  const rv = $$('[data-reveal]');
  if ('IntersectionObserver' in window && !reduce) {
    const io = new IntersectionObserver((es) => es.forEach((en) => {
      if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
    }), { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
    rv.forEach((el) => io.observe(el));
  } else rv.forEach((el) => el.classList.add('is-in'));

  /* --- Počítadlá --- */
  const counters = $$('[data-count]');
  if (counters.length && 'IntersectionObserver' in window && !reduce) {
    const co = new IntersectionObserver((es) => es.forEach((en) => {
      if (!en.isIntersecting) return;
      co.unobserve(en.target);
      const el = en.target, to = +el.dataset.count, t0 = performance.now(), dur = 1400;
      const tick = (t) => {
        const p = Math.min(1, (t - t0) / dur);
        el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3)));
        if (p < 1) requestAnimationFrame(tick);
      };
      el.textContent = '0';
      requestAnimationFrame(tick);
    }), { threshold: 0.6 });
    counters.forEach((c) => co.observe(c));
  }

  /* --- Jemný parallax na hero --- */
  const par = $('[data-parallax]');
  if (par && !reduce) {
    let ticking = false;
    addEventListener('scroll', () => {
      if (ticking) return; ticking = true;
      requestAnimationFrame(() => { if (scrollY < innerHeight * 1.2) par.style.transform = `translate3d(0, ${scrollY * 0.18}px, 0)`; ticking = false; });
    }, { passive: true });
  }

  /* --- Mierny parallax fotiek pri skrolovaní (stránkové hlavičky, pásma, citát) --- */
  const pfx = $$('[data-pfx]');
  if (pfx.length && !reduce) {
    let t2 = false;
    const run = () => {
      const vh = innerHeight, upd = [];
      pfx.forEach((w) => { /* 1. fáza: len čítanie layoutu */
        const r = w.getBoundingClientRect();
        if (r.bottom < -100 || r.top > vh + 100) return;
        const im = w.firstElementChild || w; const img = im.tagName === 'IMG' ? im : (im.querySelector ? im.querySelector('img') : null) || im;
        upd.push([img, (r.top + r.height / 2 - vh / 2) / vh]);
      });
      upd.forEach(([img, k]) => { img.style.transform = 'translate3d(0,' + (k * -34).toFixed(1) + 'px,0) scale(1.12)'; }); /* 2. fáza: len zápis */
      t2 = false;
    };
    addEventListener('scroll', () => { if (!t2) { t2 = true; requestAnimationFrame(run); } }, { passive: true });
    addEventListener('resize', run); run();
  }

  /* --- Návrat hore --- */
  $$('[data-top]').forEach((a) => a.addEventListener('click', (e) => { e.preventDefault(); scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }); }));

  /* --- Lightbox --- */
  const dlg = $('[data-lightbox-dialog]');
  if (dlg) {
    const img = $('[data-lb-img]', dlg), cap = $('[data-lb-cap]', dlg);
    let items = [], idx = 0, opener = null;
    const show = (i) => {
      idx = (i + items.length) % items.length;
      const a = items[idx];
      img.src = a.href; img.alt = a.dataset.caption || '';
      cap.textContent = `${a.dataset.caption || ''}  ·  ${idx + 1} / ${items.length}`;
    };
    const open = (group, i, from) => { items = group; opener = from; show(i); if (!dlg.open) dlg.showModal(); document.body.style.overflow = 'hidden'; };
    const close = () => { dlg.close(); };
    dlg.addEventListener('close', () => { document.body.style.overflow = ''; img.removeAttribute('src'); opener && opener.focus(); });
    $$('[data-gallery]').forEach((g) => {
      const group = $$('[data-lightbox]', g);
      group.forEach((a) => a.addEventListener('click', (e) => { e.preventDefault(); const vis = group.filter((x) => !x.hidden); open(vis, vis.indexOf(a), a); }));
    });
    $('[data-lb-close]', dlg).addEventListener('click', close);
    $('[data-lb-prev]', dlg).addEventListener('click', () => show(idx - 1));
    $('[data-lb-next]', dlg).addEventListener('click', () => show(idx + 1));
    dlg.addEventListener('click', (e) => { if (e.target === dlg) close(); });
    dlg.addEventListener('keydown', (e) => { if (e.key === 'ArrowLeft') show(idx - 1); if (e.key === 'ArrowRight') show(idx + 1); });
    let sx = 0;
    dlg.addEventListener('touchstart', (e) => { sx = e.touches[0].clientX; }, { passive: true });
    dlg.addEventListener('touchend', (e) => { const d = e.changedTouches[0].clientX - sx; if (Math.abs(d) > 50) show(idx + (d < 0 ? 1 : -1)); });
  }

  /* --- Recenzie: automatický posun zdola nahor + ručné posúvanie (koliesko, ťahanie, dotyk) --- */
  $$('[data-roll], .quotes--roll').forEach((box) => {
    const dur = parseFloat(getComputedStyle(box).getPropertyValue('--dur')) || 30;
    let hold = 0, hover = false, pos = 0, last = 0, drag = null;
    const half = () => box.scrollHeight / 2;
    const touch = (ms = 3000) => { hold = performance.now() + ms; };
    const wrap = () => {                                  /* nekonečná slučka: dve rovnaké polovice za sebou */
      const h = half();
      if (box.scrollTop >= h) box.scrollTop -= h;
      pos = box.scrollTop;
    };
    const lift = () => { const h = half(); if (box.scrollTop < Math.min(200, h - box.clientHeight)) { box.scrollTop += h; pos = box.scrollTop; } };   /* na začiatku sa dá posúvať aj nahor */
    box.addEventListener('scroll', () => { if (Math.abs(box.scrollTop - Math.round(pos)) > 1) { pos = box.scrollTop; wrap(); } }, { passive: true });
    box.addEventListener('wheel', () => { lift(); touch(); }, { passive: true });
    box.addEventListener('touchstart', () => { lift(); touch(4000); }, { passive: true });
    box.addEventListener('keydown', () => touch(4000));
    box.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') hover = true; });
    box.addEventListener('pointerleave', () => { hover = false; touch(800); });
    box.addEventListener('focusin', () => { hover = true; });
    box.addEventListener('focusout', () => { hover = false; touch(800); });
    /* ťahanie myšou */
    box.addEventListener('pointerdown', (e) => {
      if (e.pointerType !== 'mouse' || e.button !== 0 || e.target.closest('a, button')) return;
      lift(); drag = { y: e.clientY, top: box.scrollTop }; box.classList.add('is-drag'); box.setPointerCapture(e.pointerId); touch(4000);
    });
    box.addEventListener('pointermove', (e) => {
      if (!drag) return;
      let t = drag.top - (e.clientY - drag.y); const h = half();
      if (t < 0) { t += h; drag.top += h; } else if (t >= h) { t -= h; drag.top -= h; }
      box.scrollTop = t; pos = box.scrollTop; touch(4000);
    });
    const end = () => { if (!drag) return; drag = null; box.classList.remove('is-drag'); touch(2500); };
    box.addEventListener('pointerup', end); box.addEventListener('pointercancel', end);
    /* automatický posun */
    if (reduce) return;
    const tick = (t) => {
      const dt = Math.min(64, t - (last || t)); last = t;
      if (!hover && !drag && t > hold && document.visibilityState === 'visible') {
        pos += (half() / dur) * dt / 1000;
        if (pos >= half()) pos -= half();
        box.scrollTop = pos;
      } else pos = box.scrollTop;
      requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  });

  /* --- Video v popup okne --- */
  const vd = $('[data-video-dialog]');
  if (vd) {
    const v = $('video', vd);
    const close = () => vd.close();
    const box = $('[data-vbox]'), iv = box && $('.vinline', box), poster = box && $('[data-video-play]', box);
    const desktop = matchMedia('(min-width: 900px) and (hover: hover) and (pointer: fine)');
    /* popup: ak už video beží na stránke, pokračuje v popupe od rovnakého miesta */
    const openDialog = () => {
      let t = 0;
      if (iv && !iv.hidden && iv.currentTime > 0) { t = iv.currentTime; iv.pause(); }
      if (!v.src) v.src = v.dataset.src;
      if (t) { if (v.readyState >= 1) v.currentTime = t; else v.addEventListener('loadedmetadata', () => { v.currentTime = t; }, { once: true }); }
      vd.showModal(); document.body.style.overflow = 'hidden';
      const p = v.play(); p && p.catch(() => {});
    };
    /* PC: video sa prehrá priamo na stránke, mobil: rovno popup */
    if (poster) poster.addEventListener('click', () => {
      if (!desktop.matches || !iv) return openDialog();
      if (!iv.src) iv.src = iv.dataset.src;
      iv.hidden = false; poster.hidden = true; box.classList.add('is-playing');
      const p = iv.play(); p && p.catch(() => {});
    });
    $$('[data-video-open]').forEach((b) => b.addEventListener('click', openDialog));
    $('[data-video-close]', vd).addEventListener('click', close);
    vd.addEventListener('click', (e) => { if (e.target === vd) close(); });
    vd.addEventListener('close', () => { v.pause(); document.body.style.overflow = ''; });
  }

  /* --- Filter galérie --- */
  $$('[data-filter-tabs]').forEach((bar) => {
    const grid = $('[data-filter-grid]');
    const apply = (f) => {
      $$('.chip', bar).forEach((c) => { const on = c.dataset.filter === f; c.classList.toggle('is-active', on); c.setAttribute('aria-selected', on); });
      $$('[data-cat]', grid).forEach((a) => { a.hidden = !(f === '*' || a.dataset.cat === f); });
      history.replaceState(null, '', f === '*' ? location.pathname : '#' + f);
    };
    $$('.chip', bar).forEach((c) => c.addEventListener('click', () => apply(c.dataset.filter)));
    const h = location.hash.slice(1); if (h && $('.chip[data-filter="' + h + '"]', bar)) apply(h);
  });

  /* --- Mapa (zobrazí sa hneď, prepínač Satelit/Mapa, kopírovanie) --- */
  $$('[data-map-wrap]').forEach((w) => {
    const m = $('[data-map]', w);
    let type = 'sat', fr = null;
    const srcFor = () => m.dataset.src.replace(/([?&])t=[a-z]/, '$1t=' + (type === 'sat' ? 'k' : 'm'));
    const load = () => {
      if (!fr) {
        fr = document.createElement('iframe');
        fr.title = 'Mapa – Hotel Hrádok, Bystrička'; fr.loading = 'lazy'; fr.referrerPolicy = 'strict-origin-when-cross-origin'; fr.allowFullscreen = true;
        m.appendChild(fr); m.classList.add('is-loaded');
      }
      fr.src = srcFor();
    };
    load();                                              /* mapa sa zobrazí hneď (iframe je lazy, načíta sa pri skrolovaní k nej) */
    $$('[data-map-type]', w).forEach((b) => b.addEventListener('click', () => {
      type = b.dataset.mapType;
      $$('[data-map-type]', w).forEach((x) => { const on = x === b; x.classList.toggle('is-on', on); x.setAttribute('aria-pressed', on); });
      load();
    }));
    const cp = $('[data-copy]', w);
    cp && cp.addEventListener('click', async () => {
      const span = $('span', cp), old = span.textContent;
      try { await navigator.clipboard.writeText(cp.dataset.copy); span.textContent = 'Skopírované ✓'; } catch { span.textContent = cp.dataset.copy; }
      setTimeout(() => { span.textContent = old; }, 1800);
    });
  });

  /* --- Signál ľudskej interakcie pre antispam (počet udalostí + čas od načítania) --- */
  const ixT0 = Date.now(); let ixN = 0;
  ['keydown', 'pointerdown', 'touchstart', 'input', 'change'].forEach((ev) => addEventListener(ev, () => { ixN++; }, { passive: true, capture: true }));
  const ixField = (form) => {
    const tok = form.elements.token; let f = form.elements.ix;
    if (!f) { f = document.createElement('input'); f.type = 'hidden'; f.name = 'ix'; form.appendChild(f); }
    f.value = (Date.now() - ixT0) + '.' + ixN + '.' + ((tok && tok.dataset.ix) || '');
  };

  /* --- Formuláre (AJAX s fallbackom na klasické odoslanie) --- */
  $$('[data-form]').forEach((form) => {
    const status = $('[data-status]', form), btn = $('button[type=submit]', form), label = $('.btn__label', btn);
    const from = form.elements.dateFrom, to = form.elements.dateTo;
    from && to && from.addEventListener('change', () => { to.min = from.value || to.min; if (to.value && to.value < from.value) to.value = from.value; });
    const say = (msg, ok) => { status.textContent = msg; status.className = 'form__status ' + (ok ? 'is-ok' : 'is-err'); };
    form.addEventListener('submit', async (e) => {
      ixField(form);
      if (!window.fetch) return;
      e.preventDefault();
      if (!form.checkValidity()) { form.reportValidity(); return; }
      btn.disabled = true; const old = label.textContent; label.textContent = 'Odosielam…'; status.className = 'form__status'; status.textContent = '';
      try {
        const r = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
        const d = await r.json();
        if (d.ok) { say(d.message, true); if (d.redirect === null) form.reset(); else location.href = d.redirect || '/dakujeme'; }
        else say(d.message || 'Odoslanie zlyhalo.', false);
      } catch { say('Spojenie zlyhalo. Skúste to znova alebo nám zavolajte.', false); }
      btn.disabled = false; label.textContent = old;
    });
  });

  /* --- Slider (scroll-snap + tlačidlá + ťahanie myšou) --- */
  $$("[data-slider]").forEach((sl) => {
    const tr = $("[data-slider-track]", sl), bar = $("[data-slider-progress]", sl), pv = $("[data-slider-prev]", sl), nx = $("[data-slider-next]", sl);
    const step = () => (tr.firstElementChild ? tr.firstElementChild.getBoundingClientRect().width + 16 : 300);
    const upd = () => {
      const max = tr.scrollWidth - tr.clientWidth;
      bar.style.width = (max > 0 ? 18 + (tr.scrollLeft / max) * 82 : 100) + "%";
      pv.disabled = tr.scrollLeft < 4; nx.disabled = tr.scrollLeft > max - 4;
    };
    pv.addEventListener("click", () => tr.scrollBy({ left: -step(), behavior: "smooth" }));
    nx.addEventListener("click", () => tr.scrollBy({ left: step(), behavior: "smooth" }));
    tr.addEventListener("scroll", upd, { passive: true }); addEventListener("resize", upd); upd();
    let down = false, sx = 0, sl0 = 0, moved = false;
    tr.addEventListener("pointerdown", (e) => { if (e.pointerType !== "mouse") return; down = true; moved = false; sx = e.clientX; sl0 = tr.scrollLeft; });
    addEventListener("pointermove", (e) => { if (!down) return; const dx = e.clientX - sx; if (Math.abs(dx) > 5) { moved = true; tr.classList.add("is-drag"); } tr.scrollLeft = sl0 - dx; });
    addEventListener("pointerup", () => { down = false; setTimeout(() => tr.classList.remove("is-drag"), 0); });
    tr.addEventListener("click", (e) => { if (moved) { e.preventDefault(); moved = false; } }, true);
  });

  /* --- Záložky --- */
  $$("[data-tabs]").forEach((t) => {
    const tabs = $$("[role=tab]", t), panels = $$("[role=tabpanel]", t);
    tabs.forEach((b, i) => b.addEventListener("click", () => {
      tabs.forEach((x, j) => { x.classList.toggle("is-active", i === j); x.setAttribute("aria-selected", i === j); });
      panels.forEach((p, j) => { p.hidden = i !== j; p.classList.toggle("is-active", i === j); });
    }));
  });

  /* --- Deň <-> noc --- */
  $$("[data-dn]").forEach((box) => {
    const r = $(".dn__range", box); let touched = false;
    const set = (v) => box.style.setProperty("--p", v);
    set(50);
    r.addEventListener("input", () => { touched = true; set(r.value); });
    if (reduce || !("IntersectionObserver" in window)) return;
    const io = new IntersectionObserver((en) => {
      if (!en[0].isIntersecting) return; io.disconnect();
      const t0 = performance.now(), D = 2600;
      (function tick(t) {
        if (touched) return;
        const k = Math.min(1, (t - t0) / D), v = 50 + 36 * Math.sin(k * Math.PI * 2) * (1 - k * 0.2);
        set(v); r.value = v; if (k < 1) requestAnimationFrame(tick); else { set(50); r.value = 50; }
      })(t0);
    }, { threshold: 0.6 });
    io.observe(box);
  });
})();

/* Tabuľky v textových stránkach: popis stĺpca ku každej bunke (pre zobrazenie ako karty na mobile). */
document.querySelectorAll('.prose table').forEach((t) => {
  const heads = [...t.querySelectorAll('thead th')].map((th) => th.textContent.trim());
  t.querySelectorAll('tbody tr').forEach((tr) => [...tr.children].forEach((td, i) => { if (heads[i]) td.setAttribute('data-label', heads[i]); }));
});
