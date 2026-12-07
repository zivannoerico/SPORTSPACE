/**
 * Mobile navigation toggle and scrolled state.
 * Markup contract: [data-navbar], [data-nav-toggle], [data-nav-panel], [data-nav-link].
 */
export function initNavbar() {
    const navbar = document.querySelector('[data-navbar]');
    if (!navbar) return;

    const toggle = navbar.querySelector('[data-nav-toggle]');
    const panel = navbar.querySelector('[data-nav-panel]');

    const setOpen = (open) => {
        if (!toggle || !panel) return;
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
        panel.hidden = !open;
        toggle.querySelector('[data-icon-open]')?.classList.toggle('hidden', open);
        toggle.querySelector('[data-icon-close]')?.classList.toggle('hidden', !open);
    };

    toggle?.addEventListener('click', () => {
        setOpen(toggle.getAttribute('aria-expanded') !== 'true');
    });

    // Close the menu after choosing an in-page link.
    navbar.querySelectorAll('[data-nav-link]').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') setOpen(false);
    });

    window.matchMedia('(min-width: 1024px)').addEventListener('change', (event) => {
        if (event.matches) setOpen(false);
    });

    const onScroll = () => {
        navbar.toggleAttribute('data-scrolled', window.scrollY > 8);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}
