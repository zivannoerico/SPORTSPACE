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
            const prevSrc = mainImg.src;
            const nextSrc = thumb.dataset.galleryThumb;
            if (!nextSrc || prevSrc === nextSrc) return;
            mainImg.src = nextSrc;
            const thumbImg = thumb.querySelector('img');
            if (thumbImg) thumbImg.src = prevSrc;
            thumb.dataset.galleryThumb = prevSrc;
        });
    });

    // 3. /venues/{slug} interactive court/package & time-slot sync with sidebar summary
    const optionBtns = [...document.querySelectorAll('[data-booking-option]')];
    const courtCards = [...document.querySelectorAll('[data-court-card]')];
    const sidebarSelect = document.getElementById('gym_plan') || document.getElementById('court_select');
    const priceEl = document.querySelector('[data-booking-price]');
    const unitEl = document.querySelector('[data-booking-unit]');

    const applyCourtSelection = (idx) => {
        optionBtns.forEach((b, i) => {
            const active = i === idx;
            b.dataset.selected = String(active);
            b.setAttribute('aria-pressed', String(active));
            const labelEl = b.querySelector('[data-option-btn-text]');
            if (labelEl) {
                const isGymPlan = Boolean(document.getElementById('gym_plan'));
                labelEl.textContent = active
                    ? (isGymPlan ? 'Paket Dipilih' : 'Dipilih')
                    : (isGymPlan ? 'Pilih Paket' : 'Pilih Lapangan');
            }
            if (active) {
                if (priceEl && b.dataset.optionPrice) priceEl.textContent = b.dataset.optionPrice;
                if (unitEl && b.dataset.optionUnit) unitEl.textContent = `/ ${b.dataset.optionUnit}`;
            }
        });

        courtCards.forEach((card, i) => {
            const active = i === idx;
            card.dataset.selected = String(active);
            card.classList.toggle('border-forest', active);
            card.classList.toggle('bg-sport/12', active);
            card.classList.toggle('ring-1', active);
            card.classList.toggle('ring-forest/20', active);
            card.classList.toggle('border-line', !active);
            card.classList.toggle('bg-white', !active);
        });

        if (sidebarSelect && sidebarSelect.options[idx]) {
            sidebarSelect.selectedIndex = idx;
        }
    };

    if (optionBtns.length) {
        optionBtns.forEach((btn, idx) => {
            btn.addEventListener('click', () => applyCourtSelection(idx));
        });
        sidebarSelect?.addEventListener('change', () => {
            applyCourtSelection(sidebarSelect.selectedIndex);
        });
    }

    // 4. /venues/{slug} time-slot selection sync
    const slotBtns = [...document.querySelectorAll('[data-time-slot]')];
    const slotSelect = document.getElementById('slot_select');

    const applySlotSelection = (slotValue) => {
        slotBtns.forEach((btn) => {
            const active = btn.dataset.timeSlot === slotValue;
            btn.dataset.selected = String(active);
            btn.setAttribute('aria-pressed', String(active));
            const sub = btn.querySelector('span:last-child');
            if (sub) sub.textContent = active ? 'Dipilih' : 'Tersedia';
        });
        if (slotSelect) slotSelect.value = slotValue;
    };

    if (slotBtns.length) {
        slotBtns.forEach((btn) => {
            btn.addEventListener('click', () => applySlotSelection(btn.dataset.timeSlot));
        });
        slotSelect?.addEventListener('change', () => applySlotSelection(slotSelect.value));
    }

    // 5. /venues/{slug} schedule date <-> sidebar booking_date sync
    const schedDate = document.querySelector('[data-schedule-date]');
    const sideDate = document.getElementById('booking_date');
    if (schedDate && sideDate) {
        const now = new Date();
        const pad = (n) => String(n).padStart(2, '0');
        const today = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`;
        schedDate.min = today;
        sideDate.min = today;
        if (!schedDate.value) schedDate.value = today;
        if (!sideDate.value) sideDate.value = today;

        schedDate.addEventListener('change', () => {
            sideDate.value = schedDate.value;
        });
        sideDate.addEventListener('change', () => {
            schedDate.value = sideDate.value;
        });
    }
}
