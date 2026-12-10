document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector<HTMLElement>('.HeaderComponent');

    if (!header) {
        return;
    }

    const toggle = header.querySelector<HTMLButtonElement>('.header-toggle');

    const zetSchaduw = () => {
        header.classList.toggle('is-scrolled', window.scrollY > 0 && header.getBoundingClientRect().top <= 0);
    };

    const vasteActief = header.querySelector('.header-menu .current-menu-item');
    const ankers = [...header.querySelectorAll<HTMLAnchorElement>('.header-menu a[href*="#"]')]
        .filter((link) => link.pathname === location.pathname && link.hash);

    const zetActief = () => {
        const actief = ankers.find((link) => link.hash === location.hash);
        ankers.forEach((link) => link.parentElement?.classList.toggle('current-menu-item', link === actief));
        vasteActief?.classList.toggle('current-menu-item', !actief);
    };

    zetActief();
    window.addEventListener('hashchange', zetActief);

    let gepland = false;
    zetSchaduw();
    window.addEventListener('scroll', () => {
        if (gepland) {
            return;
        }
        gepland = true;
        requestAnimationFrame(() => {
            zetSchaduw();
            gepland = false;
        });
    }, {passive: true});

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
