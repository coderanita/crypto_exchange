/*
 | Theme controller — dark (default) / light with persistence.
 |
 | To avoid a flash of the wrong theme (FOUC), the *initial* class is set by a
 | tiny inline script in the <head> (see layout `x-theme-init`). This module
 | wires up the toggle button(s) and keeps things in sync afterwards.
 */

const STORAGE_KEY = 'ncs-theme';

export function getStoredTheme() {
    return localStorage.getItem(STORAGE_KEY);
}

export function resolveTheme() {
    const stored = getStoredTheme();
    if (stored === 'light' || stored === 'dark') return stored;
    // No explicit choice yet: honour the OS, but default to dark.
    return window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
}

export function applyTheme(theme) {
    const root = document.documentElement;
    root.classList.remove('light', 'dark');
    root.classList.add(theme);
    root.style.colorScheme = theme;
    document
        .querySelectorAll('[data-theme-toggle]')
        .forEach((el) => el.setAttribute('aria-pressed', String(theme === 'dark')));
    window.dispatchEvent(new CustomEvent('themechange', { detail: { theme } }));
}

export function setTheme(theme) {
    localStorage.setItem(STORAGE_KEY, theme);
    applyTheme(theme);
}

export function toggleTheme() {
    setTheme(document.documentElement.classList.contains('dark') ? 'light' : 'dark');
}

function init() {
    // Reconcile in case the inline script and storage disagree.
    applyTheme(resolveTheme());

    document.querySelectorAll('[data-theme-toggle]').forEach((el) => {
        if (el.dataset.ncsThemeBound) return;
        el.dataset.ncsThemeBound = 'true';
        el.addEventListener('click', toggleTheme);
    });

    // Follow OS changes only while the user hasn't made an explicit choice.
    if (!document.documentElement.dataset.ncsThemeMedia) {
        document.documentElement.dataset.ncsThemeMedia = 'true';
        window.matchMedia('(prefers-color-scheme: light)').addEventListener('change', () => {
            if (!getStoredTheme()) applyTheme(resolveTheme());
        });
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}

document.addEventListener('ncs:navigated', init);

// Expose for inline handlers / debugging.
window.NCSTheme = { setTheme, toggleTheme, resolveTheme };
