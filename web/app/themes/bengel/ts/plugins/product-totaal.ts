declare const jQuery: any;

document.addEventListener('DOMContentLoaded', () => {
    const formulier = document.querySelector<HTMLFormElement>('.ProductDetail form.cart');
    const knop = formulier?.querySelector<HTMLButtonElement>('.single_add_to_cart_button');
    const data = formulier?.querySelector<HTMLElement>('.product-detail-prijs-data');
    const aantal = formulier?.querySelector<HTMLInputElement>('input.qty');

    if (!formulier || !knop || !data) {
        return;
    }

    const {valuta = '', decimalen = '2', scheiding = ',', duizendtal = '.', formaat = '%1$s %2$s'} = data.dataset;
    const bedrag = (waarde: number) => {
        const [heel, rest] = waarde.toFixed(Number(decimalen)).split('.');
        const getal = heel.replace(/\B(?=(\d{3})+(?!\d))/g, duizendtal) + (rest ? scheiding + rest : '');
        return formaat.replace('%1$s', valuta).replace('%2$s', getal);
    };

    const desktop = window.matchMedia('(min-width: 992px)');
    const tekst = () => (desktop.matches ? knop.dataset.tekst ?? '' : data.dataset.mobiel ?? '');
    knop.dataset.tekst = knop.textContent?.trim() ?? '';
    let prijs = Number(data.dataset.prijs) || 0;

    const werkBij = () => {
        const totaal = prijs * (Number(aantal?.value) || 1);
        knop.textContent = totaal > 0 ? `${tekst()} · ${bedrag(totaal)}` : tekst();
    };

    aantal?.addEventListener('change', werkBij);
    aantal?.addEventListener('input', werkBij);
    desktop.addEventListener('change', werkBij);

    if (typeof jQuery !== 'undefined') {
        jQuery(formulier).on('found_variation', (_event: unknown, variatie: { display_price?: number }) => {
            prijs = Number(variatie.display_price) || prijs;
            werkBij();
        });
    }

    werkBij();
});
