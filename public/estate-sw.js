// Never cache account pages, customer details, or stale property listings.
const cacheName = 'estate-offline-v1';
self.addEventListener('install', e => e.waitUntil(caches.open(cacheName).then(c=>c.add('/estate/offline.html'))));
self.addEventListener('fetch', e => {
    if (e.request.mode !== 'navigate' || e.request.method !== 'GET') return;
    e.respondWith(fetch(e.request).catch(()=>caches.match('/estate/offline.html')));
});
