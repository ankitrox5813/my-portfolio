/**
 * GSAP ScrollTrigger animations — reveals, parallax, pinning, counters
 */
(function () {
    'use strict';

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.addEventListener('DOMContentLoaded', () => {
        if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;

        gsap.registerPlugin(ScrollTrigger);

        if (prefersReduced) {
            gsap.set('.reveal-up, .reveal-left, .reveal-right, .reveal-text', { opacity: 1, clearProps: 'all' });
            initCounters();
            return;
        }

        initHeroAnimations();
        initRevealAnimations();
        initParallax();
        initCounters();
        initCertFloat();
        initProjectPinning();
    });

    function initHeroAnimations() {
        const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

        tl.from('.hero__greeting', { y: 40, opacity: 0, duration: 0.8 })
            .from('.hero__name-inner', { y: 60, opacity: 0, duration: 1, skewY: 3 }, '-=0.5')
            .from('.hero__tagline', { y: 30, opacity: 0, duration: 0.8 }, '-=0.6')
            .from('.hero__typed', { y: 30, opacity: 0, duration: 0.8 }, '-=0.5')
            .from('.hero__role', { y: 30, opacity: 0, duration: 0.8 }, '-=0.5')
            .from('.hero__actions', { y: 30, opacity: 0, duration: 0.8 }, '-=0.5')
            .from('.hero__scroll', { opacity: 0, duration: 0.8 }, '-=0.3');

        // Blob parallax
        gsap.to('.hero__blob--1', {
            x: 50, y: -30,
            scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: 1 },
        });
        gsap.to('.hero__blob--2', {
            x: -40, y: 40,
            scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: 1.5 },
        });
        gsap.to('.hero__blob--3', {
            x: 30, y: 50,
            scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: 2 },
        });

        // Hero content fade on scroll
        gsap.to('.hero__content', {
            opacity: 0,
            y: -50,
            scrollTrigger: { trigger: '.hero', start: '30% top', end: 'bottom top', scrub: true },
        });
    }

    // function initRevealAnimations() {
    //     gsap.utils.toArray('.reveal-up').forEach((el) => {
    //         gsap.from(el, {
    //             y: 60,
    //             opacity: 0,
    //             duration: 0.9,
    //             ease: 'power3.out',
    //             scrollTrigger: {
    //                 trigger: el,
    //                 start: 'top 88%',
    //                 toggleActions: 'play none none reverse',
    //             },
    //         });
    //     });

    //     gsap.utils.toArray('.reveal-left').forEach((el) => {
    //         gsap.from(el, {
    //             x: -80,
    //             opacity: 0,
    //             duration: 1,
    //             ease: 'power3.out',
    //             scrollTrigger: { trigger: el, start: 'top 85%', toggleActions: 'play none none reverse' },
    //         });
    //     });

    //     gsap.utils.toArray('.reveal-right').forEach((el) => {
    //         gsap.from(el, {
    //             x: 80,
    //             opacity: 0,
    //             duration: 1,
    //             ease: 'power3.out',
    //             scrollTrigger: { trigger: el, start: 'top 85%', toggleActions: 'play none none reverse' },
    //         });
    //     });

    //     // Section headers text mask reveal
    //     gsap.utils.toArray('.section-title').forEach((el) => {
    //         gsap.from(el, {
    //             clipPath: 'inset(0 100% 0 0)',
    //             duration: 1.2,
    //             ease: 'power4.inOut',
    //             scrollTrigger: { trigger: el, start: 'top 85%', toggleActions: 'play none none reverse' },
    //         });
    //     });

    //     // Timeline items stagger
    //     gsap.from('.timeline__item', {
    //         x: -30,
    //         opacity: 0,
    //         duration: 0.7,
    //         stagger: 0.15,
    //         ease: 'power2.out',
    //         scrollTrigger: { trigger: '.timeline', start: 'top 80%', toggleActions: 'play none none reverse' },
    //     });

    //     // Skill chips stagger
    //     gsap.utils.toArray('.skills__category').forEach((cat) => {
    //         gsap.from(cat.querySelectorAll('.skill-chip'), {
    //             scale: 0,
    //             opacity: 0,
    //             duration: 0.5,
    //             stagger: 0.05,
    //             ease: 'back.out(1.7)',
    //             scrollTrigger: { trigger: cat, start: 'top 85%', toggleActions: 'play none none reverse' },
    //         });
    //     });
    // }

    function initRevealAnimations() {
    gsap.utils.toArray('.reveal-up').forEach((el) => {
        gsap.fromTo(el, 
            { y: 60, opacity: 0 }, 
            { y: 0, opacity: 1, duration: 0.9, ease: 'power3.out',
              scrollTrigger: { trigger: el, start: 'top 88%', toggleActions: 'play none none reverse' }
            }
        );
    });

    gsap.utils.toArray('.reveal-left').forEach((el) => {
        gsap.fromTo(el, 
            { x: -80, opacity: 0 }, 
            { x: 0, opacity: 1, duration: 1, ease: 'power3.out',
              scrollTrigger: { trigger: el, start: 'top 85%', toggleActions: 'play none none reverse' }
            }
        );
    });

    gsap.utils.toArray('.reveal-right').forEach((el) => {
        gsap.fromTo(el, 
            { x: 80, opacity: 0 }, 
            { x: 0, opacity: 1, duration: 1, ease: 'power3.out',
              scrollTrigger: { trigger: el, start: 'top 85%', toggleActions: 'play none none reverse' }
            }
        );
    });

    // Section headers text mask reveal
    gsap.utils.toArray('.section-title').forEach((el) => {
        gsap.fromTo(el, 
            { clipPath: 'inset(0 100% 0 0)' },
            { clipPath: 'inset(0 0% 0 0)', duration: 1.2, ease: 'power4.inOut',
              scrollTrigger: { trigger: el, start: 'top 85%', toggleActions: 'play none none reverse' }
            }
        );
    });

    // Timeline items (Experience) - Fixes the late 1st card
    gsap.fromTo('.timeline__item',
        { x: -30, opacity: 0 },
        { x: 0, opacity: 1, duration: 0.7, stagger: 0.15, ease: 'power2.out',
          scrollTrigger: { trigger: '.timeline', start: 'top 80%', toggleActions: 'play none none reverse' }
        }
    );

    // Skill chips stagger - Fixes the late appearance
    gsap.utils.toArray('.skills__category').forEach((cat) => {
        gsap.fromTo(cat.querySelectorAll('.skill-chip'),
            { scale: 0, opacity: 0 },
            { scale: 1, opacity: 1, duration: 0.5, stagger: 0.05, ease: 'back.out(1.7)',
              scrollTrigger: { trigger: cat, start: 'top 85%', toggleActions: 'play none none reverse' }
            }
        );
    });
}

    function initParallax() {
        gsap.to('.about__image-frame', {
            y: -40,
            scrollTrigger: { trigger: '.about', start: 'top bottom', end: 'bottom top', scrub: 1.5 },
        });

        gsap.to('.hero__glow', {
            scale: 1.2,
            opacity: 0.3,
            scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true },
        });
    }

    function initCounters() {
        document.querySelectorAll('.stat-card').forEach((card) => {
            const target = parseInt(card.dataset.count, 10);
            const valueEl = card.querySelector('.stat-card__value');
            if (!valueEl || isNaN(target)) return;

            const obj = { val: 0 };

            if (prefersReduced) {
                valueEl.textContent = target;
                return;
            }

            ScrollTrigger.create({
                trigger: card,
                start: 'top 85%',
                once: true,
                onEnter: () => {
                    gsap.to(obj, {
                        val: target,
                        duration: 2,
                        ease: 'power2.out',
                        onUpdate: () => {
                            valueEl.textContent = Math.round(obj.val);
                        },
                    });
                },
            });
        });
    }

    function initCertFloat() {
    gsap.utils.toArray('[data-float]').forEach((card, i) => {
        // 1. Hardcode the starting position to prevent flashing
        gsap.set(card, { y: 80, opacity: 0, rotation: (i - 1) * 3 });

        ScrollTrigger.create({
            trigger: card,
            start: 'top 90%',
            onEnter: () => {
                // 2. Animate into view
                gsap.to(card, {
                    y: 0,
                    opacity: 1,
                    rotation: 0,
                    duration: 0.9,
                    ease: 'power3.out',
                    onComplete: () => {
                        // 3. Save the float animation to the card object so we can kill it later
                        card._floatAnim = gsap.to(card, {
                            y: -15, 
                            duration: 2 + i * 0.3,
                            repeat: -1,
                            yoyo: true,
                            ease: 'sine.inOut'
                        });
                    }
                });
            },
            onLeaveBack: () => {
                // 4. If user scrolls up, kill the float instantly and hide the card
                if (card._floatAnim) card._floatAnim.kill();
                gsap.to(card, { 
                    y: 80, 
                    opacity: 0, 
                    rotation: (i - 1) * 3, 
                    duration: 0.5 
                });
            }
        });
    });
}

    function initProjectPinning() {
    if (window.innerWidth < 992) return;

    document.querySelectorAll('.project-card').forEach((card) => {
        gsap.fromTo(card.querySelector('.project-card__visual'),
            { scale: 0.85, opacity: 0 },
            { scale: 1, opacity: 1, duration: 1,
              scrollTrigger: { trigger: card, start: 'top 75%', toggleActions: 'play none none reverse' }
            }
        );

        gsap.fromTo(card.querySelector('.project-card__content'),
            { x: card.classList.contains('project-card--reverse') ? -60 : 60, opacity: 0 },
            { x: 0, opacity: 1, duration: 1,
              scrollTrigger: { trigger: card, start: 'top 70%', toggleActions: 'play none none reverse' }
            }
        );
    });
}
})();


window.addEventListener('load', () => {
    if (typeof ScrollTrigger !== 'undefined') {
        ScrollTrigger.refresh();
    }
});