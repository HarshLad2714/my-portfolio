import './bootstrap';

function initReveal() {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const nodes = document.querySelectorAll('[data-reveal]');

    if (!nodes.length) {
        return;
    }

    if (reduceMotion) {
        nodes.forEach((el) => el.classList.add('is-inview'));

        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-inview');
                observer.unobserve(entry.target);
            });
        },
        { threshold: 0.06, rootMargin: '0px 0px -2% 0px' },
    );

    nodes.forEach((el) => observer.observe(el));
}

function initExperienceTimeline() {
    const el = document.querySelector('[data-experience-timeline]');

    if (!el) {
        return;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        el.classList.add('is-inview');

        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-inview');
                observer.unobserve(entry.target);
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -4% 0px' },
    );

    observer.observe(el);
}

/** Cursor-follow glow on every page (same feel as home hero). RAF-batched for smoother frames. */
function initGlobalSpotlight() {
    const el = document.querySelector('[data-global-spotlight]');

    if (!el) {
        return;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        el.classList.add('global-spotlight--off');

        return;
    }

    let rafId = 0;
    let pendingX = 50;
    let pendingY = 42;

    document.addEventListener(
        'mousemove',
        (e) => {
            pendingX = (e.clientX / window.innerWidth) * 100;
            pendingY = (e.clientY / window.innerHeight) * 100;

            if (rafId) {
                return;
            }

            rafId = requestAnimationFrame(() => {
                el.style.setProperty('--gx', `${pendingX}%`);
                el.style.setProperty('--gy', `${pendingY}%`);
                rafId = 0;
            });
        },
        { passive: true },
    );
}

function initHomePortraitTilt() {
    const portrait = document.querySelector('[data-home-portrait]');
    const tiltInner = portrait?.querySelector('[data-tilt-inner]');

    if (!portrait || !tiltInner) {
        return;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    portrait.addEventListener(
        'mousemove',
        (e) => {
            const r = portrait.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width - 0.5;
            const y = (e.clientY - r.top) / r.height - 0.5;

            tiltInner.style.transform = `rotateY(${x * 10}deg) rotateX(${-y * 8}deg)`;
        },
        { passive: true },
    );

    portrait.addEventListener('mouseleave', () => {
        tiltInner.style.transform = '';
    });
}

/** All pages: elements with [data-magnetic] and .magnetic__inner (or legacy .home-magnetic__inner). */
function initMagneticButtons() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    document.querySelectorAll('[data-magnetic]').forEach((btn) => {
        const inner = btn.querySelector('.magnetic__inner') ?? btn.querySelector('.home-magnetic__inner');

        if (!inner) {
            return;
        }

        btn.addEventListener('mousemove', (e) => {
            const r = btn.getBoundingClientRect();
            const x = e.clientX - r.left - r.width / 2;
            const y = e.clientY - r.top - r.height / 2;

            inner.style.transform = `translate(${x * 0.2}px, ${y * 0.2}px)`;
        });

        btn.addEventListener('mouseleave', () => {
            inner.style.transform = '';
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initReveal();
    initExperienceTimeline();
    initGlobalSpotlight();
    initHomePortraitTilt();
    initMagneticButtons();
});
