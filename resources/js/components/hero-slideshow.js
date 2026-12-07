/**
 * Full-width hero background slideshow.
 * - Crossfades every 5 seconds with a subtle zoom on the active slide.
 * - Pauses on hover/focus and when tab is hidden; supports indicator clicks & touch swipe.
 * - Respects prefers-reduced-motion (disables autoplay and zoom, keeps manual controls).
 */
export function initHeroSlideshow() {
    const root = document.querySelector('[data-hero-slideshow]');
    if (!root) return;

    const slides = [...root.querySelectorAll('[data-hero-slide]')];
    const dots = [...root.querySelectorAll('[data-hero-dot]')];
    const labelEl = root.querySelector('[data-hero-label]');
    if (slides.length < 2) return;

    const INTERVAL_MS = 5000;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let current = 0;
    let timer = null;
    let paused = false;
    let touchStartX = null;

    const show = (index) => {
        current = (index + slides.length) % slides.length;

        slides.forEach((slide, i) => {
            const active = i === current;
            slide.dataset.active = String(active);
            slide.setAttribute('aria-hidden', String(!active));
            slide.classList.toggle('opacity-100', active);
            slide.classList.toggle('opacity-0', !active);
            if (!reducedMotion) {
                slide.classList.toggle('scale-105', active);
                slide.classList.toggle('scale-100', !active);
            }
        });

        dots.forEach((dot, i) => {
            const active = i === current;
            dot.dataset.active = String(active);
            dot.setAttribute('aria-pressed', String(active));
        });

        if (labelEl) {
            labelEl.textContent = slides[current].dataset.slideLabel || '';
        }
    };

    const stop = () => {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    };

    const start = () => {
        if (reducedMotion || paused) return;
        stop();
        timer = setInterval(() => show(current + 1), INTERVAL_MS);
    };

    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => {
            show(i);
            start();
        });
    });

    root.addEventListener('mouseenter', () => {
        paused = true;
        stop();
    });

    root.addEventListener('mouseleave', () => {
        paused = false;
        start();
    });

    root.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0]?.clientX ?? null;
    }, { passive: true });

    root.addEventListener('touchend', (e) => {
        if (touchStartX === null) return;
        const delta = (e.changedTouches[0]?.clientX ?? touchStartX) - touchStartX;
        touchStartX = null;
        if (Math.abs(delta) > 40) {
            show(delta < 0 ? current + 1 : current - 1);
            start();
        }
    }, { passive: true });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            stop();
        } else {
            start();
        }
    });

    show(0);
    start();
}
