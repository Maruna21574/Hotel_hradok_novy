/* Admin galéria: hromadné nahrávanie, filter podľa kategórií, výber viacerých fotiek, presúvanie ťahaním. */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var form = $('#galform'); if (!form) return;
  var grid = $('#galgrid'), csrf = $('input[name="_csrf"]').value;
  var cfInput = $('#cf'), dirtyEl = $('#dirty'), submitting = false, dirty = false;

  /* ---------- pomocné ---------- */
  function setDirty(v) { dirty = v; dirtyEl.hidden = !v; }
  function visibleItems() { return $$('[data-item]', grid).filter(function (i) { return !i.hidden; }); }

  /* ---------- filter kategórií ---------- */
  var cur = cfInput.value || '';
  function counts() {
    var all = $$('[data-item]', grid), c = {};
    all.forEach(function (i) { c[i.dataset.cat] = (c[i.dataset.cat] || 0) + 1; });
    $$('[data-count]').forEach(function (b) { b.textContent = b.dataset.count === 'all' ? all.length : (c[b.dataset.count] || 0); });
    $('#barinfo').textContent = all.length + ' fotiek';
  }
  function applyFilter(c) {
    cur = c; cfInput.value = c;
    $$('[data-filter]').forEach(function (b) { b.classList.toggle('is-on', b.dataset.filter === c); });
    $$('[data-item]', grid).forEach(function (i) { i.hidden = !!c && i.dataset.cat !== c; if (i.hidden) $('[data-sel]', i).checked = false; });
    $('#galempty').hidden = visibleItems().length > 0;
    var u = new URL(location.href); if (c) u.searchParams.set('c', c); else u.searchParams.delete('c'); history.replaceState(null, '', u);
    var uc = $('#uplcat'); if (c && uc) uc.value = c;
    selUpdate();
  }
  $$('[data-filter]').forEach(function (b) { b.addEventListener('click', function () { applyFilter(b.dataset.filter); }); });
  applyFilter(cur);

  /* zmena kategórie pri fotke */
  grid.addEventListener('change', function (e) {
    var s = e.target.closest('[data-catsel]');
    if (s) { var it = s.closest('[data-item]'); it.dataset.cat = s.value; counts(); if (cur && s.value !== cur) { it.hidden = true; $('#galempty').hidden = visibleItems().length > 0; } }
    if (e.target.matches('[data-sel]')) return;
    var d = e.target.closest('[data-del]'); if (d) d.closest('[data-item]').classList.toggle('is-del', d.checked);
    setDirty(true);
  });
  grid.addEventListener('input', function () { setDirty(true); });
  document.addEventListener('gal:changed', function () { setDirty(true); });

  /* ---------- výber viacerých fotiek ---------- */
  function selUpdate() {
    var n = $$('[data-sel]:checked', grid).length;
    $('#selcount').textContent = n; $('#barsel').hidden = n === 0;
    $$('[data-item]', grid).forEach(function (i) { i.classList.toggle('is-sel', $('[data-sel]', i).checked); });
  }
  grid.addEventListener('change', function (e) { if (e.target.matches('[data-sel]')) selUpdate(); });
  $('#selall').addEventListener('click', function () {
    var vis = visibleItems(), all = vis.every(function (i) { return $('[data-sel]', i).checked; });
    vis.forEach(function (i) { $('[data-sel]', i).checked = !all; }); selUpdate();
  });
  $('#selnone').addEventListener('click', function () { $$('[data-sel]', grid).forEach(function (c) { c.checked = false; }); selUpdate(); });

  /* ---------- presúvanie ťahaním (za „držadlo“) ---------- */
  var dragEl = null;
  grid.addEventListener('pointerdown', function (e) { var g = e.target.closest('[data-grip]'); if (g) g.closest('[data-item]').draggable = true; });
  grid.addEventListener('dragstart', function (e) {
    var it = e.target.closest && e.target.closest('[data-item]'); if (!it || !it.draggable) return;
    dragEl = it; it.classList.add('is-drag'); e.dataTransfer.effectAllowed = 'move'; try { e.dataTransfer.setData('text/plain', ''); } catch (x) {}
  });
  grid.addEventListener('dragover', function (e) {
    if (!dragEl) return; e.preventDefault();
    var over = e.target.closest('[data-item]'); if (!over || over === dragEl || over.hidden) return;
    var r = over.getBoundingClientRect(), after = (e.clientX - r.left) / r.width > .5 && Math.abs(e.clientY - (r.top + r.height / 2)) < r.height / 2;
    grid.insertBefore(dragEl, (after ? over.nextElementSibling : over));
  });
  function endDrag() { if (dragEl) { dragEl.classList.remove('is-drag'); dragEl.draggable = false; dragEl = null; setDirty(true); } }
  grid.addEventListener('dragend', endDrag); grid.addEventListener('drop', function (e) { e.preventDefault(); endDrag(); });

  /* ---------- odoslanie / upozornenie na neuložené zmeny ---------- */
  form.addEventListener('submit', function () { submitting = true; });
  window.addEventListener('beforeunload', function (e) { if (dirty && !submitting) { e.preventDefault(); e.returnValue = ''; } });

  /* ---------- hromadné nahrávanie ---------- */
  var drop = $('#drop'), input = $('#files'), list = $('#uplist'), busy = false, queue = [], okCount = 0, lastCat = '';
  drop.addEventListener('click', function () { input.click(); });
  drop.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); input.click(); } });
  ['dragenter', 'dragover'].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add('is-over'); }); });
  ['dragleave', 'drop'].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove('is-over'); }); });
  drop.addEventListener('drop', function (e) { add(Array.prototype.slice.call(e.dataTransfer.files)); });
  input.addEventListener('change', function () { add(Array.prototype.slice.call(input.files)); input.value = ''; });

  function add(files) {
    files = files.filter(function (f) { return /^image\//.test(f.type) || /\.(jpe?g|png|webp)$/i.test(f.name); });
    if (!files.length) return;
    files.forEach(function (f) {
      var li = document.createElement('li');
      li.innerHTML = '<img alt=""><div class="upl__info"><b></b><div class="prog"><i></i></div></div><span class="upl__st">čaká…</span>';
      $('b', li).textContent = f.name; $('img', li).src = URL.createObjectURL(f);
      list.appendChild(li); queue.push({ f: f, li: li });
    });
    if (!busy) run();
  }
  function shrink(f) {
    return new Promise(function (res) {
      if (!window.createImageBitmap || f.size < 1.5 * 1024 * 1024) return res(f);
      createImageBitmap(f, { imageOrientation: 'from-image' }).then(function (bm) {
        var M = 2600, s = Math.min(1, M / Math.max(bm.width, bm.height));
        if (s === 1 && f.size < 6 * 1024 * 1024) return res(f);
        var c = document.createElement('canvas'); c.width = Math.round(bm.width * s); c.height = Math.round(bm.height * s);
        c.getContext('2d').drawImage(bm, 0, 0, c.width, c.height);
        c.toBlob(function (b) { res(b || f); }, 'image/jpeg', .9);
      }).catch(function () { res(f); });
    });
  }
  function upload(job) {
    return shrink(job.f).then(function (blob) {
      return new Promise(function (res) {
        var fd = new FormData(); fd.append('do', 'gal_upload_ajax'); fd.append('_csrf', csrf);
        lastCat = $('#uplcat').value; fd.append('cat', lastCat); fd.append('orig', job.f.name);
        fd.append('img', blob, job.f.name.replace(/\.\w+$/, '') + (blob === job.f ? job.f.name.replace(/^.*(\.\w+)$/, '$1') : '.jpg'));
        var x = new XMLHttpRequest(), st = $('.upl__st', job.li), bar = $('.prog i', job.li);
        x.open('POST', location.pathname + '?p=gallery');
        x.upload.onprogress = function (e) { if (e.lengthComputable) { bar.style.width = Math.round(e.loaded / e.total * 100) + '%'; st.textContent = Math.round(e.loaded / e.total * 100) + ' %'; } };
        x.onload = function () {
          var d; try { d = JSON.parse(x.responseText); } catch (e) { d = { ok: false, error: 'Relácia vypršala alebo server vrátil chybu – obnovte stránku.' }; }
          if (d.ok) { okCount++; job.li.classList.add('is-ok'); st.textContent = '✓ hotovo'; bar.style.width = '100%'; }
          else { job.li.classList.add('is-err'); st.textContent = d.error || 'Chyba'; st.title = d.error || ''; }
          res();
        };
        x.onerror = function () { job.li.classList.add('is-err'); st.textContent = 'Chyba spojenia'; res(); };
        st.textContent = 'nahrávam…'; x.send(fd);
      });
    });
  }
  function run() {
    busy = true;
    (function next() {
      var job = queue.shift();
      if (!job) {
        busy = false;
        if (okCount) {
          var note = document.createElement('li'); note.className = 'upl__done';
          note.innerHTML = '<span>Nahrané fotky: <b>' + okCount + '</b>. Zobrazia sa v galérii po obnovení.</span> <a class="btn btn--primary btn--sm" href="?p=gallery&c=' + encodeURIComponent(lastCat) + '">Zobraziť v galérii</a>';
          list.appendChild(note);
          if (!$$('.is-err', list).length) setTimeout(function () { if (!dirty) location.href = '?p=gallery&c=' + encodeURIComponent(lastCat); }, 1600);
        }
        return;
      }
      upload(job).then(next);
    })();
  }
})();
