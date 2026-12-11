/*
 * DispatchOne service worker.
 *
 * Deliberately narrow scope:
 * - Only public, versioned static assets and the offline shell are cached.
 * - HTML documents, Livewire traffic, auth/session/CSRF requests and all
 *   business data are left to the browser's normal network path.
 * - No push, notification, background sync or queued business operations.
 */
'use strict';

const CACHE_PREFIX = 'dispatchone-static-';
const CACHE_VERSION = 'v1';
const CACHE_NAME = CACHE_PREFIX + CACHE_VERSION;
const OFFLINE_URL = '/offline.html';

const PRECACHE_URLS = [
    OFFLINE_URL,
    '/manifest.json',
    '/manifest.webmanifest',
    '/site.webmanifest',
    '/favicon.svg',
    '/favicon.ico',
    '/apple-touch-icon.png',
    '/icons/icon-192.png',
    '/icons/icon-512.png',
    '/icons/icon-maskable-192.png',
    '/icons/icon-maskable-512.png',
];

const ROOT_STATIC_FILES = new Set([
    '/manifest.webmanifest',
    '/site.webmanifest',
    '/favicon.svg',
    '/favicon.ico',
    '/apple-touch-icon.png',
    '/robots.txt',
]);

/**
 * Determine whether a request points only to a public static asset.
 *
 * /build/ contains Vite's hashed CSS, JS and font files. /icons/ contains
 * the generated PWA artwork. Everything else is intentionally excluded.
 */
function isCacheableAsset(request) {
    if (request.method !== 'GET') {
        return false;
    }

    const url = new URL(request.url);

    if (url.origin !== self.location.origin) {
        return false;
    }

    const path = url.pathname;

    return (
        path === OFFLINE_URL ||
        path.startsWith('/build/') ||
        path.startsWith('/icons/') ||
        ROOT_STATIC_FILES.has(path)
    );
}

function isSameOriginNavigation(request) {
    if (request.mode !== 'navigate' || request.method !== 'GET') {
        return false;
    }

    return new URL(request.url).origin === self.location.origin;
}

async function cacheFirst(request) {
    const cached = await caches.match(request);

    if (cached) {
        return cached;
    }

    const response = await fetch(request);

    // Never store redirects, errors, opaque responses or non-basic responses.
    if (response && response.ok && response.type === 'basic') {
        const cache = await caches.open(CACHE_NAME);
        await cache.put(request, response.clone());
    }

    return response;
}

async function navigationWithOfflineFallback(request) {
    try {
        return await fetch(request);
    } catch (error) {
        const cache = await caches.open(CACHE_NAME);
        const offlineResponse = await cache.match(OFFLINE_URL);

        if (offlineResponse) {
            return offlineResponse;
        }

        return new Response('You are offline.', {
            status: 503,
            headers: { 'Content-Type': 'text/plain; charset=utf-8' },
        });
    }
}

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => cache.addAll(PRECACHE_URLS)),
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        (async () => {
            const keys = await caches.keys();

            await Promise.all(
                keys
                    .filter((key) => key.startsWith(CACHE_PREFIX) && key !== CACHE_NAME)
                    .map((key) => caches.delete(key)),
            );

            await self.clients.claim();
        })(),
    );
});

self.addEventListener('message', (event) => {
    if (event.data && event.data.type === 'SKIP_WAITING') {
        self.skipWaiting();
    }
});

self.addEventListener('fetch', (event) => {
    const request = event.request;

    if (isSameOriginNavigation(request)) {
        // Network-first: an authenticated page is never served from a cache.
        // The only cached document is the public offline shell.
        event.respondWith(navigationWithOfflineFallback(request));
        return;
    }

    if (isCacheableAsset(request)) {
        event.respondWith(cacheFirst(request));
    }
});
