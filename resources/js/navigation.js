const pageCache = new Map();
const pageRequests = new Map();
const CACHE_TTL = 15000;
const MUTATING_PATH = /^\/(?:admin_logout|user_logout|delete_user|app_depo|app_withdrawal|block_suspend|activate_user|bw_reject|id_approve|id_reject|address_approve|address_reject)(?:\/|$)/;

let activeController;
let progress;

function progressBar() {
    if (progress) return progress;

    progress = document.createElement('div');
    progress.id = 'ncs-navigation-progress';
    progress.setAttribute('role', 'progressbar');
    progress.setAttribute('aria-label', 'Loading page');
    document.body.appendChild(progress);

    return progress;
}

function startProgress() {
    const bar = progressBar();
    bar.classList.remove('is-complete');
    requestAnimationFrame(() => bar.classList.add('is-loading'));
    document.documentElement.setAttribute('aria-busy', 'true');
}

function finishProgress() {
    if (!progress) return;
    progress.classList.remove('is-loading');
    progress.classList.add('is-complete');
    document.documentElement.removeAttribute('aria-busy');
    window.setTimeout(() => progress?.classList.remove('is-complete'), 220);
}

function eligibleLink(anchor) {
    if (!anchor || anchor.target && anchor.target !== '_self') return false;
    if (anchor.hasAttribute('download') || anchor.hasAttribute('data-no-ajax')) return false;

    const url = new URL(anchor.href, window.location.href);
    if (url.origin !== window.location.origin || MUTATING_PATH.test(url.pathname)) return false;
    if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) return false;

    return url.protocol === 'http:' || url.protocol === 'https:';
}

async function fetchPage(url, signal) {
    const key = url.toString();
    const cached = pageCache.get(key);

    if (cached && Date.now() - cached.createdAt < CACHE_TTL) return cached.page;
    if (pageRequests.has(key)) return pageRequests.get(key);

    const request = fetch(key, {
        credentials: 'same-origin',
        signal,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-NCS-Navigation': 'true',
        },
    })
        .then(async (response) => {
            if (!response.ok) throw new Error(`Page request failed (${response.status})`);

            const page = {
                html: await response.text(),
                url: response.url,
            };
            pageCache.set(key, { page, createdAt: Date.now() });

            return page;
        })
        .finally(() => pageRequests.delete(key));

    pageRequests.set(key, request);

    return request;
}

function replaceElement(documentFragment, selector) {
    const current = document.querySelector(selector);
    const replacement = documentFragment.querySelector(selector);

    if (!current || !replacement) return false;
    current.replaceWith(document.importNode(replacement, true));

    return true;
}

function runPageScripts(documentFragment) {
    const current = document.getElementById('app-page-scripts');
    const incoming = documentFragment.getElementById('app-page-scripts');
    if (!current || !incoming) return;

    const container = current.cloneNode(false);
    current.replaceWith(container);

    incoming.querySelectorAll('script').forEach((source) => {
        const script = document.createElement('script');
        Array.from(source.attributes).forEach((attribute) => script.setAttribute(attribute.name, attribute.value));
        script.textContent = source.textContent;
        container.appendChild(script);
    });
}

function renderPage(page, historyMode) {
    const incoming = new DOMParser().parseFromString(page.html, 'text/html');
    const currentShell = document.body.dataset.appShell;

    if (!currentShell || incoming.body.dataset.appShell !== currentShell) {
        window.location.assign(page.url);
        return;
    }

    const required = ['#app-sidebar', '[data-app-topbar]', '#app-main'];
    if (!required.every((selector) => replaceElement(incoming, selector))) {
        window.location.assign(page.url);
        return;
    }

    const csrf = incoming.querySelector('meta[name="csrf-token"]')?.content;
    if (csrf) document.querySelector('meta[name="csrf-token"]')?.setAttribute('content', csrf);

    document.title = incoming.title;
    runPageScripts(incoming);

    if (historyMode === 'push') history.pushState({ ncs: true }, '', page.url);
    window.scrollTo({ top: 0, behavior: 'instant' });
    document.dispatchEvent(new CustomEvent('ncs:navigated', { detail: { url: page.url } }));
}

async function navigate(url, historyMode = 'push') {
    activeController?.abort();
    activeController = new AbortController();
    startProgress();

    try {
        const page = await fetchPage(url, activeController.signal);
        renderPage(page, historyMode);
    } catch (error) {
        if (error.name !== 'AbortError') window.location.assign(url.toString());
    } finally {
        finishProgress();
    }
}

document.addEventListener('click', (event) => {
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

    const anchor = event.target.closest('a[href]');
    if (!eligibleLink(anchor)) return;

    event.preventDefault();
    navigate(new URL(anchor.href, window.location.href));
});

function prefetch(event) {
    const anchor = event.target.closest?.('a[href]');
    if (!eligibleLink(anchor)) return;

    const url = new URL(anchor.href, window.location.href);
    if (pageCache.has(url.toString())) return;

    fetchPage(url).catch(() => {});
}

document.addEventListener('pointerover', prefetch, { passive: true });
document.addEventListener('focusin', prefetch);

window.addEventListener('popstate', () => navigate(new URL(window.location.href), 'replace'));

window.NCSNavigation = { navigate };
