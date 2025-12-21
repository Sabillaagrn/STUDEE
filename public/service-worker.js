const CACHE_NAME = 'studee-v1';

const STATIC_ASSETS = [
  '/manifest.json',
  '/icons/icon-192.png',
  '/icons/icon-512.png',
];

/* ================= INSTALL ================= */
self.addEventListener('install', event => {
  self.skipWaiting();
  event.waitUntil(
    caches.open(CACHE_NAME).then(cache => {
      return cache.addAll(STATIC_ASSETS);
    })
  );
});

/* ================= ACTIVATE ================= */
self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(keys => {
      return Promise.all(
        keys.filter(key => key !== CACHE_NAME)
            .map(key => caches.delete(key))
      );
    })
  );
  self.clients.claim();
});

/* ================= FETCH ================= */
self.addEventListener('fetch', event => {

  // ⚠️ BIARKAN NAVIGATION (PAGE) KE NETWORK
  if (event.request.mode === 'navigate') {
    return;
  }

  // Cache-first untuk asset statis
  event.respondWith(
    caches.match(event.request).then(cached => {
      return cached || fetch(event.request);
    })
  );
});
