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

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeMenu();
        }
    });
});
