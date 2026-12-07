document.addEventListener('DOMContentLoaded', () => {
    const balk = document.querySelector<HTMLElement>('.ProductBalk');
    const knop = balk?.querySelector<HTMLButtonElement>('.product-balk-knop');
    const formulier = document.querySelector<HTMLFormElement>('.ProductDetail form.cart');
    const origineel = formulier?.querySelector<HTMLButtonElement>('.single_add_to_cart_button');

    if (!balk || !knop || !formulier || !origineel) {
        return;
    }

    const box = formulier.querySelector<HTMLElement>('.BoxSamenstellen');
    const keuze = box ?? formulier.querySelector<HTMLElement>('.variations') ?? formulier;
    const kanBestellen = () => !origineel.disabled && !origineel.classList.contains('disabled');

    const werkBij = () => {
        knop.textContent = kanBestellen() ? origineel.textContent?.trim() ?? '' : ((box ? balk.dataset.box : balk.dataset.keuze) ?? '');
    };

    knop.addEventListener('click', () => {
        if (kanBestellen()) {
            origineel.click();
            return;
        }
        keuze.scrollIntoView({behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'center'});
    });

    new MutationObserver(werkBij).observe(origineel, {attributes: true, attributeFilter: ['class', 'disabled'], childList: true, characterData: true, subtree: true});

    new IntersectionObserver(([item]) => {
        balk.classList.toggle('is-zichtbaar', !item.isIntersecting);
        balk.toggleAttribute('inert', item.isIntersecting);
    }).observe(origineel);

    werkBij();
});
