// Naikkan versi saat halaman atau ikon offline berubah.
const CACHE_PREFIX = 'nexakun-offline-';
const CACHE_NAME = CACHE_PREFIX + 'v2';
const OFFLINE_PAGE = '/offline.html';
const OFFLINE_ICON = '/images/pwa/icon-192x192.png';

self.addEventListener('install', event => {
    const options = { cache: 'reload', credentials: 'omit', redirect: 'error' };
    event.waitUntil((async () => {
        const cache = await caches.open(CACHE_NAME);
        await cache.add(new Request(OFFLINE_PAGE, options));
        // Ikon yang gagal diunduh tidak boleh membatalkan halaman offline.
        try {
            await cache.add(new Request(OFFLINE_ICON, options));
        } catch (error) {
            console.warn('Ikon offline NEXAKUN belum tersedia.', error);
        }
    })());
});

self.addEventListener('activate', event => {
    event.waitUntil((async () => {
        const keys = await caches.keys();
        await Promise.all(keys
            .filter(key => key.startsWith(CACHE_PREFIX) && key !== CACHE_NAME)
            .map(key => caches.delete(key)));
        await self.clients.claim();
    })());
});

self.addEventListener('fetch', event => {
    const request = event.request;
    if (request.method !== 'GET') return;

    const url = new URL(request.url);
    if (url.origin !== self.location.origin || /^\/api(?:\/|$)/.test(url.pathname)) return;

    if (request.destination === 'image' && url.pathname === OFFLINE_ICON && !url.search) {
        event.respondWith(caches.match(OFFLINE_ICON, { cacheName: CACHE_NAME })
            .then(icon => icon || fetch(request)));
        return;
    }

    // Jangan simpan halaman Laravel, data akun, atau transaksi di Cache Storage.
    // Respons HTTP seperti 401, 404, dan 500 tetap ditampilkan dari server.
    if (request.mode === 'navigate') {
        event.respondWith(fetch(request).catch(async error => {
            const page = await caches.match(OFFLINE_PAGE, { cacheName: CACHE_NAME });
            if (!page) throw error;
            return page;
        }));
    }
});
