/**
 * Smooth scrolling with Lenis + GSAP ScrollTrigger integration
 */
(function () {
    'use strict';

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.addEventListener('DOMContentLoaded', () => {
        if (prefersReduced || typeof Lenis === 'undefined') {
            window.lenis = null;
            initAnchorLinks(null);
            return;
        }

        const lenis = new Lenis({
            duration: 1.2,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            orientation: 'vertical',
            smoothWheel: true,
            touchMultiplier: 2,
        });

        window.lenis = lenis;

        lenis.on('scroll', ScrollTrigger.update);

        gsap.ticker.add((time) => {
            lenis.raf(time * 1000);
        });
        gsap.ticker.lagSmoothing(0);

        initAnchorLinks(lenis);
    });

    function initAnchorLinks(lenis) {
        document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
            anchor.addEventListener('click', (e) => {
                const href = anchor.getAttribute('href');
                if (!href || href === '#') return;

                const target = document.querySelector(href);
                if (!target) return;

                e.preventDefault();

                if (lenis) {
                    lenis.scrollTo(target, { offset: -80, duration: 1.5 });
                } else {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }

                closeMobileNav();
            });
        });
    }

    function closeMobileNav() {
        const menu = document.getElementById('navMenu');
        const toggle = document.getElementById('navToggle');
        const overlay = document.getElementById('navOverlay');
        if (menu?.classList.contains('is-open')) {
            menu.classList.remove('is-open');
            toggle?.setAttribute('aria-expanded', 'false');
            overlay?.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('nav-open');
        }
    }
})();
