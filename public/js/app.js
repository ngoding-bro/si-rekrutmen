(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Sidebar mobile
  const side = $('#side'), scrim = $('#scrim');
  const toggle = () => { side.classList.toggle('open'); scrim.classList.toggle('show'); };
  $('#menuBtn')?.addEventListener('click', toggle);
  scrim?.addEventListener('click', toggle);

  // Bayangan navbar publik saat scroll
  const nav = $('#pubNav');
  if (nav) addEventListener('scroll', () => nav.classList.toggle('scrolled', scrollY > 8), { passive: true });

  // Hitung naik pada angka statistik
  const countUp = (el) => {
    const to = +el.dataset.count;
    if (reduce || !to) { el.textContent = to; return; }
    const t0 = performance.now(), d = 1000;
    const step = (t) => {
      const p = Math.min((t - t0) / d, 1);
      el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3)));
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };
  const io = new IntersectionObserver((es) => es.forEach((e) => {
    if (e.isIntersecting) { io.unobserve(e.target); countUp(e.target); }
  }), { threshold: .4 });
  $$('[data-count]').forEach((el) => io.observe(el));

  // Bar progres dashboard
  requestAnimationFrame(() => setTimeout(() => $$('[data-w]').forEach((el) => { el.style.width = el.dataset.w + '%'; }), 120));

  // Toast
  $$('.toast').forEach((t) => new bootstrap.Toast(t, { delay: 4200 }).show());

  // Konfirmasi hapus (modal)
  const modalEl = $('#confirmModal');
  const modal = modalEl && new bootstrap.Modal(modalEl);
  let pending = null;
  document.addEventListener('submit', (e) => {
    const f = e.target;
    if (f.dataset.confirm && modal) {
      e.preventDefault();
      pending = f;
      $('#confirmText').textContent = f.dataset.confirm;
      modal.show();
    }
  });
  $('#confirmYes')?.addEventListener('click', () => { if (pending) { modal.hide(); pending.submit(); } });

  // Tombol loading agar tidak terkirim dua kali
  document.addEventListener('submit', (e) => {
    const f = e.target;
    if (e.defaultPrevented || (f.method || '').toLowerCase() === 'get') return;
    const b = f.querySelector('button:not([type=button])');
    if (b) setTimeout(() => {
      b.disabled = true;
      b.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
    }, 0);
  });
  addEventListener('pageshow', (e) => { if (e.persisted) location.reload(); });

  // Pencarian langsung (debounce) pada form [data-live]
  $$('form[data-live] input[name=q]').forEach((i) => {
    let t;
    i.addEventListener('input', () => { clearTimeout(t); t = setTimeout(() => i.form.submit(), 450); });
    if (i.value) { i.focus(); i.setSelectionRange(i.value.length, i.value.length); }
  });

  // Pratinjau file yang dipilih
  $$('input[type=file]').forEach((inp) => inp.addEventListener('change', () => {
    let box = inp.parentElement.querySelector('.file-pv');
    if (!box) { box = document.createElement('div'); box.className = 'file-pv mt-2'; inp.after(box); }
    box.innerHTML = '';
    const f = inp.files[0];
    if (!f) return;
    if (f.type.startsWith('image/')) {
      const im = new Image(); im.src = URL.createObjectURL(f); im.className = 'preview'; im.alt = 'Pratinjau';
      box.append(im);
    }
    const s = document.createElement('div');
    s.className = 'small text-muted mt-1';
    s.textContent = f.name + ' (' + Math.max(1, Math.round(f.size / 1024)) + ' KB)';
    box.append(s);
  }));

  // Toast dinamis
  const toast = (msg, err = false) => {
    const c = $('.toast-container'); if (!c) return;
    const el = document.createElement('div');
    el.className = 'toast text-bg-dark border-0';
    el.innerHTML = '<div class="d-flex"><div class="toast-body"><i class="bi bi-' + (err ? 'exclamation-circle-fill text-danger' : 'check-circle-fill text-warning') + ' me-2"></i></div><button class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>';
    $('.toast-body', el).append(document.createTextNode(msg));
    c.append(el); new bootstrap.Toast(el, { delay: 3200 }).show();
  };

  // Pipeline kanban: drag and drop + pilihan manual (untuk layar sentuh)
  if ($('.kb')) {
    const bodies = $$('.kb-body');
    let dragged = null;
    const refresh = () => bodies.forEach((b) => {
      const n = $$('.kb-card', b).length;
      b.classList.toggle('is-empty', n === 0);
      const badge = $('.kb-count', b.parentElement); if (badge) badge.textContent = n;
    });
    const move = async (card, body) => {
      const from = card.parentElement; if (from === body) return;
      const sel = $('.kb-move', card);
      body.prepend(card); sel.value = body.dataset.status; refresh();
      try {
        const res = await fetch(card.dataset.url, {
          method: 'PATCH',
          headers: { 'X-CSRF-TOKEN': $('meta[name=csrf-token]').content, 'Accept': 'application/json', 'Content-Type': 'application/json' },
          body: JSON.stringify({ status: body.dataset.status }),
        });
        if (!res.ok) throw new Error();
        toast((await res.json()).message);
      } catch (e) {
        from.prepend(card); sel.value = from.dataset.status; refresh();
        toast('Gagal mengubah status. Coba lagi.', true);
      }
    };
    $$('.kb-card').forEach((c) => {
      c.addEventListener('dragstart', (e) => { dragged = c; c.classList.add('drag'); e.dataTransfer.effectAllowed = 'move'; e.dataTransfer.setData('text/plain', c.dataset.id); });
      c.addEventListener('dragend', () => { c.classList.remove('drag'); bodies.forEach((b) => b.classList.remove('over')); });
      $('.kb-move', c).addEventListener('change', (e) => move(c, $('.kb-body[data-status="' + e.target.value + '"]')));
    });
    bodies.forEach((b) => {
      b.addEventListener('dragover', (e) => { e.preventDefault(); b.classList.add('over'); });
      b.addEventListener('dragleave', (e) => { if (!b.contains(e.relatedTarget)) b.classList.remove('over'); });
      b.addEventListener('drop', (e) => { e.preventDefault(); b.classList.remove('over'); if (dragged) move(dragged, b); });
    });
    refresh();
  }

  // Hormati preferensi "kurangi gerakan" untuk animasi SVG
  if (reduce) $$('svg').forEach((s) => s.pauseAnimations && s.pauseAnimations());
})();
