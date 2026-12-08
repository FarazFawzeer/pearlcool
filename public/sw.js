// Pearlcool Billing service worker: makes the app installable and keeps
// static files (CSS, JS, fonts, images) cached so screens open fast.
// Pages and PDFs always come from the server (data must be fresh).
const CACHE = 'pearlcool-static-v1';
const OFFLINE_HTML = `<!doctype html><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Offline</title><body style="font-family:system-ui;background:#0b1f4b;color:#fff;display:grid;place-items:center;height:100vh;margin:0;text-align:center">
<div><h2>You're offline</h2><p style="color:#a9c3ea">Connect to the internet and try again.</p>
<button onclick="location.reload()" style="padding:12px 22px;border:0;border-radius:12px;background:#22b8ec;color:#fff;font-weight:600">Retry</button></div>`;

self.addEventListener('install', () => self.skipWaiting());

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k))))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET') return;
    const url = new URL(req.url);

    // Static assets: cache first
    if (url.origin === location.origin && /^\/(build|images|fonts)\//.test(url.pathname)) {
        event.respondWith(
            caches.match(req).then((hit) => hit || fetch(req).then((res) => {
                if (res.ok) {
                    const copy = res.clone();
                    caches.open(CACHE).then((c) => c.put(req, copy));
                }
                return res;
            }))
        );
        return;
    }

    // Pages: network, with a friendly offline screen
    if (req.mode === 'navigate') {
        event.respondWith(fetch(req).catch(() => new Response(OFFLINE_HTML, { headers: { 'Content-Type': 'text/html' } })));
    }
});
