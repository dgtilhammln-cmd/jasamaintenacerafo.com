const CACHE_NAME = 'mse-cache-v1';

const STATIC_ASSETS = [
    '/css/app.css',
    '/vendor/swiper/swiper-bundle.min.css',
    '/vendor/swiper/swiper-bundle.min.js',
    '/vendor/glightbox/css/glightbox.min.css',
    '/vendor/glightbox/js/glightbox.min.js',
    '/vendor/aos/aos.css',
    '/vendor/aos/aos.js',
    '/vendor/lozad/lozad.min.js'
];

// Install: Cache critical static assets
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(STATIC_ASSETS).catch((err) => {
                console.warn('[SW] Cache addAll warning:', err);
            });
        }).then(() => self.skipWaiting())
    );
});

// Activate: Clean up old caches
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => {
            return Promise.all(
                keys.map((key) => {
                    if (key !== CACHE_NAME) {
                        return caches.delete(key);
                    }
                })
            );
        }).then(() => self.clients.claim())
    );
});

// Fetch: Smart caching strategy
self.addEventListener('fetch', (event) => {
    const url = new URL(event.request.url);

    // Bypass non-GET, admin paths, login, or external analytics/maps
    if (
        event.request.method !== 'GET' ||
        url.pathname.startsWith('/admin') ||
        url.pathname.startsWith('/api') ||
        url.pathname.includes('login') ||
        url.hostname.includes('google-analytics') ||
        url.hostname.includes('googleapis') ||
        url.hostname.includes('whatsapp')
    ) {
        return;
    }

    // Static Assets (CSS, JS, Fonts, Images): Cache First, fallback to Network
    if (
        url.pathname.startsWith('/vendor/') ||
        url.pathname.startsWith('/css/') ||
        url.pathname.startsWith('/js/') ||
        url.pathname.startsWith('/fonts/') ||
        url.pathname.match(/\.(png|jpe?g|webp|svg|ico|woff2?|ttf|css|js)$/)
    ) {
        event.respondWith(
            caches.match(event.request).then((cachedResponse) => {
                if (cachedResponse) {
                    return cachedResponse;
                }
                return fetch(event.request).then((networkResponse) => {
                    if (networkResponse && networkResponse.status === 200) {
                        const responseToCache = networkResponse.clone();
                        caches.open(CACHE_NAME).then((cache) => {
                            cache.put(event.request, responseToCache);
                        });
                    }
                    return networkResponse;
                });
            })
        );
        return;
    }

    // HTML / Dynamic pages: Network First with Cache Fallback
    if (event.request.mode === 'navigate' || event.request.headers.get('accept')?.includes('text/html')) {
        event.respondWith(
            fetch(event.request).then((networkResponse) => {
                if (networkResponse && networkResponse.status === 200) {
                    const responseToCache = networkResponse.clone();
                    caches.open(CACHE_NAME).then((cache) => {
                        cache.put(event.request, responseToCache);
                    });
                }
                return networkResponse;
            }).catch(() => {
                return caches.match(event.request);
            })
        );
    }
});
