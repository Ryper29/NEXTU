/* Service Worker NEXTU - Solusi Luring (Offline-First, cache-busting akurat) */
const CACHE_NAME = 'nextu-cache-v10';
const CORE_ASSETS = [
  './',
  './index.php',
  './manifest.json',
  './assets/css/fonts.css',
  './assets/css/app.css',
  './assets/css/print.css',
  './assets/fonts/baloo-2.woff2',
  './assets/fonts/nunito.woff2',
  './assets/js/app.js',
  './assets/js/offline.js',
  './assets/img/logo.svg',
  './pages/materials.php',
  './pages/offline_worksheets.php'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll(CORE_ASSETS).catch(() => {}))
  );
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k)))
    )
  );
  self.clients.claim();
});

self.addEventListener('fetch', (event) => {
  const req = event.request;
  if (req.method !== 'GET') return;

  const url = new URL(req.url);
  if (url.origin !== self.location.origin) return;

  // Aset statis & font lokal: hormati ?v=filemtime(...) saat online, fallback ignoreSearch hanya saat offline
  if (/\.(css|js|svg|png|woff2|json)(\?.*)?$/i.test(url.pathname + url.search)) {
    event.respondWith(
      caches.match(req).then((exactCached) => {
        if (exactCached) return exactCached;
        return fetch(req)
          .then((res) => {
            if (res && res.status === 200) {
              const clone = res.clone();
              caches.open(CACHE_NAME).then((c) => c.put(req, clone));
            }
            return res;
          })
          .catch(() => caches.match(req, { ignoreSearch: true }));
      })
    );
    return;
  }

  // Halaman PHP/HTML: Network-First, fallback ke cache halaman saat offline
  event.respondWith(
    fetch(req)
      .then((res) => {
        if (res && res.status === 200 && res.headers.get('content-type')?.includes('text/html')) {
          const clone = res.clone();
          caches.open(CACHE_NAME).then((c) => c.put(req, clone));
        }
        return res;
      })
      .catch(() =>
        caches.match(req).then((cached) => cached || caches.match('./pages/offline_worksheets.php'))
      )
  );
});
