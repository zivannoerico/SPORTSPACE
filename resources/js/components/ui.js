/**
 * Shared frontend-only UI interactions across public pages, auth, and dashboards:
 * - Modals: [data-modal-open="<id>"], [data-modal-close], [data-modal]
 * - Accordions: [data-accordion-btn] -> toggles next element / [aria-controls]
 * - Password toggle: [data-password-toggle] inside a relative wrapper with input
 * - Upload preview: [data-upload-input] with [data-upload-preview] & [data-upload-name]
 * - Tabs: [data-tab-group] with [data-tab-btn="<key>"] and [data-tab-panel="<key>"]
 * - Table / list filter: [data-filter-root] with [data-filter-search], [data-filter-select], [data-filter-row]
 * - Demo forms: [data-demo-form] shows frontend validation or feedback banner without backend submit
 * - Dashboard mobile sidebar: [data-sidebar-toggle], [data-sidebar], [data-sidebar-backdrop]
 */
export function initUI() {
    // 1. Modals
    document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const modal = document.getElementById(trigger.dataset.modalOpen);
            if (!modal) return;
            modal.hidden = false;
            document.body.classList.add('overflow-hidden');
        });
    });

    const closeModal = (modal) => {
        if (!modal) return;
        modal.hidden = true;
        document.body.classList.remove('overflow-hidden');
    };

    document.querySelectorAll('[data-modal]').forEach((modal) => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal(modal);
        });
        modal.querySelectorAll('[data-modal-close]').forEach((btn) => {
            btn.addEventListener('click', () => closeModal(modal));
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        document.querySelectorAll('[data-modal]:not([hidden])').forEach(closeModal);
    });

    // 2. Accordions
    document.querySelectorAll('[data-accordion-btn]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const panel = document.getElementById(btn.getAttribute('aria-controls'));
            if (!panel) return;
            const open = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', String(!open));
            panel.hidden = open;
            btn.querySelector('[data-accordion-icon]')?.classList.toggle('rotate-180', !open);
        });
    });

    // 3. Password visibility toggle
    document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.passwordToggle);
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Lihat kata sandi');
            btn.querySelector('[data-eye-show]')?.classList.toggle('hidden', show);
            btn.querySelector('[data-eye-hide]')?.classList.toggle('hidden', !show);
        });
    });

    // 4. File upload preview
    document.querySelectorAll('[data-upload-input]').forEach((input) => {
        input.addEventListener('change', () => {
            const file = input.files?.[0];
            const root = input.closest('[data-upload-root]') || document;
            const nameEl = root.querySelector('[data-upload-name]');
            const previewEl = root.querySelector('[data-upload-preview]');
            if (!file) return;
            if (nameEl) nameEl.textContent = `${file.name} (${Math.round(file.size / 1024)} KB)`;
            if (previewEl && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (ev) => {
                    previewEl.src = ev.target.result;
                    previewEl.hidden = false;
                };
                reader.readAsDataURL(file);
            }
        });
    });

    // 4b. Multi-file image preview & remove/replace before submit
    document.querySelectorAll('[data-multi-upload]').forEach((root) => {
        const input = root.querySelector('[data-multi-upload-input]');
        const list = root.querySelector('[data-multi-upload-list]');
        if (!input || !list) return;

        let selectedFiles = [];

        const syncInput = () => {
            const dt = new DataTransfer();
            selectedFiles.forEach((f) => dt.items.add(f));
            input.files = dt.files;
        };

        const render = () => {
            list.innerHTML = '';
            list.hidden = selectedFiles.length === 0;

            selectedFiles.forEach((file, idx) => {
                const card = document.createElement('div');
                card.className = 'relative overflow-hidden rounded-control border border-line bg-mist';

                const img = document.createElement('img');
                img.alt = file.name;
                img.className = 'aspect-[16/10] w-full object-cover';

                const reader = new FileReader();
                reader.onload = (ev) => {
                    img.src = ev.target.result;
                };
                reader.readAsDataURL(file);

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.setAttribute('aria-label', 'Hapus foto ' + file.name);
                removeBtn.className = 'absolute top-1.5 right-1.5 grid size-6 place-items-center rounded-full bg-deep/85 text-xs font-bold text-paper hover:bg-danger';
                removeBtn.textContent = '×';
                removeBtn.addEventListener('click', () => {
                    selectedFiles.splice(idx, 1);
                    syncInput();
                    render();
                });

                card.appendChild(img);
                card.appendChild(removeBtn);
                list.appendChild(card);
            });
        };

        input.addEventListener('change', () => {
            const incoming = [...(input.files || [])].filter((f) => f.type.startsWith('image/'));
            selectedFiles = [...selectedFiles, ...incoming].slice(0, 8);
            syncInput();
            render();
        });
    });

    // 5. Tabs
    document.querySelectorAll('[data-tab-group]').forEach((group) => {
        const buttons = [...group.querySelectorAll('[data-tab-btn]')];
        const panels = [...group.querySelectorAll('[data-tab-panel]')];
        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const key = btn.dataset.tabBtn;
                buttons.forEach((b) => {
                    const active = b.dataset.tabBtn === key;
                    b.dataset.active = String(active);
                    b.setAttribute('aria-selected', String(active));
                });
                panels.forEach((p) => {
                    p.hidden = p.dataset.tabPanel !== key;
                });
            });
        });
    });

    // 6. Generic table / list filter
    document.querySelectorAll('[data-filter-root]').forEach((root) => {
        const search = root.querySelector('[data-filter-search]');
        const selects = [...root.querySelectorAll('[data-filter-select]')];
        const chips = [...root.querySelectorAll('[data-filter-chip]')];
        const rows = [...root.querySelectorAll('[data-filter-row]')];
        const empty = root.querySelector('[data-filter-empty]');
        const count = root.querySelector('[data-filter-count]');
        let activeChip = 'semua';

        const apply = () => {
            const q = (search?.value || '').trim().toLowerCase();
            let visible = 0;

            rows.forEach((row) => {
                const text = (row.dataset.search || row.textContent || '').toLowerCase();
                let ok = !q || text.includes(q);

                if (ok && activeChip !== 'semua') {
                    ok = row.dataset.status === activeChip || row.dataset.role === activeChip;
                }

                selects.forEach((sel) => {
                    if (!ok || sel.value === 'semua') return;
                    const key = sel.dataset.filterSelect;
                    if (row.dataset[key] && row.dataset[key] !== sel.value) ok = false;
                });

                row.hidden = !ok;
                if (ok) visible += 1;
            });

            if (empty) empty.hidden = visible !== 0;
            if (count) count.textContent = `Menampilkan ${visible} dari ${rows.length} data contoh`;
        };

        search?.addEventListener('input', apply);
        selects.forEach((sel) => sel.addEventListener('change', apply));
        chips.forEach((chip) => {
            chip.addEventListener('click', () => {
                activeChip = chip.dataset.filterChip;
                chips.forEach((c) => {
                    const isAct = c.dataset.filterChip === activeChip;
                    c.dataset.active = String(isAct);
                    c.setAttribute('aria-pressed', String(isAct));
                });
                apply();
            });
        });

        apply();
    });

    // 7. Demo forms (frontend-only validation & feedback)
    document.querySelectorAll('[data-demo-form]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const feedback = form.querySelector('[data-demo-feedback]');
            const errBox = form.querySelector('[data-demo-error]');
            const required = [...form.querySelectorAll('[required]')];
            let valid = true;

            required.forEach((el) => {
                const empty = el.type === 'checkbox' ? !el.checked : !el.value.trim();
                el.classList.toggle('border-danger', empty);
                if (empty) valid = false;
            });

            if (!valid) {
                if (errBox) errBox.hidden = false;
                if (feedback) feedback.hidden = true;
                return;
            }

            if (errBox) errBox.hidden = true;
            if (feedback) feedback.hidden = false;
        });
    });

    // 8. Dashboard mobile sidebar
    const sidebar = document.querySelector('[data-sidebar]');
    const backdrop = document.querySelector('[data-sidebar-backdrop]');
    const setSidebar = (open) => {
        if (!sidebar) return;
        sidebar.classList.toggle('hidden', !open);
        sidebar.classList.toggle('flex', open);
        if (backdrop) backdrop.hidden = !open;
    };
    document.querySelectorAll('[data-sidebar-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const isClosed = sidebar?.classList.contains('hidden');
            setSidebar(Boolean(isClosed));
        });
    });
    backdrop?.addEventListener('click', () => setSidebar(false));
    document.querySelectorAll('[data-sidebar-close]').forEach((btn) => {
        btn.addEventListener('click', () => setSidebar(false));
    });

    // 9. Action status demo buttons (approve / reject / cancel)
    document.querySelectorAll('[data-action-toast]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = document.getElementById(btn.dataset.actionTarget || 'action-feedback');
            if (!target) return;
            target.textContent = btn.dataset.actionToast;
            target.hidden = false;
            const modal = btn.closest('[data-modal]');
            if (modal) closeModal(modal);
        });
    });
}
