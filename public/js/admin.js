(function () {
  'use strict';
  const $$ = (s, el = document) => Array.from(el.querySelectorAll(s));

  // Image preview
  $$('[data-preview-input]').forEach((input) => input.addEventListener('change', () => {
    const file = input.files[0];
    const prev = input.closest('.img-field').querySelector('[data-preview]');
    if (file && prev) prev.style.backgroundImage = `url('${URL.createObjectURL(file)}')`;
  }));

  // Gallery: remove an existing image
  document.addEventListener('click', (e) => {
    const rm = e.target.closest('[data-gallery] [data-remove]');
    if (rm) rm.closest('.g').remove();
  });

  // Repeater rows
  $$('[data-repeater]').forEach((rep) => {
    const rows = rep.querySelector('[data-rows]');
    const tpl = rep.querySelector('template');
    let n = rows.children.length + 1000;
    rep.querySelector('[data-add-row]').addEventListener('click', () => {
      rows.insertAdjacentHTML('beforeend', tpl.innerHTML.replaceAll('__i__', n++));
      rows.lastElementChild.querySelector('input, textarea')?.focus();
    });
    rep.addEventListener('click', (e) => {
      const b = e.target.closest('[data-remove-row]');
      if (b) b.closest('.row').remove();
    });
  });

  // Bulk selection
  const bulk = document.getElementById('bulk');
  const sync = () => {
    const n = $$('[data-check]:checked').length;
    if (!bulk) return;
    bulk.classList.toggle('show', n > 0);
    bulk.querySelector('[data-bulk-count]').textContent = n + ' selected';
  };
  document.querySelector('[data-check-all]')?.addEventListener('change', (e) => {
    $$('[data-check]').forEach((c) => (c.checked = e.target.checked));
    sync();
  });
  $$('[data-check]').forEach((c) => c.addEventListener('change', sync));

  // Warn about unsaved changes
  $$('form[enctype]').forEach((form) => {
    let dirty = false;
    form.addEventListener('input', () => (dirty = true));
    form.addEventListener('trix-change', () => (dirty = true));
    form.addEventListener('submit', () => (dirty = false));
    addEventListener('beforeunload', (e) => { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
  });

  // Trix: no file attachments (use image fields instead)
  addEventListener('trix-file-accept', (e) => e.preventDefault());
})();
