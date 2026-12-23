/**
 * Navegación sin recargar la página (≈3 KB).
 *
 * - Intercepta enlaces internos y formularios, descarga la nueva página con fetch
 *   y reemplaza solo las zonas marcadas con [data-nav-part]. El resto (menú, pie,
 *   scripts, fuentes) se mantiene, así la navegación es instantánea.
 * - Precarga la página al pasar el mouse o tocar un enlace.
 * - Barra de progreso, historial (atrás/adelante) y posición del scroll.
 * - Si algo no es compatible (otro layout, nueva versión de los archivos, error),
 *   cae a una navegación normal: nunca deja al usuario sin página.
 */

const PREFETCH_TTL = 20000; // ms que dura una página precargada
const MAX_CACHE = 15;

const cache = new Map();
let controller = null;
let progressTimer = null;

const layoutOf = (doc) => doc.querySelector('meta[name="nav-layout"]')?.content || '';
const assetsOf = (doc) => [...doc.querySelectorAll('link[rel="stylesheet"][href*="/build/"], script[src*="/build/"]')]
    .map((el) => el.getAttribute('href') || el.getAttribute('src'))
    .sort()
    .join('|');

const currentLayout = layoutOf(document);
const currentAssets = assetsOf(document);

/* ---------- Barra de progreso ---------- */
const bar = document.createElement('div');
bar.className = 'nav-progress';
bar.setAttribute('aria-hidden', 'true');
document.body.appendChild(bar);

function progressStart() {
    clearTimeout(progressTimer);
    bar.style.transition = 'none';
    bar.style.opacity = '1';
    bar.style.transform = 'scaleX(0)';
    requestAnimationFrame(() => {
        bar.style.transition = 'transform 8s cubic-bezier(.1,.7,.1,1)';
        bar.style.transform = 'scaleX(.85)';
    });
}

function progressDone() {
    bar.style.transition = 'transform .2s ease, opacity .3s ease .2s';
    bar.style.transform = 'scaleX(1)';
    bar.style.opacity = '0';
}

/* ---------- Utilidades ---------- */
function isInternalUrl(url) {
    return url.origin === location.origin && !/\.(pdf|zip|jpe?g|png|webp|svg|gif|docx?|xlsx?)$/i.test(url.pathname);
}

function samePageAnchor(url) {
    return url.hash && url.pathname === location.pathname && url.search === location.search;
}

function cacheSet(key, html) {
    cache.set(key, { html, time: Date.now() });

    if (cache.size > MAX_CACHE) {
        cache.delete(cache.keys().next().value);
    }
}

function cacheGet(key) {
    const hit = cache.get(key);

    if (hit && Date.now() - hit.time < PREFETCH_TTL) {
        return hit.html;
    }

    cache.delete(key);
    return null;
}

async function request(url, options = {}) {
    const response = await fetch(url, {
        credentials: 'same-origin',
        redirect: 'follow',
        ...options,
        headers: { 'X-Nav': '1', Accept: 'text/html', ...(options.headers || {}) },
    });

    const type = response.headers.get('content-type') || '';

    if (!type.includes('text/html')) {
        throw new Error('not-html');
    }

    return { html: await response.text(), url: response.url, ok: response.ok, status: response.status };
}

/* ---------- Intercambio de contenido ---------- */
function swap(html, url, { push = true, scroll = null } = {}) {
    const doc = new DOMParser().parseFromString(html, 'text/html');

    // Distinto layout (ej. web -> panel) o archivos nuevos: recarga completa.
    if (layoutOf(doc) !== currentLayout || assetsOf(doc) !== currentAssets) {
        location.href = url;
        return false;
    }

    const parts = document.querySelectorAll('[data-nav-part]');

    parts.forEach((part) => {
        const fresh = doc.querySelector(`[data-nav-part="${part.dataset.navPart}"]`);

        if (fresh) {
            part.replaceWith(document.importNode(fresh, true));
        }
    });

    document.title = doc.title;

    const description = doc.querySelector('meta[name="description"]')?.content;
    const meta = document.querySelector('meta[name="description"]');
    if (description && meta) {
        meta.content = description;
    }

    if (push) {
        history.pushState({ nav: true, scroll: 0 }, '', url);
    }

    // Estado global: cerrar menús y desbloquear scroll.
    document.body.classList.remove('overflow-hidden');
    document.dispatchEvent(new CustomEvent('nav-load', { detail: { url } }));

    const hash = new URL(url, location.href).hash;
    const target = hash && document.getElementById(decodeURIComponent(hash.slice(1)));

    if (target) {
        target.scrollIntoView();
    } else {
        window.scrollTo({ top: scroll ?? 0, behavior: 'instant' });
    }

    // Accesibilidad: mover el foco al contenido nuevo.
    const main = document.querySelector('main');
    if (main) {
        main.setAttribute('tabindex', '-1');
        main.focus({ preventScroll: true });
    }

    return true;
}

async function visit(url, { push = true, method = 'GET', body = null, scroll = null } = {}) {
    const key = url.toString();

    controller?.abort();
    controller = new AbortController();

    // Guardar el scroll de la página actual para "Atrás".
    history.replaceState({ ...(history.state || {}), nav: true, scroll: window.scrollY }, '');

    const cached = method === 'GET' ? cacheGet(key) : null;

    if (cached) {
        swap(cached, key, { push, scroll });
        return;
    }

    progressStart();

    try {
        const result = await request(key, { method, body, signal: controller.signal });

        if (!result.ok && result.status >= 500) {
            throw new Error('server');
        }

        // Tras un POST se limpia la caché: el contenido pudo cambiar.
        if (method !== 'GET') {
            cache.clear();
        }

        swap(result.html, result.url, { push, scroll });
    } catch (error) {
        if (error.name === 'AbortError') {
            return;
        }

        // Plan B: navegación normal.
        if (method === 'GET') {
            location.href = key;
        } else {
            throw error;
        }
    } finally {
        progressDone();
    }
}

function prefetch(url) {
    const key = url.toString();

    if (cache.has(key) || navigator.connection?.saveData) {
        return;
    }

    cache.set(key, { html: null, time: 0 }); // evita peticiones duplicadas

    request(key, { headers: { Purpose: 'prefetch' } })
        .then((result) => (result.ok && result.url === key ? cacheSet(key, result.html) : cache.delete(key)))
        .catch(() => cache.delete(key));
}

/* ---------- Eventos ---------- */
function linkFrom(event) {
    const link = event.target.closest?.('a[href]');

    if (!link || link.target || link.hasAttribute('download') || link.closest('[data-no-nav]')) {
        return null;
    }

    const url = new URL(link.href, location.href);

    if (!['http:', 'https:'].includes(url.protocol) || !isInternalUrl(url)) {
        return null;
    }

    return { link, url };
}

document.addEventListener('click', (event) => {
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
        return;
    }

    const found = linkFrom(event);

    if (!found || samePageAnchor(found.url)) {
        return;
    }

    event.preventDefault();
    visit(found.url);
});

// Precarga solo en la web pública (en el panel algunas páginas marcan cosas como leídas).
if (currentLayout === 'public') {
    let hoverTimer = null;

    document.addEventListener('mouseover', (event) => {
        const found = linkFrom(event);

        if (!found || samePageAnchor(found.url) || found.url.href === location.href) {
            return;
        }

        clearTimeout(hoverTimer);
        hoverTimer = setTimeout(() => prefetch(found.url), 70);
    });

    document.addEventListener('mouseout', () => clearTimeout(hoverTimer));

    document.addEventListener('touchstart', (event) => {
        const found = linkFrom(event);

        if (found && !samePageAnchor(found.url)) {
            prefetch(found.url);
        }
    }, { passive: true });
}

document.addEventListener('submit', async (event) => {
    const form = event.target;

    if (event.defaultPrevented || form.hasAttribute('data-no-nav') || form.target) {
        return;
    }

    const action = new URL(form.getAttribute('action') || location.href, location.href);

    if (!isInternalUrl(action)) {
        return;
    }

    const method = (form.getAttribute('method') || 'GET').toUpperCase();
    const data = new FormData(form, event.submitter || undefined);

    event.preventDefault();

    // Evita envíos dobles.
    const buttons = form.querySelectorAll('button[type="submit"], button:not([type])');
    buttons.forEach((button) => { button.disabled = true; });

    try {
        if (method === 'GET') {
            action.search = new URLSearchParams(data).toString();
            await visit(action);
        } else {
            await visit(action, { method: 'POST', body: data });
        }
    } catch {
        // Si falla la petición, se envía el formulario de forma tradicional.
        form.setAttribute('data-no-nav', '');
        form.requestSubmit(event.submitter || undefined);
    } finally {
        buttons.forEach((button) => { button.disabled = false; });
    }
});

window.addEventListener('popstate', (event) => {
    visit(location.href, { push: false, scroll: event.state?.scroll ?? 0 });
});

if ('scrollRestoration' in history) {
    history.scrollRestoration = 'manual';
}

history.replaceState({ nav: true, scroll: window.scrollY }, '');
