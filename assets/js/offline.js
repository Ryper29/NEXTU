/* Dukungan Mode Luring (PWA Service Worker + Antrean Sinkronisasi Otomatis) */
(function () {
  'use strict';

  const QUEUE_KEY = 'nextu_offline_queue_v1';
  const banner = document.getElementById('offline-banner');
  const basePath = document.documentElement.dataset.baseUrl || '/';

  // Daftarkan Service Worker
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
      navigator.serviceWorker.register(basePath + 'sw.js').catch(() => {});
    });
  }

  function loadQueue() {
    try {
      const raw = localStorage.getItem(QUEUE_KEY);
      return raw ? JSON.parse(raw) : [];
    } catch (e) {
      return [];
    }
  }

  function saveQueue(arr) {
    try {
      localStorage.setItem(QUEUE_KEY, JSON.stringify(arr));
    } catch (e) {}
  }

  function updateBanner(customText) {
    if (!banner) return;
    const q = loadQueue();
    if (!navigator.onLine) {
      banner.textContent =
        'Mode luring (offline) aktif: kamu tetap bisa membaca materi, menjelajah, dan mengisi formulir. Jawaban disimpan sementara di perangkat dan akan tersinkron otomatis saat internet tersambung.';
      banner.classList.add('show');
    } else if (customText) {
      banner.textContent = customText;
      banner.classList.add('show');
      setTimeout(() => banner.classList.remove('show'), 3500);
    } else if (q.length > 0) {
      banner.textContent = 'Menyinkronkan ' + q.length + ' perubahan luring ke server...';
      banner.classList.add('show');
    } else {
      banner.classList.remove('show');
    }
  }

  async function flushQueue() {
    if (!navigator.onLine) return;
    const queue = loadQueue();
    if (!queue.length) return;

    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrf = csrfMeta ? csrfMeta.content : '';
    const remaining = [];
    let syncedCount = 0;

    for (const item of queue) {
      try {
        const res = await fetch(basePath + 'api/sync.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': csrf,
          },
          body: JSON.stringify(item),
        });
        if (res.ok) {
          syncedCount++;
        } else {
          remaining.push(item);
        }
      } catch (e) {
        remaining.push(item);
      }
    }

    saveQueue(remaining);
    if (syncedCount > 0) {
      updateBanner('Koneksi kembali aktif: ' + syncedCount + ' data luring berhasil disinkronkan ke server.');
    } else {
      updateBanner();
    }
  }

  // Tangkap submit formulir yang mendukung simpan luring (data-offline-form="tipe")
  document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!form || !form.dataset || !form.dataset.offlineForm) return;
    if (navigator.onLine) return; // Biarkan submit normal ke server saat online

    e.preventDefault();
    const fd = new FormData(form);
    const payload = {};
    for (const [k, v] of fd.entries()) {
      if (k === 'csrf_token') continue;
      if (k.endsWith('[]')) {
        const key = k.slice(0, -2);
        if (!Array.isArray(payload[key])) payload[key] = [];
        payload[key].push(v);
      } else {
        payload[k] = v;
      }
    }

    const queue = loadQueue();
    queue.push({
      tipe: form.dataset.offlineForm,
      data: payload,
      waktu: new Date().toISOString(),
    });
    saveQueue(queue);
    updateBanner('Tersimpan di perangkat (mode luring). Data akan dikirim otomatis begitu internet tersambung kembali.');
    window.alert('Kamu sedang luring (offline). Jawabanmu sudah aman tersimpan di perangkat ini dan akan otomatis tersinkron ke akunmu saat internet kembali tersambung.');
  });

  window.addEventListener('online', () => {
    updateBanner();
    flushQueue();
  });
  window.addEventListener('offline', () => updateBanner());

  updateBanner();
  if (navigator.onLine) flushQueue();
})();
