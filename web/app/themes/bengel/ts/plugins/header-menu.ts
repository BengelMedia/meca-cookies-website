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
        .filter((link) => link.pathname === location.pathname && link.hash && document.getElementById(link.hash.slice(1)));

    const zetActief = () => {
        if (!ankers.length) {
            return;
        }
        const lijn = header.offsetHeight + 1;
        const actief = ankers.find((link) => {
            const sectie = document.getElementById(link.hash.slice(1))!.getBoundingClientRect();
            return sectie.top <= lijn && sectie.bottom > lijn;
        });
        ankers.forEach((link) => link.parentElement?.classList.toggle('current-menu-item', link === actief));
        vasteActief?.classList.toggle('current-menu-item', !actief);
    };

    let gepland = false;
    zetSchaduw();
    zetActief();
    window.addEventListener('scroll', () => {
        if (gepland) {
            return;
        }
        gepland = true;
        requestAnimationFrame(() => {
            zetSchaduw();
            zetActief();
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
