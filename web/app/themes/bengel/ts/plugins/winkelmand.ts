declare const jQuery: any;

document.addEventListener('DOMContentLoaded', () => {
    if (typeof jQuery === 'undefined') {
        return;
    }

    jQuery(document.body).on('updated_cart_totals', () => jQuery(document.body).trigger('wc_fragment_refresh'));

    if (document.querySelector('.WinkelmandLeeg')) {
        jQuery(document.body).on('added_to_cart', () => window.location.assign(window.location.pathname));
    }

    let wacht: number | undefined;
    document.addEventListener('change', (event) => {
        if (!(event.target as HTMLElement).closest('.woocommerce-cart-form input.qty')) {
            return;
        }
        const knop = document.querySelector<HTMLButtonElement>('.woocommerce-cart-form [name="update_cart"]');
        if (!knop) {
            return;
        }

        clearTimeout(wacht);
        wacht = window.setTimeout(() => {
            knop.disabled = false;
            knop.click();
        }, 400);
    });
});
