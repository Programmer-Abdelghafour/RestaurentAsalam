const lockScroll = (lock) => document.documentElement.classList.toggle('overflow-hidden', lock);

export function createOverlay(root, { panel, onOpen, onClose } = {}) {
    if (!root) return null;
    let lastFocus = null;

    const open = () => {
        lastFocus = document.activeElement;
        root.classList.add('is-open');
        root.setAttribute('aria-hidden', 'false');
        panel?.classList.remove('translate-y-8', 'translate-x-full');
        lockScroll(true);
        onOpen?.();
    };

    const close = () => {
        root.classList.remove('is-open');
        root.setAttribute('aria-hidden', 'true');
        panel?.classList.add(panel.dataset.hiddenClass || 'translate-y-8');
        lockScroll(false);
        onClose?.();
        lastFocus?.focus?.();
    };

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && root.classList.contains('is-open')) close();
    });

    return { open, close, isOpen: () => root.classList.contains('is-open') };
}

export function initHeader() {
    const header = document.querySelector('[data-header]');
    const inner = header?.querySelector('[data-header-inner]');
    if (!inner) return;

    const update = () => {
        const scrolled = window.scrollY > 24;
        inner.classList.toggle('bg-forest-950/85', scrolled);
        inner.classList.toggle('border-white/10', scrolled);
        inner.classList.toggle('backdrop-blur-xl', scrolled);
        inner.classList.toggle('shadow-2xl', scrolled);
    };
    update();
    window.addEventListener('scroll', update, { passive: true });
}

export function initMobileMenu() {
    const menu = document.querySelector('[data-mobile-menu]');
    const toggle = document.querySelector('[data-mobile-toggle]');
    if (!menu || !toggle) return;

    const panel = menu.querySelector('[data-mobile-panel]');
    const backdrop = menu.querySelector('[data-mobile-backdrop]');

    const setOpen = (open) => {
        menu.classList.toggle('pointer-events-none', !open);
        menu.setAttribute('aria-hidden', String(!open));
        toggle.setAttribute('aria-expanded', String(open));
        panel.classList.toggle('translate-x-full', !open);
        backdrop.classList.toggle('opacity-0', !open);
        lockScroll(open);
        if (open) menu.querySelector('[data-mobile-close]')?.focus();
    };

    toggle.addEventListener('click', () => setOpen(true));
    backdrop.addEventListener('click', () => setOpen(false));
    menu.querySelector('[data-mobile-close]')?.addEventListener('click', () => setOpen(false));
    menu.querySelectorAll('[data-mobile-link]').forEach((link) => link.addEventListener('click', () => setOpen(false)));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') setOpen(false);
    });
    window.matchMedia('(min-width: 1024px)').addEventListener('change', (event) => event.matches && setOpen(false));
}

export function initReveal() {
    const items = document.querySelectorAll('.reveal');
    if (!('IntersectionObserver' in window)) {
        items.forEach((item) => item.classList.add('is-visible'));
        return;
    }
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    items.forEach((item) => observer.observe(item));
}

export function initToasts() {
    document.querySelectorAll('[data-toast]').forEach((toast) => {
        const dismiss = () => {
            toast.classList.add('translate-y-4', 'opacity-0');
            setTimeout(() => toast.remove(), 500);
        };
        toast.querySelector('[data-toast-close]')?.addEventListener('click', dismiss);
        setTimeout(dismiss, 6000);
    });
}

export function initLoadingButtons() {
    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const button = event.submitter || form.querySelector('[type="submit"]');
            if (!button?.dataset.loadingText || form.dataset.submitting) return;
            form.dataset.submitting = '1';
            button.disabled = true;
            button.classList.add('opacity-70', 'cursor-wait');
            button.innerHTML = `<svg class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".3" stroke-width="3"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>${button.dataset.loadingText}`;
        });
    });
}

export function initConfirmations() {
    document.addEventListener('submit', (event) => {
        const message = event.target.dataset?.confirm;
        if (message && !window.confirm(message)) event.preventDefault();
    }, true);
}
