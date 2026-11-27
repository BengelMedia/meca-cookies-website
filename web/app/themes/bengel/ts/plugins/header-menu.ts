document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector<HTMLElement>('.HeaderComponent');

    if (!header) {
        return;
    }

    const toggle = header.querySelector<HTMLButtonElement>('.header-toggle');

    const zetSchaduw = () => {
        header.classList.toggle('is-scrolled', window.scrollY > 0 && header.getBoundingClientRect().top <= 0);
    };

    zetSchaduw();
    window.addEventListener('scroll', zetSchaduw, {passive: true});

    const closeMenu = () => {
        header.classList.remove('is-open');
        toggle?.setAttribute('aria-expanded', 'false');
    };

    toggle?.addEventListener('click', () => {
        const isOpen = header.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    header.querySelectorAll('.header-menu a').forEach((link) => {
        link.addEventListener('click', closeMenu);
    });

    const search = header.querySelector<HTMLFormElement>('.header-search');
    const searchInput = search?.querySelector<HTMLInputElement>('input[type="search"]');

    search?.addEventListener('submit', (event) => {
        if (!search.classList.contains('is-open') || !searchInput?.value.trim()) {
            event.preventDefault();
            search.classList.add('is-open');
            searchInput?.focus();
        }
    });

    document.addEventListener('click', (event) => {
        if (search && !search.contains(event.target as Node) && !searchInput?.value.trim()) {
            search.classList.remove('is-open');
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeMenu();
            search?.classList.remove('is-open');
        }
    });
});
