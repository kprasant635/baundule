/* Front-end behaviour: no framework, no build step. */
(function () {
  'use strict';
  const $ = (s, el = document) => el.querySelector(s);
  const $$ = (s, el = document) => Array.from(el.querySelectorAll(s));
  const csrf = $('meta[name="csrf-token"]')?.content;
  const fmt = (n) => (window.APP?.currency || '$') + Number(n).toLocaleString(undefined, { maximumFractionDigits: 2 });

  // Sticky header shadow
  const header = $('#header');
  addEventListener('scroll', () => header?.classList.toggle('scrolled', scrollY > 10), { passive: true });

  // Mobile nav & search popover
  $('#navToggle')?.addEventListener('click', (e) => { e.stopPropagation(); $('#nav').classList.toggle('open'); });
  $('#searchToggle')?.addEventListener('click', (e) => {
    e.stopPropagation();
    const pop = $('#searchPop');
    pop.classList.toggle('open');
    if (pop.classList.contains('open')) $('input', pop).focus();
  });
  document.addEventListener('click', (e) => {
    if (!e.target.closest('#nav')) $('#nav')?.classList.remove('open');
    if (!e.target.closest('#searchPop')) $('#searchPop')?.classList.remove('open');
  });

  // Flash message auto-hide
  $$('.flash').forEach((f) => setTimeout(() => { f.style.transition = 'opacity .4s'; f.style.opacity = 0; setTimeout(() => f.remove(), 400); }, 4500));

  // Sliders with dots (CSS scroll-snap does the sliding)
  $$('[data-slider]').forEach((slider) => {
    const track = $('.slider-track', slider);
    const dots = $('.dots', slider);
    if (!track || !dots) return;
    const build = () => {
      const pages = Math.max(1, Math.ceil(track.scrollWidth / track.clientWidth - 0.05));
      dots.innerHTML = '';
      if (pages < 2) return;
      for (let i = 0; i < pages; i++) {
        const b = document.createElement('button');
        b.type = 'button';
        b.setAttribute('aria-label', 'Go to slide ' + (i + 1));
        b.addEventListener('click', () => track.scrollTo({ left: i * track.clientWidth, behavior: 'smooth' }));
        dots.appendChild(b);
      }
      sync();
    };
    const sync = () => {
      const i = Math.round(track.scrollLeft / track.clientWidth);
      $$('button', dots).forEach((b, n) => b.classList.toggle('on', n === i));
    };
    track.addEventListener('scroll', () => requestAnimationFrame(sync), { passive: true });
    addEventListener('resize', build);
    build();
    // Auto-advance single-item sliders (testimonials)
    if (slider.classList.contains('cols-1')) {
      setInterval(() => {
        if (document.hidden || slider.matches(':hover')) return;
        const next = track.scrollLeft + track.clientWidth >= track.scrollWidth - 5 ? 0 : track.scrollLeft + track.clientWidth;
        track.scrollTo({ left: next, behavior: 'smooth' });
      }, 6000);
    }
  });

  // Auto-submit filters
  $$('[data-auto]').forEach((el) => el.addEventListener('change', () => (el.form || $('#filters'))?.submit()));

  // Dual price range
  $$('[data-range]').forEach((r) => {
    const [a, b] = $$('input[type=range]', r);
    const fill = $('.fill', r);
    const max = Number(r.dataset.max) || 1;
    const wrap = r.parentElement;
    const update = (src) => {
      let lo = Number(a.value), hi = Number(b.value);
      if (lo > hi) { if (src === a) a.value = lo = hi; else b.value = hi = lo; }
      fill.style.left = (lo / max) * 100 + '%';
      fill.style.right = 100 - (hi / max) * 100 + '%';
      $('[data-min-label]', wrap).textContent = fmt(lo);
      $('[data-max-label]', wrap).textContent = fmt(hi);
    };
    a.addEventListener('input', () => update(a));
    b.addEventListener('input', () => update(b));
    update();
  });

  // Booking widget: quantity steppers & live total
  $$('[data-booking]').forEach((form) => {
    const prices = JSON.parse(form.dataset.booking);
    const total = $('[data-total]', form);
    const recalc = () => {
      let sum = 0;
      for (const k in prices) sum += (Number(form.elements[k]?.value) || 0) * prices[k];
      total.textContent = fmt(sum);
    };
    $$('[data-step]', form).forEach((btn) => btn.addEventListener('click', () => {
      const input = $('input', btn.parentElement);
      const v = Math.min(Number(input.max) || 100, Math.max(0, (Number(input.value) || 0) + Number(btn.dataset.step)));
      input.value = v;
      recalc();
    }));
    recalc();
  });

  // Availability calendar on the tour page: picking a day fills the booking date
  $$('[data-calendar]').forEach((cal) => {
    const grid = $('[data-cal-grid]', cal);
    const title = $('[data-cal-title]', cal);
    const min = new Date(cal.dataset.min + 'T00:00:00');
    const dateInput = $('#travel_date');
    let view = new Date(min.getFullYear(), min.getMonth(), 1);
    const iso = (d) => d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
    const render = () => {
      title.textContent = view.toLocaleString(undefined, { month: 'long', year: 'numeric' });
      grid.innerHTML = '';
      ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'].forEach((d) => grid.insertAdjacentHTML('beforeend', `<div class="dow">${d}</div>`));
      const offset = (view.getDay() + 6) % 7;
      for (let i = 0; i < offset; i++) grid.insertAdjacentHTML('beforeend', '<div class="pad"></div>');
      const days = new Date(view.getFullYear(), view.getMonth() + 1, 0).getDate();
      for (let d = 1; d <= days; d++) {
        const date = new Date(view.getFullYear(), view.getMonth(), d);
        const b = document.createElement('button');
        b.type = 'button';
        b.innerHTML = `<b>${d}</b><small>${cal.dataset.price}</small>`;
        b.disabled = date < min;
        if (dateInput?.value === iso(date)) b.classList.add('sel');
        b.addEventListener('click', () => {
          if (dateInput) { dateInput.value = iso(date); dateInput.dispatchEvent(new Event('change')); } // re-renders with .sel
          dateInput?.closest('form')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
        grid.appendChild(b);
      }
      $('[data-cal-prev]', cal).disabled = view <= new Date(min.getFullYear(), min.getMonth(), 1);
    };
    $('[data-cal-prev]', cal).addEventListener('click', () => { view.setMonth(view.getMonth() - 1); render(); });
    $('[data-cal-next]', cal).addEventListener('click', () => { view.setMonth(view.getMonth() + 1); render(); });
    dateInput?.addEventListener('change', () => {
      if (!dateInput.value) return;
      const d = new Date(dateInput.value + 'T00:00:00');
      view = new Date(d.getFullYear(), d.getMonth(), 1);
      render();
    });
    render();
  });

  // Lightbox for galleries and videos
  const lb = $('#lightbox');
  const stage = lb && $('.lb-stage', lb);
  let items = [], idx = 0;
  const show = () => {
    stage.innerHTML = `<img src="${items[idx]}" alt="">`;
    const many = items.length > 1;
    $('.lb-prev', lb).style.display = $('.lb-next', lb).style.display = many ? '' : 'none';
  };
  const open = (list, i) => { items = list; idx = i; show(); lb.classList.add('open'); document.body.style.overflow = 'hidden'; };
  const close = () => { lb.classList.remove('open'); stage.innerHTML = ''; document.body.style.overflow = ''; };
  document.addEventListener('click', (e) => {
    const t = e.target.closest('[data-open]');
    const g = t?.closest('[data-gallery]');
    if (t && g) { e.preventDefault(); open(JSON.parse(g.dataset.gallery), Number(t.dataset.open) || 0); }
    const v = e.target.closest('[data-video]');
    if (v) {
      const m = v.href.match(/(?:youtu\.be\/|v=|embed\/)([\w-]{11})/);
      if (!m) return; // not YouTube: let the link open normally
      e.preventDefault();
      stage.innerHTML = `<iframe src="https://www.youtube.com/embed/${m[1]}?autoplay=1" allow="autoplay; encrypted-media; fullscreen" allowfullscreen></iframe>`;
      $('.lb-prev', lb).style.display = $('.lb-next', lb).style.display = 'none';
      lb.classList.add('open');
    }
  });
  lb?.addEventListener('click', (e) => { if (e.target === lb || e.target.closest('.lb-close')) close(); });
  $('.lb-prev', lb || document)?.addEventListener('click', () => { idx = (idx - 1 + items.length) % items.length; show(); });
  $('.lb-next', lb || document)?.addEventListener('click', () => { idx = (idx + 1) % items.length; show(); });
  document.addEventListener('keydown', (e) => {
    if (!lb?.classList.contains('open')) return;
    if (e.key === 'Escape') close();
    if (e.key === 'ArrowLeft' && items.length > 1) $('.lb-prev', lb).click();
    if (e.key === 'ArrowRight' && items.length > 1) $('.lb-next', lb).click();
  });

  // Wishlist hearts
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-wish]');
    if (!btn) return;
    e.preventDefault();
    if (!window.APP?.authed) { location.href = window.APP.loginUrl; return; }
    try {
      const res = await fetch(btn.dataset.wish, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' } });
      const data = await res.json();
      $$(`[data-wish="${btn.dataset.wish}"]`).forEach((b) => {
        b.classList.toggle('on', data.added);
        if (!b.classList.contains('wish')) b.style.color = data.added ? 'var(--primary)' : '';
      });
    } catch (_) { /* ignore network errors */ }
  });

  // Share / copy link
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-share]');
    if (!btn) return;
    if (navigator.share) { try { await navigator.share({ title: document.title, url: location.href }); } catch (_) {} return; }
    try { await navigator.clipboard.writeText(location.href); btn.title = 'Link copied!'; alert('Link copied to clipboard'); } catch (_) {}
  });
})();
