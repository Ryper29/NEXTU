/* Interaksi UI NEXTU: Tema Light/Dark, Filter, Langkah Dinamis, Salin Ringkasan */
(function () {
  'use strict';

  const META_CS = document.querySelector('meta[name="color-scheme"]');
  const ROOT = document.documentElement;
  const STORAGE_KEY = 'nextu-color-scheme';

  function getSystemScheme() {
    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }

  function getStoredScheme() {
    try {
      return localStorage.getItem(STORAGE_KEY);
    } catch (e) {
      return null;
    }
  }

  function applyScheme(value) {
    const scheme = value === 'dark' || value === 'light' ? value : 'light dark';
    if (META_CS) META_CS.setAttribute('content', scheme);
    if (value === 'dark' || value === 'light') {
      ROOT.setAttribute('data-theme', value);
    } else {
      ROOT.removeAttribute('data-theme');
    }
    const rendered = value || getSystemScheme();
    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
      btn.setAttribute('aria-label', rendered === 'dark' ? 'Beralih ke mode terang' : 'Beralih ke mode gelap');
      btn.setAttribute('title', rendered === 'dark' ? 'Mode terang' : 'Mode gelap');
      const iconLight = btn.querySelector('[data-icon-light]');
      const iconDark = btn.querySelector('[data-icon-dark]');
      if (iconLight && iconDark) {
        iconLight.style.display = rendered === 'dark' ? 'inline-flex' : 'none';
        iconDark.style.display = rendered === 'dark' ? 'none' : 'inline-flex';
      }
    });
    document.querySelectorAll('[data-theme-select]').forEach((sel) => {
      sel.value = value || 'system';
    });
  }

  function toggleScheme() {
    const sys = getSystemScheme();
    const cur = getStoredScheme() || sys;
    const target = cur === 'dark' ? 'light' : 'dark';
    try {
      if (target === sys) {
        localStorage.removeItem(STORAGE_KEY);
        applyScheme(null);
      } else {
        localStorage.setItem(STORAGE_KEY, target);
        applyScheme(target);
      }
    } catch (e) {
      applyScheme(target);
    }
  }

  function dismissToast(el) {
    if (!el || el.classList.contains('closing')) return;
    el.classList.add('closing');
    setTimeout(() => {
      const stack = el.parentElement;
      el.remove();
      if (stack && !stack.children.length) stack.remove();
    }, 240);
  }

  function initToast(el) {
    const ms = parseInt(el.dataset.autoDismiss || '4000', 10);
    if (!ms || ms < 500) return;
    let timer = setTimeout(() => dismissToast(el), ms);
    el.addEventListener('mouseenter', () => clearTimeout(timer));
    el.addEventListener('mouseleave', () => { timer = setTimeout(() => dismissToast(el), 2200); });
  }

  function showToast(message, type = 'error') {
    let stack = document.getElementById('toast-stack');
    if (!stack) {
      stack = document.createElement('div');
      stack.id = 'toast-stack';
      stack.className = 'toast-stack';
      stack.setAttribute('aria-live', 'polite');
      document.body.appendChild(stack);
    }
    const item = document.createElement('div');
    item.className = 'toast-item toast-' + type;
    item.setAttribute('role', type === 'error' ? 'alert' : 'status');
    item.dataset.autoDismiss = '4000';
    item.innerHTML =
      '<div class="toast-body"></div>' +
      '<button type="button" class="toast-close" data-toast-close aria-label="Tutup notifikasi">' +
      '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>' +
      '</button>';
    item.querySelector('.toast-body').textContent = message;
    stack.appendChild(item);
    initToast(item);
  }

  document.querySelectorAll('.toast-item').forEach(initToast);

  function closeSheet() {
    const sh = document.getElementById('mobile-menu-sheet');
    const bd = document.getElementById('sheet-backdrop');
    const btn = document.querySelector('[data-sheet-open]');
    if (sh) {
      sh.classList.remove('open');
      sh.setAttribute('aria-hidden', 'true');
    }
    if (bd) bd.hidden = true;
    if (btn) btn.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  document.addEventListener('click', (e) => {
    const closeToastBtn = e.target.closest('[data-toast-close]');
    if (closeToastBtn) {
      dismissToast(closeToastBtn.closest('.toast-item'));
      return;
    }

    const pwBtn = e.target.closest('[data-toggle-password]');
    if (pwBtn) {
      const inp = document.getElementById(pwBtn.dataset.togglePassword);
      if (inp) {
        const show = inp.type === 'password';
        inp.type = show ? 'text' : 'password';
        pwBtn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Lihat kata sandi');
        const eyeOn = pwBtn.querySelector('[data-eye-show]');
        const eyeOff = pwBtn.querySelector('[data-eye-hide]');
        if (eyeOn && eyeOff) {
          eyeOn.style.display = show ? 'none' : 'inline-flex';
          eyeOff.style.display = show ? 'inline-flex' : 'none';
        }
      }
      return;
    }

    const openSheet = e.target.closest('[data-sheet-open]');
    if (openSheet) {
      const sh = document.getElementById('mobile-menu-sheet');
      const bd = document.getElementById('sheet-backdrop');
      if (sh && bd) {
        const isOpen = sh.classList.contains('open');
        if (isOpen) {
          closeSheet();
        } else {
          sh.classList.add('open');
          sh.setAttribute('aria-hidden', 'false');
          bd.hidden = false;
          openSheet.setAttribute('aria-expanded', 'true');
          document.body.style.overflow = 'hidden';
        }
      }
      return;
    }

    if (e.target.closest('[data-sheet-close]') || e.target.id === 'sheet-backdrop') {
      closeSheet();
      return;
    }

    const tBtn = e.target.closest('[data-theme-toggle]');
    if (tBtn) {
      toggleScheme();
      return;
    }

    const copyBtn = e.target.closest('[data-copy-target]');
    if (copyBtn) {
      const target = document.getElementById(copyBtn.dataset.copyTarget);
      if (!target) return;
      const text = target.innerText || target.value || '';
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(() => {
          const old = copyBtn.textContent;
          copyBtn.textContent = 'Ringkasan tersalin';
          setTimeout(() => { copyBtn.textContent = old; }, 2000);
        });
      }
      return;
    }

    const printBtn = e.target.closest('[data-print]');
    if (printBtn) {
      window.print();
      return;
    }

    const addStepBtn = e.target.closest('[data-add-step]');
    if (addStepBtn) {
      const container = document.getElementById('langkah-container');
      if (!container) return;
      const idx = container.querySelectorAll('.step-row').length + 1;
      const row = document.createElement('div');
      row.className = 'step-row';
      row.innerHTML =
        '<input type="text" name="langkah[]" class="input" maxlength="180" placeholder="Langkah ke-' + idx + '">' +
        '<button type="button" class="btn btn-quiet-danger btn-sm" data-remove-step aria-label="Hapus langkah">Hapus</button>';
      container.appendChild(row);
      return;
    }

    const remStepBtn = e.target.closest('[data-remove-step]');
    if (remStepBtn) {
      const container = document.getElementById('langkah-container');
      if (container && container.querySelectorAll('.step-row').length > 1) {
        remStepBtn.closest('.step-row').remove();
      }
      return;
    }

    const confirmBtn = e.target.closest('[data-confirm]');
    if (confirmBtn) {
      if (!window.confirm(confirmBtn.dataset.confirm)) {
        e.preventDefault();
      }
    }
  });

  document.addEventListener('change', (e) => {
    const sel = e.target.closest('[data-theme-select]');
    if (sel) {
      const val = sel.value;
      try {
        if (val === 'system') localStorage.removeItem(STORAGE_KEY);
        else localStorage.setItem(STORAGE_KEY, val);
      } catch (err) {}
      applyScheme(val === 'system' ? null : val);
    }
  });

  window.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeSheet();
    }
  });

  window.addEventListener('storage', (e) => {
    if (e.key === STORAGE_KEY) applyScheme(e.newValue);
  });

  // Inisialisasi tampilan tombol tema
  applyScheme(getStoredScheme());

  // Filter & Pencarian Katalog (Profesi / Jurusan) tanpa reload halaman
  const searchInp = document.querySelector('[data-catalog-search]');
  const filterBtns = document.querySelectorAll('[data-catalog-filter]');
  const items = document.querySelectorAll('[data-catalog-item]');
  const emptyNote = document.getElementById('catalog-empty');
  let activeType = 'ALL';

  function applyCatalogFilter() {
    if (!items.length) return;
    const q = (searchInp ? searchInp.value : '').trim().toLowerCase();
    let visible = 0;
    items.forEach((el) => {
      const text = (el.dataset.searchText || '').toLowerCase();
      const types = (el.dataset.types || '').split(',');
      const matchText = !q || text.includes(q);
      const matchType = activeType === 'ALL' || types.includes(activeType);
      const show = matchText && matchType;
      el.hidden = !show;
      if (show) visible++;
    });
    if (emptyNote) emptyNote.hidden = visible > 0;
  }

  if (searchInp) {
    searchInp.addEventListener('input', applyCatalogFilter);
  }
  filterBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      activeType = btn.dataset.catalogFilter || 'ALL';
      filterBtns.forEach((b) => b.classList.toggle('active', b === btn));
      applyCatalogFilter();
    });
  });

  // Master-Detail Ruang Materi (pindah topik tanpa melompat ke atas)
  const materiBtns = document.querySelectorAll('[data-materi-trigger]');
  const materiPanels = document.querySelectorAll('[data-materi-panel]');
  if (materiBtns.length && materiPanels.length) {
    materiBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const id = btn.dataset.materiTrigger;
        materiBtns.forEach((b) => b.classList.toggle('active', b === btn));
        materiPanels.forEach((p) => { p.hidden = p.dataset.materiPanel !== id; });
      });
    });
  }

  // Validasi form Bahasa Indonesia tanpa popup bawaan browser ("Please fill out this field")
  document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!form || form.tagName !== 'FORM' || !form.hasAttribute('novalidate')) return;

    let firstBad = null;
    let missingRadioGroups = 0;
    const checkedRadioNames = new Set();

    form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
    form.querySelectorAll('.card-invalid').forEach((el) => el.classList.remove('card-invalid'));

    for (const el of form.elements) {
      if (!el.matches || !el.matches('input, select, textarea') || el.disabled) continue;

      if (el.type === 'radio') {
        if (!el.required || checkedRadioNames.has(el.name)) continue;
        checkedRadioNames.add(el.name);
        const group = form.querySelectorAll('input[type="radio"][name="' + CSS.escape(el.name) + '"]');
        const anyChecked = Array.from(group).some((r) => r.checked);
        if (!anyChecked) {
          missingRadioGroups++;
          const card = el.closest('.card') || el.closest('[role="radiogroup"]');
          if (card) card.classList.add('card-invalid');
          if (!firstBad) firstBad = card || el;
        }
        continue;
      }

      if (!el.checkValidity()) {
        if (el.type === 'checkbox') {
          const wrap = el.closest('.checkbox-row');
          if (wrap) wrap.classList.add('is-invalid');
        } else {
          el.classList.add('is-invalid');
        }
        if (!firstBad) firstBad = el;
      }
    }

    if (firstBad) {
      e.preventDefault();
      if (typeof firstBad.focus === 'function' && firstBad.matches('input, select, textarea')) {
        firstBad.focus({ preventScroll: false });
      }
      firstBad.scrollIntoView({ behavior: 'smooth', block: 'center' });
      if (missingRadioGroups > 0) {
        showToast('Masih ada ' + missingRadioGroups + ' pernyataan yang belum dipilih. Lengkapi yang bertanda merah ya.', 'error');
      }
    }
  });

  document.addEventListener('input', (e) => {
    const el = e.target;
    if (!el || !el.classList) return;
    if (el.classList.contains('is-invalid') && el.checkValidity()) {
      el.classList.remove('is-invalid');
    }
  });

  document.addEventListener('change', (e) => {
    const el = e.target;
    if (!el) return;
    if (el.type === 'radio') {
      const card = el.closest('.card-invalid');
      if (card) card.classList.remove('card-invalid');
    } else if (el.type === 'checkbox') {
      const wrap = el.closest('.checkbox-row.is-invalid');
      if (wrap && el.checked) wrap.classList.remove('is-invalid');
    } else if (el.classList && el.classList.contains('is-invalid') && el.checkValidity()) {
      el.classList.remove('is-invalid');
    }
  });
})();
