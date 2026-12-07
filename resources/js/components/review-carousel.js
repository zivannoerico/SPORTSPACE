/**
 * Horizontal auto-playing review carousel for venue detail pages.
 * - Slides right-to-left every 4.5s with smooth CSS transform and continuous looping.
 * - Supports Prev/Next buttons, pagination dots, keyboard arrows, and touch swipe.
 * - Pauses on hover/focus/tab-hidden and respects prefers-reduced-motion.
 */
export function initReviewCarousel() {
    document.querySelectorAll('[data-review-carousel]').forEach((root) => {
        const track = root.querySelector('[data-review-track]');
        const slides = [...root.querySelectorAll('[data-review-slide]')];
        const dots = [...root.querySelectorAll('[data-review-dot]')];
        const prevBtn = root.querySelector('[data-review-prev]');
        const nextBtn = root.querySelector('[data-review-next]');
        const counter = root.querySelector('[data-review-counter]');

        if (!track || slides.length < 2) return;

        const INTERVAL_MS = 4500;
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        let current = 0;
        let timer = null;
        let paused = false;
        let touchStartX = null;

        const goTo = (index) => {
            current = (index + slides.length) % slides.length;
            track.style.transform = `translateX(-${current * 100}%)`;

            slides.forEach((slide, i) => {
                slide.setAttribute('aria-hidden', String(i !== current));
            });

            dots.forEach((dot, i) => {
                const active = i === current;
                dot.dataset.active = String(active);
                dot.setAttribute('aria-pressed', String(active));
            });

            if (counter) {
                counter.textContent = `${current + 1} / ${slides.length}`;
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
            timer = setInterval(() => goTo(current + 1), INTERVAL_MS);
        };

        prevBtn?.addEventListener('click', () => {
            goTo(current - 1);
            start();
        });

        nextBtn?.addEventListener('click', () => {
            goTo(current + 1);
            start();
        });

        dots.forEach((dot, i) => {
            dot.addEventListener('click', () => {
                goTo(i);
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

        root.addEventListener('focusin', () => {
            paused = true;
            stop();
        });

        root.addEventListener('focusout', (e) => {
            if (!root.contains(e.relatedTarget)) {
                paused = false;
                start();
            }
        });

        root.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                e.preventDefault();
                goTo(current - 1);
                start();
            } else if (e.key === 'ArrowRight') {
                e.preventDefault();
                goTo(current + 1);
                start();
            }
        });

        root.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0]?.clientX ?? null;
        }, { passive: true });

        root.addEventListener('touchend', (e) => {
            if (touchStartX === null) return;
            const delta = (e.changedTouches[0]?.clientX ?? touchStartX) - touchStartX;
            touchStartX = null;
            if (Math.abs(delta) > 40) {
                goTo(delta < 0 ? current + 1 : current - 1);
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

        goTo(0);
        start();
    });
}
