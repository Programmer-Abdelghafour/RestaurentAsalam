export function initAdmin() {
    if (!document.body.hasAttribute('data-admin')) return;
    initSidebar();
    initDropdowns();
    initImagePreview();
    initAutoSubmit();
    initCharts();
}

function initSidebar() {
    const sidebar = document.querySelector('[data-admin-sidebar]');
    const backdrop = document.querySelector('[data-admin-backdrop]');
    if (!sidebar) return;

    const setOpen = (open) => {
        sidebar.classList.toggle('-translate-x-full', !open);
        backdrop.classList.toggle('hidden', !open);
    };

    document.querySelector('[data-admin-sidebar-open]')?.addEventListener('click', () => setOpen(true));
    document.querySelector('[data-admin-sidebar-close]')?.addEventListener('click', () => setOpen(false));
    backdrop?.addEventListener('click', () => setOpen(false));
    document.addEventListener('keydown', (event) => event.key === 'Escape' && setOpen(false));
}

function initDropdowns() {
    document.querySelectorAll('[data-dropdown]').forEach((dropdown) => {
        const toggle = dropdown.querySelector('[data-dropdown-toggle]');
        const menu = dropdown.querySelector('[data-dropdown-menu]');
        const setOpen = (open) => {
            menu.classList.toggle('hidden', !open);
            toggle.setAttribute('aria-expanded', String(open));
        };
        toggle.addEventListener('click', (event) => {
            event.stopPropagation();
            setOpen(menu.classList.contains('hidden'));
        });
        document.addEventListener('click', (event) => !dropdown.contains(event.target) && setOpen(false));
        document.addEventListener('keydown', (event) => event.key === 'Escape' && setOpen(false));
    });
}

function initImagePreview() {
    document.querySelectorAll('[data-image-input]').forEach((input) => {
        const preview = document.querySelector(input.dataset.imageInput);
        const label = document.querySelector('[data-image-name]');
        input.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file || !preview) return;
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
            preview.parentElement?.querySelector('[data-image-placeholder]')?.remove();
            if (label) label.textContent = `${file.name} · ${(file.size / 1024 / 1024).toFixed(2)} Mo`;
        });
    });
}

function initAutoSubmit() {
    document.querySelectorAll('[data-auto-submit]').forEach((form) => {
        form.querySelectorAll('select, input[type="date"]').forEach((field) => field.addEventListener('change', () => form.requestSubmit()));
    });
}

function initCharts() {
    document.querySelectorAll('[data-chart]').forEach((el) => {
        const data = JSON.parse(el.dataset.chart);
        const render = () => drawBarChart(el, data);
        render();
        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(render, 150);
        });
    });
}

function drawBarChart(el, { labels, reservations, guests }) {
    const width = el.clientWidth;
    const height = el.clientHeight || 280;
    const pad = { top: 20, right: 12, bottom: 32, left: 36 };
    const innerW = width - pad.left - pad.right;
    const innerH = height - pad.top - pad.bottom;
    const max = Math.max(4, ...reservations, ...guests);
    const nice = Math.ceil(max / 4) * 4;
    const group = innerW / labels.length;
    const barW = Math.min(18, group / 3.2);
    const y = (v) => pad.top + innerH - (v / nice) * innerH;
    const ns = 'http://www.w3.org/2000/svg';

    let svg = `<svg xmlns="${ns}" width="${width}" height="${height}" role="img" aria-label="Réservations et convives par mois">
        <defs>
            <linearGradient id="gGold" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#e8c47a"/><stop offset="1" stop-color="#b8892f"/></linearGradient>
            <linearGradient id="gGreen" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#5fae8a"/><stop offset="1" stop-color="#2d6b50"/></linearGradient>
        </defs>`;

    for (let i = 0; i <= 4; i++) {
        const value = (nice / 4) * i;
        svg += `<line x1="${pad.left}" x2="${width - pad.right}" y1="${y(value)}" y2="${y(value)}" stroke="rgba(255,255,255,0.06)" stroke-dasharray="4 4"/>`;
        svg += `<text x="${pad.left - 8}" y="${y(value) + 4}" text-anchor="end" font-size="11" fill="rgba(232,220,196,0.5)">${value}</text>`;
    }

    labels.forEach((label, i) => {
        const cx = pad.left + group * i + group / 2;
        const r = reservations[i];
        const g = guests[i];
        svg += `<rect class="chart-bar" x="${cx - barW - 2}" y="${y(r)}" width="${barW}" height="${innerH + pad.top - y(r)}" rx="5" fill="url(#gGold)" style="animation-delay:${i * 60}ms"><title>${label} : ${r} réservations</title></rect>`;
        svg += `<rect class="chart-bar" x="${cx + 2}" y="${y(g)}" width="${barW}" height="${innerH + pad.top - y(g)}" rx="5" fill="url(#gGreen)" style="animation-delay:${i * 60 + 30}ms"><title>${label} : ${g} convives</title></rect>`;
        svg += `<text x="${cx}" y="${height - 10}" text-anchor="middle" font-size="11" fill="rgba(232,220,196,0.6)">${label}</text>`;
    });

    el.innerHTML = `${svg}</svg>`;
}
