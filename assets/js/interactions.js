/**
 * UI Interactions — navbar, timeline, skills, projects, contact, ripple
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', () => {
        initNavbar();
        initTyped();
        initTimeline();
        initSkills();
        initProjectTilt();
        initRipple();
        initContactForm();
        initBackToTop();
        initMouseGlow();
    });

    /* ── Navbar ── */
    function initNavbar() {
        const navbar = document.getElementById('navbar');
        const toggle = document.getElementById('navToggle');
        const menu = document.getElementById('navMenu');
        const overlay = document.getElementById('navOverlay');
        const links = document.querySelectorAll('.nav-link');
        const sections = document.querySelectorAll('.section');

        let lastScroll = 0;

        function onScroll() {
            const scrollY = window.scrollY || window.pageYOffset;
            navbar.classList.toggle('navbar--scrolled', scrollY > 50);
            navbar.classList.toggle('navbar--hidden', scrollY > lastScroll && scrollY > 300);
            lastScroll = scrollY;

            // Active section highlight
            let current = 'home';
            sections.forEach((section) => {
                const top = section.offsetTop - 120;
                if (scrollY >= top) current = section.id;
            });

            links.forEach((link) => {
                link.classList.toggle('active', link.dataset.section === current);
            });
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        function closeMenu() {
            menu?.classList.remove('is-open');
            toggle?.setAttribute('aria-expanded', 'false');
            overlay?.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('nav-open');
        }

        toggle?.addEventListener('click', () => {
            const isOpen = menu.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', isOpen);
            overlay?.setAttribute('aria-hidden', !isOpen);
            document.body.classList.toggle('nav-open', isOpen);
        });

        overlay?.addEventListener('click', closeMenu);

        links.forEach((link) => {
            link.addEventListener('click', closeMenu);
        });
    }

    /* ── Typed.js ── */
    function initTyped() {
        const el = document.getElementById('typedRoles');
        if (!el || typeof Typed === 'undefined') return;

        new Typed(el, {
            strings: [
                'PHP Developer',
                'Full Stack Developer',
                'Backend Engineer',
                'Cloud Enthusiast',
                'Software Engineer',
            ],
            typeSpeed: 50,
            backSpeed: 30,
            backDelay: 2000,
            loop: true,
            showCursor: true,
            cursorChar: '|',
        });
    }

    /* ── Timeline accordion ── */
    function initTimeline() {
        document.querySelectorAll('.timeline__item').forEach((item) => {
            const header = item.querySelector('.timeline__header');
            const body = item.querySelector('.timeline__body');

            header?.addEventListener('click', () => {
                const isExpanded = item.dataset.expanded === 'true';

                // Close others
                document.querySelectorAll('.timeline__item').forEach((other) => {
                    if (other !== item) {
                        other.dataset.expanded = 'false';
                        other.querySelector('.timeline__header')?.setAttribute('aria-expanded', 'false');
                        const otherBody = other.querySelector('.timeline__body');
                        if (otherBody) otherBody.hidden = true;
                    }
                });

                item.dataset.expanded = isExpanded ? 'false' : 'true';
                header.setAttribute('aria-expanded', !isExpanded);
                if (body) body.hidden = isExpanded;

                if (!isExpanded && typeof gsap !== 'undefined') {
                    gsap.from(body, { height: 0, opacity: 0, duration: 0.4, ease: 'power2.out' });
                }
            });
        });
    }

    /* ── Skills ── */
    function initSkills() {
        const detailTitle = document.getElementById('skillDetailTitle');
        const detailDesc = document.getElementById('skillDetailDesc');
        const detailIcon = document.getElementById('skillDetailIcon');
        const chips = document.querySelectorAll('.skill-chip');

        function showSkill(chip) {
            chips.forEach((c) => c.classList.remove('is-active'));
            chip.classList.add('is-active');

            const skill = chip.dataset.skill;
            const desc = chip.dataset.desc;
            const icon = chip.dataset.icon;

            if (detailTitle) detailTitle.textContent = skill;
            if (detailDesc) detailDesc.textContent = desc;
            if (detailIcon) detailIcon.innerHTML = `<i class="${icon}"></i>`;

            if (typeof gsap !== 'undefined') {
                gsap.from('#skillDetail', { scale: 0.98, opacity: 0.7, duration: 0.3 });
            }
        }

        chips.forEach((chip) => {
            chip.addEventListener('click', () => showSkill(chip));
            chip.addEventListener('mouseenter', () => showSkill(chip));
        });

        if (chips.length) showSkill(chips[0]);
    }

    /* ── Project card tilt ── */
    function initProjectTilt() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        document.querySelectorAll('[data-tilt]').forEach((card) => {
            const visual = card.querySelector('.project-card__visual');
            if (!visual) return;

            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;

                visual.style.transform = `perspective(1000px) rotateY(${x * 8}deg) rotateX(${-y * 8}deg) scale3d(1.02, 1.02, 1.02)`;
            });

            card.addEventListener('mouseleave', () => {
                visual.style.transform = '';
            });
        });
    }

    /* ── Button ripple ── */
    function initRipple() {
        document.querySelectorAll('.btn--ripple').forEach((btn) => {
            btn.addEventListener('click', function (e) {
                const rect = this.getBoundingClientRect();
                const ripple = document.createElement('span');
                ripple.className = 'ripple';
                ripple.style.left = (e.clientX - rect.left) + 'px';
                ripple.style.top = (e.clientY - rect.top) + 'px';
                this.appendChild(ripple);
                setTimeout(() => ripple.remove(), 600);
            });
        });
    }

    /* ── Contact form ── */
    function initContactForm() {
        const form = document.getElementById('contactForm');
        const feedback = document.getElementById('formFeedback');
        const overlay = document.getElementById('successOverlay');
        const closeBtn = document.getElementById('successClose');
        const submitBtn = document.getElementById('contactSubmit');

        if (!form) return;

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            submitBtn.classList.add('is-loading');
            submitBtn.disabled = true;
            if (feedback) feedback.textContent = '';

            const data = {
                name: document.getElementById('contactName').value.trim(),
                email: document.getElementById('contactEmail').value.trim(),
                subject: document.getElementById('contactSubject').value.trim(),
                message: document.getElementById('contactMessage').value.trim(),
            };

            try {
                const res = await fetch('api/contact.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data),
                });

                const result = await res.json();

                if (result.success) {
                    form.reset();
                    showSuccessOverlay();
                } else {
                    if (feedback) {
                        feedback.textContent = result.message || 'Something went wrong.';
                        feedback.className = 'form-feedback form-feedback--error';
                    }
                }
            } catch {
                if (feedback) {
                    feedback.textContent = 'Network error. Please try again.';
                    feedback.className = 'form-feedback form-feedback--error';
                }
            } finally {
                submitBtn.classList.remove('is-loading');
                submitBtn.disabled = false;
            }
        });

        function showSuccessOverlay() {
            if (!overlay) return;
            overlay.setAttribute('aria-hidden', 'false');
            overlay.classList.add('is-visible');
            document.body.style.overflow = 'hidden';

            if (typeof gsap !== 'undefined') {
                gsap.from('.success-overlay__content', { scale: 0.8, opacity: 0, duration: 0.5, ease: 'back.out(1.7)' });
                gsap.from('.success-overlay__icon', { scale: 0, rotation: -180, duration: 0.6, delay: 0.2, ease: 'back.out(2)' });
            }
        }

        function hideSuccessOverlay() {
            if (!overlay) return;
            overlay.classList.remove('is-visible');
            overlay.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        closeBtn?.addEventListener('click', hideSuccessOverlay);
        overlay?.addEventListener('click', (e) => {
            if (e.target === overlay) hideSuccessOverlay();
        });
    }

    /* ── Back to top ── */
    function initBackToTop() {
        const btn = document.getElementById('backToTop');
        if (!btn) return;

        window.addEventListener('scroll', () => {
            btn.classList.toggle('is-visible', window.scrollY > 500);
        }, { passive: true });

        btn.addEventListener('click', () => {
            if (window.lenis) {
                window.lenis.scrollTo(0, { duration: 1.5 });
            } else {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });
    }

    /* ── Mouse glow on hero ── */
    function initMouseGlow() {
        const glow = document.querySelector('.hero__glow');
        const hero = document.querySelector('.hero');
        if (!glow || !hero) return;

        hero.addEventListener('mousemove', (e) => {
            const rect = hero.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            glow.style.background = `radial-gradient(circle at ${x}% ${y}%, rgba(139, 92, 246, 0.15) 0%, transparent 50%)`;
        });
    }
})();
