<?php
$winkelmand = get_field('winkelmand', 'options');
$producten = array_filter(array_map('wc_get_product', $winkelmand['leeg_producten'] ?? []), fn($product) => $product && $product->is_visible());
?>

<div class="WinkelmandLeeg">
    <div class="winkelmand-leeg-melding wc-empty-cart-message">
        <p class="winkelmand-leeg-titel"><?= esc_html($winkelmand['leeg_titel'] ?? '') ?></p>

        <a href="<?= esc_url(wc_get_page_permalink('shop')) ?>" class="winkelmand-leeg-knop">
            <?= esc_html($winkelmand['leeg_knop'] ?? '') ?>
        </a>
    </div>

    <?php if ($producten) { ?>
        <section class="winkelmand-leeg-producten">
            <?php if (!empty($winkelmand['leeg_producten_titel'])) { ?>
                <h2 class="winkelmand-leeg-producten-titel"><?= esc_html($winkelmand['leeg_producten_titel']) ?></h2>
            <?php } ?>

            <div class="winkelmand-leeg-lijst">
                <?php foreach ($producten as $product) {
                    ProductKaart::display(['product' => $product]);
                } ?>
            </div>
        </section>
    <?php } ?>
</div>
