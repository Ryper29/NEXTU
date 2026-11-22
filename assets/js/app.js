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

  document.addEventListener('click', (e) => {
    const openDrawer = e.target.closest('[data-drawer-open]');
    if (openDrawer) {
      const sb = document.getElementById('app-sidebar');
      const bd = document.getElementById('drawer-backdrop');
      if (sb && bd) {
        sb.classList.add('open');
        bd.hidden = false;
        openDrawer.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
      }
      return;
    }

    if (e.target.closest('[data-drawer-close]') || e.target.id === 'drawer-backdrop') {
      const sb = document.getElementById('app-sidebar');
      const bd = document.getElementById('drawer-backdrop');
      const btn = document.querySelector('[data-drawer-open]');
      if (sb && bd) {
        sb.classList.remove('open');
        bd.hidden = true;
        if (btn) btn.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      }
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
      const sb = document.getElementById('app-sidebar');
      const bd = document.getElementById('drawer-backdrop');
      const btn = document.querySelector('[data-drawer-open]');
      if (sb && sb.classList.contains('open')) {
        sb.classList.remove('open');
        if (bd) bd.hidden = true;
        if (btn) btn.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      }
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
})();
