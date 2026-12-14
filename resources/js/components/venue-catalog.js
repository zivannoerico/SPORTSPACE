/**
 * Frontend-only catalog filtering, sorting, and gallery / booking preview interactions
 * for /venues and /venues/{slug}.
 */
export function initVenueCatalog() {
    // 1. /venues catalog filters + sorting (server-side GET form)
    const catalog = document.querySelector('[data-catalog]');
    if (catalog) {
        const form = catalog.querySelector('[data-cat-form]');
        const sportInput = catalog.querySelector('[data-cat-sport-input]');
        const city = catalog.querySelector('[data-cat-city]');
        const price = catalog.querySelector('[data-cat-price]');
        const sort = catalog.querySelector('[data-cat-sort]');
        const chips = [...catalog.querySelectorAll('[data-cat-sport]')];

        const submitCatalog = () => form?.submit();

        city?.addEventListener('change', submitCatalog);
        price?.addEventListener('change', submitCatalog);
        sort?.addEventListener('change', submitCatalog);
        chips.forEach((chip) => {
            chip.addEventListener('click', () => {
                if (sportInput) sportInput.value = chip.dataset.catSport || 'semua';
                submitCatalog();
            });
        });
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

    // 4. /venues/{slug} time-slot selection & live availability fetch
    const slotGrid = document.querySelector('[data-slot-grid]');
    const slotSelect = document.getElementById('slot_select');
    const startTimeInput = document.querySelector('[data-start-time-input]');
    const endTimeInput = document.querySelector('[data-end-time-input]');
    const availabilityRoot = document.querySelector('[data-availability-root]');
    const schedDate = document.querySelector('[data-schedule-date]');
    const sideDate = document.getElementById('booking_date');

    const applySlotSelection = (slotValue) => {
        const slotBtns = [...document.querySelectorAll('[data-time-slot]')];
        slotBtns.forEach((btn) => {
            const active = btn.dataset.timeSlot === slotValue;
            btn.dataset.selected = String(active);
            btn.setAttribute('aria-pressed', String(active));
            const sub = btn.querySelector('span:last-child');
            if (sub) sub.textContent = active ? 'Dipilih' : 'Tersedia';
            if (active) {
                if (startTimeInput) startTimeInput.value = btn.dataset.startTime || '';
                if (endTimeInput) endTimeInput.value = btn.dataset.endTime || '';
            }
        });
        if (slotSelect) {
            slotSelect.value = slotValue;
            const opt = slotSelect.selectedOptions[0];
            if (opt) {
                if (startTimeInput && opt.dataset.startTime) startTimeInput.value = opt.dataset.startTime;
                if (endTimeInput && opt.dataset.endTime) endTimeInput.value = opt.dataset.endTime;
            }
        }
    };

    const bindSlotButtons = () => {
        document.querySelectorAll('[data-time-slot]').forEach((btn) => {
            btn.addEventListener('click', () => applySlotSelection(btn.dataset.timeSlot));
        });
    };

    bindSlotButtons();
    slotSelect?.addEventListener('change', () => applySlotSelection(slotSelect.value));

    const refreshAvailability = async () => {
        const url = availabilityRoot?.dataset.availabilityUrl;
        const courtId = document.getElementById('court_select')?.value;
        const dateVal = schedDate?.value || sideDate?.value;
        if (!url || !courtId || !dateVal || !slotGrid) return;

        try {
            const res = await fetch(`${url}?court_id=${encodeURIComponent(courtId)}&date=${encodeURIComponent(dateVal)}`, {
                headers: { Accept: 'application/json' },
            });
            if (!res.ok) return;
            const data = await res.json();
            const slots = data.slots || [];

            if (!slots.length) {
                slotGrid.innerHTML = '<p class="col-span-full text-sm text-muted">Venue tutup atau belum memiliki jadwal operasional pada tanggal ini.</p>';
                if (slotSelect) slotSelect.innerHTML = '';
                if (startTimeInput) startTimeInput.value = '';
                if (endTimeInput) endTimeInput.value = '';
                return;
            }

            const firstAvail = slots.find((s) => s.available);
            slotGrid.innerHTML = slots
                .map((slot) => {
                    if (slot.available) {
                        const selected = firstAvail && slot.label === firstAvail.label;
                        return `<button type="button" data-time-slot="${slot.label}" data-start-time="${slot.start_time}" data-end-time="${slot.end_time}" data-selected="${selected}" aria-pressed="${selected}" class="group flex flex-col items-center justify-center rounded-control border px-3 py-3 text-center transition-all duration-150 focus-visible:outline-forest border-line bg-white text-deep hover:border-forest hover:bg-sport/15 data-[selected=true]:border-deep data-[selected=true]:bg-deep data-[selected=true]:text-paper"><span class="text-sm font-semibold tabular-nums">${slot.label}</span><span class="mt-0.5 text-[11px] font-medium text-forest group-data-[selected=true]:text-sport">${selected ? 'Dipilih' : 'Tersedia'}</span></button>`;
                    }
                    const reasonLabel = slot.reason === 'blocked' ? 'Diblokir' : slot.reason === 'past' ? 'Lewat' : 'Terisi';
                    return `<div aria-disabled="true" class="flex cursor-not-allowed flex-col items-center justify-center rounded-control border border-line/80 bg-mist/80 px-3 py-3 text-center text-muted"><span class="text-sm font-medium tabular-nums opacity-75">${slot.label}</span><span class="mt-0.5 text-[11px] font-medium opacity-80">${reasonLabel}</span></div>`;
                })
                .join('');

            if (slotSelect) {
                slotSelect.innerHTML = slots
                    .filter((s) => s.available)
                    .map((s) => `<option value="${s.label}" data-start-time="${s.start_time}" data-end-time="${s.end_time}">${s.label} WIB (1 jam)</option>`)
                    .join('');
            }

            bindSlotButtons();
            if (firstAvail) {
                applySlotSelection(firstAvail.label);
            } else {
                if (startTimeInput) startTimeInput.value = '';
                if (endTimeInput) endTimeInput.value = '';
            }
        } catch (_) {
            // Keep existing slots if network request fails
        }
    };

    // 5. /venues/{slug} schedule date <-> sidebar booking_date & court sync
    if (schedDate && sideDate) {
        if (!schedDate.value && sideDate.value) {
            schedDate.value = sideDate.value;
        } else if (!sideDate.value && schedDate.value) {
            sideDate.value = schedDate.value;
        }

        schedDate.addEventListener('change', () => {
            sideDate.value = schedDate.value;
            refreshAvailability();
        });
        sideDate.addEventListener('change', () => {
            schedDate.value = sideDate.value;
            refreshAvailability();
        });
    }

    if (optionBtns.length && availabilityRoot) {
        optionBtns.forEach((btn) => {
            btn.addEventListener('click', refreshAvailability);
        });
        sidebarSelect?.addEventListener('change', refreshAvailability);
    }
}
