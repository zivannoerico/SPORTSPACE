/**
 * Subtle progressive motion & form micro-interactions:
 * 1. Scroll reveal via IntersectionObserver (one-shot, gentle stagger, respects prefers-reduced-motion).
 *    Content remains visible by default if JS fails or reduced-motion is enabled.
 * 2. Live password requirement checklist ([data-password-meter]).
 */
export function initMotion() {
    // 1. Live password requirement checklist
    document.querySelectorAll('[data-password-meter]').forEach((wrapper) => {
        const input = wrapper.querySelector('[data-password-input]');
        if (!input) return;

        const rules = {
            length: (v) => v.length >= 8,
            letter: (v) => /[A-Za-z]/.test(v),
            number: (v) => /\d/.test(v),
        };

        const update = () => {
            const val = input.value || '';
            Object.entries(rules).forEach(([key, check]) => {
                const item = wrapper.querySelector(`[data-pw-rule="${key}"]`);
                if (item) item.dataset.met = String(check(val));
            });
        };

        input.addEventListener('input', update);
        update();
    });

    // 2. Progressive scroll reveal
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const targets = [...document.querySelectorAll('[data-reveal]')];
    if (prefersReduced || !targets.length || !('IntersectionObserver' in window)) {
        return;
    }

    // Apply gentle stagger to grouped items (max 320ms delay)
    document.querySelectorAll('[data-reveal-stagger]').forEach((group) => {
        const items = [...group.querySelectorAll('[data-reveal]')];
        items.forEach((item, index) => {
            item.style.setProperty('--reveal-delay', `${Math.min(index * 65, 320)}ms`);
        });
    });

    // Mark above-the-fold items immediately visible before enabling js-motion
    const vh = window.innerHeight || 800;
    targets.forEach((el) => {
        const rect = el.getBoundingClientRect();
        if (rect.top < vh * 0.92) {
            el.dataset.reveal = 'visible';
        }
    });

    document.documentElement.classList.add('js-motion');

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.dataset.reveal = 'visible';
                observer.unobserve(entry.target);
            });
        },
        { threshold: 0.1, rootMargin: '0px 0px -40px 0px' }
    );

    targets.forEach((el) => {
        if (el.dataset.reveal !== 'visible') {
            observer.observe(el);
        }
    });
}
