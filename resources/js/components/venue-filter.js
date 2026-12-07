/**
 * Frontend-only venue filtering (static sample data in the DOM).
 *
 * Markup contract:
 *  [data-search-form]      form with fields named "lokasi", "olahraga", "tanggal"
 *  [data-venue-tab]        buttons with data-filter="semua|futsal|badminton|basket"
 *  [data-venue-item]       cards with data-sport and data-city
 *  [data-venue-status]     live text showing the result count
 *  [data-venue-empty]      empty-state element
 *  [data-sport-link]       any link carrying data-sport-link="<sport>" preselects a sport
 */
export function initVenueFilter() {
    const items = [...document.querySelectorAll('[data-venue-item]')];
    if (!items.length) return;

    const form = document.querySelector('[data-search-form]');
    const tabs = [...document.querySelectorAll('[data-venue-tab]')];
    const status = document.querySelector('[data-venue-status]');
    const empty = document.querySelector('[data-venue-empty]');
    const sportSelect = form?.elements.namedItem('olahraga');
    const citySelect = form?.elements.namedItem('lokasi');
    const dateInput = form?.elements.namedItem('tanggal');

    const state = { sport: 'semua', city: 'semua' };

    if (dateInput) {
        const now = new Date();
        const pad = (n) => String(n).padStart(2, '0');
        dateInput.min = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`;
    }

    const render = () => {
        let visible = 0;

        items.forEach((item) => {
            const match =
                (state.sport === 'semua' || item.dataset.sport === state.sport) &&
                (state.city === 'semua' || item.dataset.city === state.city);
            item.hidden = !match;
            if (match) visible += 1;
        });

        tabs.forEach((tab) => {
            const active = tab.dataset.filter === state.sport;
            tab.dataset.active = String(active);
            tab.setAttribute('aria-pressed', String(active));
        });

        if (sportSelect) sportSelect.value = state.sport;
        if (citySelect) citySelect.value = state.city;
        if (status) status.textContent = `Menampilkan ${visible} dari ${items.length} venue contoh`;
        if (empty) empty.hidden = visible !== 0;
    };

    form?.addEventListener('submit', (event) => {
        event.preventDefault();
        state.sport = sportSelect?.value || 'semua';
        state.city = citySelect?.value || 'semua';
        render();
        document.getElementById('lapangan')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            state.sport = tab.dataset.filter;
            state.city = 'semua';
            render();
        });
    });

    document.querySelectorAll('[data-sport-link]').forEach((link) => {
        link.addEventListener('click', () => {
            state.sport = link.dataset.sportLink;
            state.city = 'semua';
            render();
        });
    });

    document.querySelector('[data-venue-reset]')?.addEventListener('click', () => {
        state.sport = 'semua';
        state.city = 'semua';
        render();
    });

    render();
}
