/**
 * Theme Manager — Dark/Light mode with localStorage persistence
 */
(function () {
    'use strict';

    const STORAGE_KEY = 'portfolio-theme';
    const root = document.documentElement;
    const toggles = [];

    function getPreferredTheme() {
        const stored = localStorage.getItem(STORAGE_KEY);
        if (stored === 'light' || stored === 'dark') return stored;
        return window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
    }

    function applyTheme(theme, animate = true) {
        if (animate) root.classList.add('theme-transition');
        root.setAttribute('data-theme', theme);
        localStorage.setItem(STORAGE_KEY, theme);

        const meta = document.querySelector('meta[name="theme-color"]');
        if (meta) meta.content = theme === 'dark' ? '#050505' : '#FFFFFF';

        toggles.forEach((btn) => {
            btn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
        });

        if (animate) {
            setTimeout(() => root.classList.remove('theme-transition'), 600);
        }
    }

    function toggleTheme() {
        const current = root.getAttribute('data-theme') || 'dark';
        applyTheme(current === 'dark' ? 'light' : 'dark');
    }

    function registerToggle(id) {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('click', toggleTheme);
            toggles.push(el);
        }
    }

    // Apply immediately to prevent flash
    applyTheme(getPreferredTheme(), false);

    document.addEventListener('DOMContentLoaded', () => {
        registerToggle('themeToggle');
        registerToggle('themeToggleDrawer');
        registerToggle('themeToggleFooter');
    });

    window.ThemeManager = { applyTheme, toggleTheme, getTheme: () => root.getAttribute('data-theme') };
})();
