import { createOverlay } from './ui';

export function initHeroSlider() {
    const hero = document.querySelector('[data-hero]');
    if (!hero) return;

    const slides = [...hero.querySelectorAll('[data-hero-slide]')];
    const dots = [...hero.querySelectorAll('[data-hero-dot]')];
    if (slides.length < 2) return;

    let current = 0;
    let timer;

    const show = (index) => {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            const active = i === current;
            slide.classList.toggle('opacity-100', active);
            slide.classList.toggle('opacity-0', !active);
            slide.setAttribute('aria-hidden', String(!active));
            const img = slide.querySelector('img');
            img.classList.remove('animate-ken-burns');
            if (active) {
                void img.offsetWidth;
                img.classList.add('animate-ken-burns');
            }
        });
        dots.forEach((dot, i) => {
            const active = i === current;
            dot.classList.toggle('w-8', active);
            dot.classList.toggle('bg-gold-500', active);
            dot.classList.toggle('w-2', !active);
            dot.classList.toggle('bg-beige-200/40', !active);
            dot.setAttribute('aria-current', active ? 'true' : 'false');
        });
    };

    const restart = () => {
        clearInterval(timer);
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            timer = setInterval(() => show(current + 1), 6500);
        }
    };

    hero.querySelector('[data-hero-next]')?.addEventListener('click', () => { show(current + 1); restart(); });
    hero.querySelector('[data-hero-prev]')?.addEventListener('click', () => { show(current - 1); restart(); });
    dots.forEach((dot) => dot.addEventListener('click', () => { show(Number(dot.dataset.heroDot)); restart(); }));
    restart();
}

export function initDishModal() {
    const root = document.querySelector('[data-dish-modal]');
    if (!root) return;

    const panel = root.querySelector('[data-dish-modal-panel]');
    const overlay = createOverlay(root, { panel });
    const $ = (name) => root.querySelector(`[data-dish-modal-${name}]`);

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-dish-open]');
        if (!trigger) return;
        const card = trigger.closest('[data-dish]');
        if (!card) return;
        const data = card.dataset;

        $('image').src = data.image;
        $('image').alt = data.name;
        $('name').textContent = data.name;
        $('category').textContent = data.categoryName || '';
        $('description').textContent = data.description;
        $('price').textContent = data.price;
        $('badge').hidden = data.featured !== '1';
        overlay.open();
        root.querySelector('button[data-dish-modal-close]')?.focus();
    });

    root.querySelectorAll('[data-dish-modal-close]').forEach((el) => el.addEventListener('click', overlay.close));
}

export function initSearchOverlay() {
    const root = document.querySelector('[data-search-overlay]');
    if (!root) return;

    const input = root.querySelector('[data-search-input]');
    const overlay = createOverlay(root, { onOpen: () => setTimeout(() => input?.focus(), 150) });

    document.querySelectorAll('[data-search-open]').forEach((btn) => btn.addEventListener('click', overlay.open));
    root.querySelectorAll('[data-search-close]').forEach((el) => el.addEventListener('click', overlay.close));
    document.addEventListener('keydown', (event) => {
        const typing = ['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName);
        if (event.key === '/' && !typing && !overlay.isOpen()) {
            event.preventDefault();
            overlay.open();
        }
    });
}

const normalize = (value) => value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');

export function initMenuFilters() {
    const menu = document.querySelector('[data-menu]');
    if (!menu) return;

    const chips = [...menu.querySelectorAll('[data-filter]')];
    const items = [...menu.querySelectorAll('[data-menu-grid] [data-dish]')];
    const empty = menu.querySelector('[data-menu-empty]');
    const search = menu.querySelector('[data-menu-search]');
    const form = menu.querySelector('[data-menu-search-form]');
    const summary = menu.querySelector('[data-menu-summary]');
    let category = menu.dataset.activeCategory || 'all';
    let pending;

    const apply = (animate = true) => {
        const term = normalize(search?.value.trim() || '');
        chips.forEach((chip) => chip.setAttribute('aria-selected', String(chip.dataset.filter === category)));

        const matches = (item) =>
            (category === 'all' || item.dataset.category === category) &&
            (!term || normalize(`${item.dataset.name} ${item.dataset.description}`).includes(term));

        clearTimeout(pending);
        items.forEach((item) => !matches(item) && !item.hidden && animate && item.classList.add('is-leaving'));

        pending = setTimeout(() => {
            let visible = 0;
            items.forEach((item) => {
                const show = matches(item);
                item.classList.remove('is-leaving');
                if (show) {
                    visible++;
                    if (item.hidden) {
                        item.hidden = false;
                        item.classList.add('is-leaving');
                        requestAnimationFrame(() => requestAnimationFrame(() => item.classList.remove('is-leaving')));
                    }
                    item.classList.add('is-visible');
                } else {
                    item.hidden = true;
                }
            });
            empty?.classList.toggle('hidden', visible > 0);
            if (summary) {
                const raw = search?.value.trim() || '';
                summary.classList.toggle('hidden', !raw);
                summary.classList.toggle('flex', !!raw);
                summary.querySelector('[data-menu-count]').textContent = visible;
                summary.querySelector('[data-menu-term]').textContent = raw;
            }
        }, animate ? 300 : 0);

        const url = new URL(window.location.href);
        const raw = search?.value.trim() || '';
        raw ? url.searchParams.set('q', raw) : url.searchParams.delete('q');
        category === 'all' ? url.searchParams.delete('categorie') : url.searchParams.set('categorie', category);
        history.replaceState(null, '', url);
    };

    chips.forEach((chip) => chip.addEventListener('click', () => {
        category = chip.dataset.filter;
        apply();
        chip.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
    }));

    chips.forEach((chip, index) => chip.addEventListener('keydown', (event) => {
        const step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
        if (!step) return;
        const next = chips[(index + step + chips.length) % chips.length];
        next.focus();
        next.click();
    }));

    let debounce;
    search?.addEventListener('input', () => {
        clearTimeout(debounce);
        debounce = setTimeout(() => apply(), 180);
    });
    summary?.querySelector('[data-menu-clear]')?.addEventListener('click', (event) => {
        if (!search || !items.length) return;
        event.preventDefault();
        search.value = '';
        apply();
        search.focus();
    });
    form?.addEventListener('submit', (event) => {
        if (items.length) {
            event.preventDefault();
            apply();
        }
    });

    apply(false);
}

export function initGallery() {
    const items = [...document.querySelectorAll('[data-gallery-item]')];
    const root = document.querySelector('[data-lightbox]');
    if (!items.length || !root) return;

    const image = root.querySelector('[data-lightbox-image]');
    const overlay = createOverlay(root);
    let index = 0;

    const show = (i) => {
        index = (i + items.length) % items.length;
        image.src = items[index].dataset.src;
        image.alt = items[index].dataset.alt;
    };

    items.forEach((item, i) => item.addEventListener('click', () => { show(i); overlay.open(); }));
    root.querySelector('[data-lightbox-close]').addEventListener('click', overlay.close);
    root.querySelector('[data-lightbox-prev]').addEventListener('click', () => show(index - 1));
    root.querySelector('[data-lightbox-next]').addEventListener('click', () => show(index + 1));
    root.addEventListener('click', (event) => event.target === root && overlay.close());
    document.addEventListener('keydown', (event) => {
        if (!overlay.isOpen()) return;
        if (event.key === 'ArrowRight') show(index + 1);
        if (event.key === 'ArrowLeft') show(index - 1);
    });
}

export function initReservationForm() {
    const form = document.querySelector('[data-reservation-form]');
    if (!form) return;

    const dateInput = form.querySelector('[data-reservation-date]');
    const timeSelect = form.querySelector('[data-reservation-time]');
    if (!dateInput || !timeSelect) return;

    // Restaurant wall-clock time (server timezone), independent of the visitor's timezone.
    const serverNow = Date.parse(`${dateInput.dataset.now || new Date().toISOString().slice(0, 19)}Z`);
    const loadedAt = Date.now();
    const restaurantNow = () => new Date(serverNow + (Date.now() - loadedAt));
    const toDate = (d) => d.toISOString().slice(0, 10);
    const toTime = (d) => d.toISOString().slice(11, 16);

    if (!dateInput.value) dateInput.value = dateInput.min || toDate(restaurantNow());

    const refreshSlots = () => {
        const now = restaurantNow();
        const today = toDate(now);
        const isToday = dateInput.value === today;
        const limit = new Date(now.getTime() + 60 * 60 * 1000);
        const limitStr = toTime(limit);
        const crossesMidnight = toDate(limit) !== today;

        timeSelect.querySelectorAll('option[value]:not([value=""])').forEach((option) => {
            const past = isToday && (crossesMidnight || option.value < limitStr);
            option.disabled = past;
            option.textContent = option.value.replace(':', 'h') + (past ? ' — complet' : '');
        });

        if (timeSelect.selectedOptions[0]?.disabled) timeSelect.value = '';
    };

    dateInput.addEventListener('change', refreshSlots);
    refreshSlots();
}
