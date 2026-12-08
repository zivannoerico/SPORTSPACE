/**
 * Client-side nearby sports venue recommendations for Banyuwangi Regency.
 * - Calculates approximate distance via Haversine formula from detected GPS or
 *   manually selected Banyuwangi area coordinates.
 * - Sorts venue cards ascending (nearest to farthest) and updates distance badges.
 * - Integrates respectfully with navigator.geolocation (only on user click) and
 *   falls back cleanly to Banyuwangi Kota if permission is denied or unavailable.
 */
export function initNearbyVenues() {
    const section = document.querySelector('[data-nearby-section]');
    if (!section) return;

    const grid = section.querySelector('[data-nearby-grid]');
    const items = [...section.querySelectorAll('[data-venue-item]')];
    if (!grid || !items.length) return;

    let areaCoords = {};
    try {
        areaCoords = JSON.parse(section.dataset.areaCoords || '{}');
    } catch {
        areaCoords = {};
    }

    const detectBtn = section.querySelector('[data-geo-detect]');
    const detectSpinner = section.querySelector('[data-geo-spinner]');
    const detectIcon = section.querySelector('[data-geo-icon]');
    const detectLabel = section.querySelector('[data-geo-btn-label]');
    const areaSelect = section.querySelector('[data-geo-area]');
    const currentEl = section.querySelector('[data-geo-current]');
    const badgeEl = section.querySelector('[data-geo-badge]');
    const messageEl = section.querySelector('[data-geo-message]');

    const tabs = [...section.querySelectorAll('[data-venue-tab]')];
    const statusEl = section.querySelector('[data-venue-status]');
    const emptyEl = section.querySelector('[data-venue-empty]');
    const resetBtn = section.querySelector('[data-venue-reset]');

    const searchForm = document.querySelector('[data-search-form]');
    const searchSport = searchForm?.elements.namedItem('olahraga');
    const searchArea = searchForm?.elements.namedItem('lokasi');
    const searchDate = searchForm?.elements.namedItem('tanggal');

    const MAX_VISIBLE = 6;
    const DEFAULT_AREA = 'Banyuwangi Kota';
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const state = {
        sport: 'semua',
        mode: 'default', // default | manual | gps
        area: DEFAULT_AREA,
        lat: areaCoords[DEFAULT_AREA]?.lat ?? -8.2192,
        lng: areaCoords[DEFAULT_AREA]?.lng ?? 114.3691,
    };

    if (searchDate) {
        const now = new Date();
        const pad = (n) => String(n).padStart(2, '0');
        searchDate.min = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`;
    }

    const toRad = (deg) => (deg * Math.PI) / 180;

    // Haversine distance in kilometers
    const haversineKm = (lat1, lng1, lat2, lng2) => {
        const R = 6371;
        const dLat = toRad(lat2 - lat1);
        const dLng = toRad(lng2 - lng1);
        const a =
            Math.sin(dLat / 2) ** 2 +
            Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng / 2) ** 2;
        return 2 * R * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    };

    const formatDistance = (km) => {
        if (km < 1) {
            const meters = Math.max(50, Math.round((km * 1000) / 10) * 10);
            return `${meters} m`;
        }
        return `${km.toFixed(1).replace('.', ',')} km`;
    };

    const setLoading = (loading) => {
        if (!detectBtn) return;
        detectBtn.disabled = loading;
        if (detectSpinner) detectSpinner.hidden = !loading;
        if (detectIcon) detectIcon.classList.toggle('hidden', loading);
        if (detectLabel) detectLabel.textContent = loading ? 'Mendeteksi...' : 'Gunakan Lokasiku';
    };

    const updateLocationBanner = (label, badgeText, messageText, isWarning = false) => {
        if (currentEl) currentEl.textContent = label;
        if (badgeEl) {
            badgeEl.textContent = badgeText;
            badgeEl.className = isWarning
                ? 'inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-semibold text-amber-900'
                : state.mode === 'gps'
                  ? 'inline-flex items-center rounded-full bg-sport px-2.5 py-0.5 text-[11px] font-semibold text-deep'
                  : 'inline-flex items-center rounded-full bg-mist px-2.5 py-0.5 text-[11px] font-semibold text-forest';
        }
        if (messageEl) messageEl.textContent = messageText;
    };

    const render = (animate = false) => {
        const computed = items.map((el) => {
            const vLat = Number(el.dataset.lat);
            const vLng = Number(el.dataset.lng);
            const dist = Number.isFinite(vLat) && Number.isFinite(vLng)
                ? haversineKm(state.lat, state.lng, vLat, vLng)
                : 999;
            return { el, dist };
        });

        computed.sort((a, b) => a.dist - b.dist);

        let visible = 0;

        const applyDom = () => {
            computed.forEach(({ el, dist }) => {
                const distBadge = el.querySelector('[data-venue-distance]');
                if (distBadge) distBadge.textContent = formatDistance(dist);
                el.dataset.distanceKm = dist.toFixed(2);

                const sportOk = state.sport === 'semua' || el.dataset.sport === state.sport;
                const show = sportOk && (state.sport !== 'semua' || visible < MAX_VISIBLE);

                el.hidden = !show;
                if (show) {
                    visible += 1;
                    grid.appendChild(el);
                }
            });

            tabs.forEach((tab) => {
                const active = tab.dataset.filter === state.sport;
                tab.dataset.active = String(active);
                tab.setAttribute('aria-pressed', String(active));
            });

            if (areaSelect && state.mode !== 'gps') {
                areaSelect.value = state.area;
            }
            if (searchSport) searchSport.value = state.sport;

            const originLabel = state.mode === 'gps' ? 'lokasi GPS kamu' : state.area;
            if (statusEl) {
                statusEl.textContent = `Menampilkan ${visible} venue terdekat dari ${originLabel} · diurutkan dari jarak terdekat`;
            }
            if (emptyEl) emptyEl.hidden = visible !== 0;
        };

        if (animate && !reducedMotion) {
            grid.classList.add('opacity-40');
            requestAnimationFrame(() => {
                applyDom();
                requestAnimationFrame(() => grid.classList.remove('opacity-40'));
            });
        } else {
            applyDom();
        }
    };

    const selectManualArea = (areaName, isFallback = false) => {
        const coords = areaCoords[areaName] || areaCoords[DEFAULT_AREA];
        if (!coords) return;
        state.area = areaCoords[areaName] ? areaName : DEFAULT_AREA;
        state.lat = coords.lat;
        state.lng = coords.lng;
        state.mode = isFallback ? 'default' : 'manual';

        if (!isFallback) {
            updateLocationBanner(
                `${state.area}, Kabupaten Banyuwangi`,
                'Dipilih manual',
                `Menampilkan rekomendasi terdekat di sekitar ${state.area} berdasarkan koordinat contoh.`
            );
        }
        render(true);
    };

    // Manual area dropdown
    areaSelect?.addEventListener('change', () => {
        selectManualArea(areaSelect.value, false);
    });

    // Respectful on-click browser Geolocation API
    detectBtn?.addEventListener('click', () => {
        if (!('geolocation' in navigator)) {
            updateLocationBanner(
                `${DEFAULT_AREA}, Kabupaten Banyuwangi`,
                'Fallback Banyuwangi',
                'Browser tidak mendukung deteksi lokasi. Menampilkan rekomendasi dari Banyuwangi Kota — silakan pilih wilayah secara manual.',
                true
            );
            selectManualArea(DEFAULT_AREA, true);
            return;
        }

        setLoading(true);
        updateLocationBanner(
            currentEl?.textContent || `${state.area}, Kabupaten Banyuwangi`,
            'Mendeteksi...',
            'Meminta izin lokasi dari browser...'
        );

        navigator.geolocation.getCurrentPosition(
            (pos) => {
                setLoading(false);
                state.mode = 'gps';
                state.lat = pos.coords.latitude;
                state.lng = pos.coords.longitude;
                updateLocationBanner(
                    'Lokasi Terdeteksi (GPS Browser)',
                    'Lokasi aktif',
                    `Koordinat terdeteksi (${state.lat.toFixed(4)}, ${state.lng.toFixed(4)}). Jarak dihitung ke venue contoh di Banyuwangi.`
                );
                render(true);
            },
            (err) => {
                setLoading(false);
                const reason =
                    err.code === 1
                        ? 'Izin lokasi ditolak.'
                        : 'Lokasi perangkat tidak tersedia saat ini.';
                updateLocationBanner(
                    `${DEFAULT_AREA}, Kabupaten Banyuwangi`,
                    'Fallback aktif',
                    `${reason} Menggunakan Banyuwangi Kota sebagai acuan — kamu bisa mengganti wilayah secara manual.`,
                    true
                );
                selectManualArea(DEFAULT_AREA, true);
            },
            { enableHighAccuracy: false, timeout: 8000, maximumAge: 60000 }
        );
    });

    // Sport tabs
    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            state.sport = tab.dataset.filter;
            render(true);
        });
    });

    // Reset button
    resetBtn?.addEventListener('click', () => {
        state.sport = 'semua';
        render(true);
    });

    // Sync with hero search bar form
    searchForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        state.sport = searchSport?.value || 'semua';
        const pickedArea = searchArea?.value || 'semua';
        if (pickedArea !== 'semua' && areaCoords[pickedArea]) {
            selectManualArea(pickedArea, false);
        } else {
            render(true);
        }
        section.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'start' });
    });

    render(false);
}
