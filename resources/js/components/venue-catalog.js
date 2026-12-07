/**
 * Frontend-only catalog filtering, sorting, and gallery / booking preview interactions
 * for /venues and /venues/{slug}.
 */
export function initVenueCatalog() {
    // 1. /venues catalog filters + sorting + pagination demo
    const catalog = document.querySelector('[data-catalog]');
    if (catalog) {
        const search = catalog.querySelector('[data-cat-search]');
        const city = catalog.querySelector('[data-cat-city]');
        const price = catalog.querySelector('[data-cat-price]');
        const sort = catalog.querySelector('[data-cat-sort]');
        const chips = [...catalog.querySelectorAll('[data-cat-sport]')];
        const grid = catalog.querySelector('[data-cat-grid]');
        const cards = [...catalog.querySelectorAll('[data-cat-item]')];
        const status = catalog.querySelector('[data-cat-status]');
        const empty = catalog.querySelector('[data-cat-empty]');
        const resetBtn = catalog.querySelector('[data-cat-reset]');

        let selectedSport = new URLSearchParams(window.location.search).get('sport') || 'semua';

        const apply = () => {
            const q = (search?.value || '').trim().toLowerCase();
            const cityVal = city?.value || 'semua';
            const priceVal = price?.value || 'semua';
            const sortVal = sort?.value || 'rekomendasi';

            const matched = cards.filter((card) => {
                const name = (card.dataset.name || '').toLowerCase();
                const loc = (card.dataset.location || '').toLowerCase();
                const sp = card.dataset.sport;
                const ct = card.dataset.city;
                const pr = Number(card.dataset.price || 0);

                if (q && !name.includes(q) && !loc.includes(q)) return false;
                if (selectedSport !== 'semua' && sp !== selectedSport) return false;
                if (cityVal !== 'semua' && ct !== cityVal) return false;
                if (priceVal === 'under100' && pr >= 100000) return false;
                if (priceVal === '100to200' && (pr < 100000 || pr > 200000)) return false;
                if (priceVal === 'over200' && pr <= 200000) return false;
                return true;
            });

            if (sortVal === 'termurah') matched.sort((a, b) => Number(a.dataset.price) - Number(b.dataset.price));
            if (sortVal === 'termahal') matched.sort((a, b) => Number(b.dataset.price) - Number(a.dataset.price));
            if (sortVal === 'rating') matched.sort((a, b) => Number(b.dataset.rating) - Number(a.dataset.rating));

            cards.forEach((c) => {
                c.hidden = true;
            });
            matched.forEach((c) => {
                c.hidden = false;
                grid?.appendChild(c);
            });

            chips.forEach((chip) => {
                const active = chip.dataset.catSport === selectedSport;
                chip.dataset.active = String(active);
                chip.setAttribute('aria-pressed', String(active));
            });

            if (status) status.textContent = `Menampilkan ${matched.length} dari ${cards.length} venue contoh`;
            if (empty) empty.hidden = matched.length !== 0;
        };

        search?.addEventListener('input', apply);
        city?.addEventListener('change', apply);
        price?.addEventListener('change', apply);
        sort?.addEventListener('change', apply);
        chips.forEach((chip) => {
            chip.addEventListener('click', () => {
                selectedSport = chip.dataset.catSport;
                apply();
            });
        });
        resetBtn?.addEventListener('click', () => {
            selectedSport = 'semua';
            if (search) search.value = '';
            if (city) city.value = 'semua';
            if (price) price.value = 'semua';
            if (sort) sort.value = 'rekomendasi';
            apply();
        });

        apply();
    }

    // 2. /venues/{slug} gallery switcher
    const mainImg = document.querySelector('[data-gallery-main]');
    document.querySelectorAll('[data-gallery-thumb]').forEach((thumb) => {
        thumb.addEventListener('click', () => {
            if (!mainImg) return;
            mainImg.src = thumb.dataset.galleryThumb;
            document.querySelectorAll('[data-gallery-thumb]').forEach((t) => {
                t.classList.toggle('ring-2', t === thumb);
                t.classList.toggle('ring-deep', t === thumb);
            });
        });
    });

    // 3. /venues/{slug} interactive slot / package selector (syncs with sidebar select)
    const optionBtns = [...document.querySelectorAll('[data-booking-option]')];
    const sidebarSelect = document.getElementById('gym_plan') || document.getElementById('court_select');
    if (optionBtns.length) {
        optionBtns.forEach((btn, idx) => {
            btn.addEventListener('click', () => {
                optionBtns.forEach((b) => {
                    const active = b === btn;
                    b.dataset.selected = String(active);
                    b.setAttribute('aria-pressed', String(active));
                });
                if (sidebarSelect && sidebarSelect.options[idx]) {
                    sidebarSelect.selectedIndex = idx;
                }
            });
        });
    }
}
