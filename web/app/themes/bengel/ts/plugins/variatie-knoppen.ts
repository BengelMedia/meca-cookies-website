declare const jQuery: any;

document.addEventListener('DOMContentLoaded', () => {
    const keuzes = document.querySelectorAll<HTMLElement>('.variatie-keuze');

    if (!keuzes.length || typeof jQuery === 'undefined') {
        return;
    }

    const werkBij = (keuze: HTMLElement, select = keuze.querySelector<HTMLSelectElement>('select')) => {
        if (!select) {
            return;
        }
        const beschikbaar = Array.from(select.options).filter((optie) => !optie.disabled).map((optie) => optie.value);
        keuze.querySelectorAll<HTMLButtonElement>('.variatie-knop').forEach((knop) => {
            const actief = knop.dataset.waarde === select.value;
            knop.classList.toggle('is-actief', actief);
            knop.setAttribute('aria-checked', actief ? 'true' : 'false');
            knop.disabled = !beschikbaar.includes(knop.dataset.waarde ?? '');
        });
    };

    keuzes.forEach((keuze) => {
        const select = keuze.querySelector<HTMLSelectElement>('select');

        keuze.querySelectorAll<HTMLButtonElement>('.variatie-knop').forEach((knop) => {
            knop.addEventListener('click', () => {
                if (!select || select.value === knop.dataset.waarde) {
                    return;
                }
                select.value = knop.dataset.waarde ?? '';
                jQuery(select).trigger('change');
            });
        });

        werkBij(keuze, select);
    });

    jQuery('.variations_form').on('woocommerce_update_variation_values reset_data found_variation', () => keuzes.forEach((keuze) => werkBij(keuze)));
});
