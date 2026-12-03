"use strict";

const CACHE_NAME = "siakad-static-v3";
const OFFLINE_URL = '/offline.html';

const filesToCache = [
    OFFLINE_URL
];

const staticAssetPrefixes = [
    '/dashboard/dist/',
    '/dist/assets/',
    '/vendor/fontawesome/',
    '/css/',
    '/js/',
    '/build/'
];

self.addEventListener("install", (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => cache.addAll(filesToCache))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener("fetch", (event) => {
    // Only intercept GET requests
    if (event.request.method !== 'GET') {
        return;
    }

    const url = new URL(event.request.url);
    if (url.origin !== self.location.origin) {
        return;
    }

    // Cache-First with background refresh for static vendor/theme assets across all pages
    if (staticAssetPrefixes.some(prefix => url.pathname.startsWith(prefix))) {
        event.respondWith(
            caches.match(event.request).then((cached) => {
                const networkFetch = fetch(event.request).then((networkResponse) => {
                    if (networkResponse && networkResponse.ok) {
                        const clone = networkResponse.clone();
                        caches.open(CACHE_NAME).then((cache) => cache.put(event.request, clone));
                    }
                    return networkResponse;
                }).catch(() => cached);
                return cached || networkFetch;
            })
        );
        return;
    }

    // Bypass Service Worker entirely for admin, backend, and API routes to prevent navigation drops
    const bypassPrefixes = [
        '/web-admin', '/akademik', '/finance', '/admisi',
        '/kemahasiswaan', '/it', '/library', '/umum',
        '/signin', '/logout', '/api', '/webhook', '/storage', '/dashboard'
    ];

    if (bypassPrefixes.some(prefix => url.pathname.startsWith(prefix))) {
        return;
    }

    if (event.request.mode === 'navigate') {
        event.respondWith(
            fetch(event.request)
                .catch(async () => {
                    const cached = await caches.match(OFFLINE_URL);
                    return cached || new Response('Offline', { status: 503, headers: { 'Content-Type': 'text/plain' } });
                })
        );
    } else {
        event.respondWith(
            caches.match(event.request)
                .then((response) => {
                    return response || fetch(event.request);
                })
        );
    }
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames.map((cacheName) => {
                    if (cacheName !== CACHE_NAME) {
                        return caches.delete(cacheName);
                    }
                })
            );
        }).then(() => self.clients.claim())
    );
});
