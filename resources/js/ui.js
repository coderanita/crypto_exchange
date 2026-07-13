/*
 | Lightweight, dependency-free UI controller.
 | Wires small interactions via data-attributes so Blade stays declarative.
 |
 |   [data-dropdown]            wrapper
 |     [data-dropdown-trigger]  button that toggles
 |     [data-dropdown-menu]     panel shown/hidden (starts hidden)
 |
 |   [data-sidebar-toggle]      opens the off-canvas sidebar (mobile)
 |   [data-sidebar-close]       closes it (button or overlay)
 |   #app-sidebar / #app-overlay are toggled together
 |
 |   [data-accordion-trigger]   toggles the following [data-accordion-panel]
 */

function closeAllDropdowns(except) {
    document.querySelectorAll('[data-dropdown]').forEach((dd) => {
        if (dd === except) return;
        const menu = dd.querySelector('[data-dropdown-menu]');
        const trigger = dd.querySelector('[data-dropdown-trigger]');
        if (menu) menu.classList.add('hidden');
        if (trigger) trigger.setAttribute('aria-expanded', 'false');
    });
}

function initDropdowns() {
    document.querySelectorAll('[data-dropdown]').forEach((dd) => {
        const trigger = dd.querySelector('[data-dropdown-trigger]');
        const menu = dd.querySelector('[data-dropdown-menu]');
        if (!trigger || !menu || trigger.dataset.ncsBound) return;

        trigger.dataset.ncsBound = 'true';

        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            const willOpen = menu.classList.contains('hidden');
            closeAllDropdowns(dd);
            menu.classList.toggle('hidden', !willOpen);
            trigger.setAttribute('aria-expanded', String(willOpen));
        });
    });

    if (!document.documentElement.dataset.ncsDropdownEvents) {
        document.documentElement.dataset.ncsDropdownEvents = 'true';
        document.addEventListener('click', () => closeAllDropdowns(null));
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') { closeAllDropdowns(null); closeSidebar(); closeAllModals(); }
        });
    }
}

/* ---- Off-canvas sidebar (mobile) ---- */
function openSidebar() {
    document.getElementById('app-sidebar')?.classList.remove('-translate-x-full');
    document.getElementById('app-overlay')?.classList.remove('hidden');
    document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
}
function closeSidebar() {
    const sb = document.getElementById('app-sidebar');
    // Only slide away on small screens; keep it pinned on desktop.
    if (window.matchMedia('(max-width: 1023px)').matches) {
        sb?.classList.add('-translate-x-full');
    }
    document.getElementById('app-overlay')?.classList.add('hidden');
    document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
}

function initSidebar() {
    document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
        if (button.dataset.ncsBound) return;
        button.dataset.ncsBound = 'true';
        button.addEventListener('click', openSidebar);
    });
    document.querySelectorAll('[data-sidebar-close]').forEach((button) => {
        if (button.dataset.ncsBound) return;
        button.dataset.ncsBound = 'true';
        button.addEventListener('click', closeSidebar);
    });
    if (!document.documentElement.dataset.ncsSidebarResize) {
        document.documentElement.dataset.ncsSidebarResize = 'true';
        window.addEventListener('resize', () => {
            if (window.matchMedia('(min-width: 1024px)').matches) {
                document.getElementById('app-overlay')?.classList.add('hidden');
                document.getElementById('app-sidebar')?.classList.remove('-translate-x-full');
            }
        });
    }
}

/* ---- Sidebar accordion groups ---- */
function initAccordions() {
    document.querySelectorAll('[data-accordion-trigger]').forEach((trigger) => {
        const panel = trigger.nextElementSibling;
        if (!panel || !panel.hasAttribute('data-accordion-panel') || trigger.dataset.ncsBound) return;
        trigger.dataset.ncsBound = 'true';
        trigger.addEventListener('click', () => {
            const open = trigger.getAttribute('aria-expanded') === 'true';
            trigger.setAttribute('aria-expanded', String(!open));
            panel.classList.toggle('grid-rows-[1fr]', !open);
            panel.classList.toggle('grid-rows-[0fr]', open);
        });
    });
}

/* ---- Modals ---- */
export function openModal(id) {
    const m = document.getElementById(id);
    if (!m) return;
    m.classList.remove('hidden');
    m.classList.add('flex');
    document.body.classList.add('overflow-hidden');
    m.querySelector('[autofocus], input, button')?.focus();
}
export function closeModal(el) {
    const m = el?.closest ? el.closest('[data-modal]') : el;
    if (!m) return;
    m.classList.add('hidden');
    m.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
}
function closeAllModals() {
    document.querySelectorAll('[data-modal]:not(.hidden)').forEach((m) => closeModal(m));
}
function initModals() {
    document.querySelectorAll('[data-modal-open]').forEach((button) => {
        if (button.dataset.ncsBound) return;
        button.dataset.ncsBound = 'true';
        button.addEventListener('click', () => openModal(button.getAttribute('data-modal-open')));
    });
    document.querySelectorAll('[data-modal-close]').forEach((element) => {
        if (element.dataset.ncsBound) return;
        element.dataset.ncsBound = 'true';
        element.addEventListener('click', () => closeModal(element));
    });
}

/* ---- Tabs ---- */
function initTabs() {
    document.querySelectorAll('[data-tabs]').forEach((group) => {
        if (group.dataset.ncsBound) return;
        group.dataset.ncsBound = 'true';
        const btns = group.querySelectorAll('[data-tab-btn]');
        const show = (key) => {
            btns.forEach((b) => {
                const on = b.getAttribute('data-tab-btn') === key;
                b.setAttribute('aria-selected', String(on));
                b.classList.toggle('tab-active', on);
            });
            group.querySelectorAll('[data-tab-panel]').forEach((p) =>
                p.classList.toggle('hidden', p.getAttribute('data-tab-panel') !== key));
        };
        btns.forEach((b) => b.addEventListener('click', () => show(b.getAttribute('data-tab-btn'))));
        const initial = group.querySelector('[data-tab-btn][data-tab-active]') || btns[0];
        if (initial) show(initial.getAttribute('data-tab-btn'));
    });
}

/* ---- Bootstrap-free bridge for legacy admin views ---- */
function closeLegacyMenus(except) {
    document.querySelectorAll('.admin-legacy .dropdown-menu.legacy-open').forEach((menu) => {
        if (menu !== except) menu.classList.remove('legacy-open');
    });
}

function closeLegacyModal(modal) {
    modal?.classList.remove('legacy-open');
    if (!document.querySelector('.admin-legacy .modal.legacy-open')) {
        document.body.classList.remove('overflow-hidden');
    }
}

function initLegacyAdmin() {
    if (document.documentElement.dataset.ncsLegacyAdmin) return;
    document.documentElement.dataset.ncsLegacyAdmin = 'true';

    document.addEventListener('click', (event) => {
        const dropdownTrigger = event.target.closest('.admin-legacy [data-toggle="dropdown"]');
        if (dropdownTrigger) {
            event.preventDefault();
            event.stopPropagation();
            const menu = dropdownTrigger.parentElement?.querySelector('.dropdown-menu');
            const opening = !menu?.classList.contains('legacy-open');
            closeLegacyMenus(menu);
            menu?.classList.toggle('legacy-open', opening);
            dropdownTrigger.setAttribute('aria-expanded', String(opening));
            return;
        }

        const modalTrigger = event.target.closest('.admin-legacy [data-toggle="modal"]');
        if (modalTrigger) {
            event.preventDefault();
            const modal = document.querySelector(modalTrigger.getAttribute('data-target'));
            modal?.classList.add('legacy-open');
            document.body.classList.add('overflow-hidden');
            modal?.querySelector('input, button, select, textarea')?.focus();
            return;
        }

        const modalClose = event.target.closest('.admin-legacy [data-dismiss="modal"]');
        if (modalClose) {
            event.preventDefault();
            closeLegacyModal(modalClose.closest('.modal'));
            return;
        }

        if (event.target.classList.contains('modal')) closeLegacyModal(event.target);
        closeLegacyMenus(null);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        closeLegacyMenus(null);
        document.querySelectorAll('.admin-legacy .modal.legacy-open').forEach(closeLegacyModal);
    });
}

export function initUI() {
    initDropdowns();
    initSidebar();
    initAccordions();
    initModals();
    initTabs();
    initLegacyAdmin();
}

// Expose for programmatic use (e.g. open after an async action).
window.NCSUI = { openModal, closeModal };

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initUI);
} else {
    initUI();
}

document.addEventListener('ncs:navigated', initUI);
