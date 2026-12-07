<?php
global $product;
$ids = $product->get_upsell_ids() ?: wc_get_related_products($product->get_id(), 3);
$producten = array_filter(array_map('wc_get_product', array_slice($ids, 0, 3)), fn($item) => $item && $item->is_visible());

if (!$producten) {
    return;
}
?>

<section class="ProductOokLekker">
    <h2 class="productooklekker-titel"><?= esc_html(meca_tekst('productpagina', 'ook_lekker')) ?></h2>

    <div class="productooklekker-lijst">
        <?php foreach ($producten as $item) {
            $prijs = $item instanceof WC_Product_Variable ? wc_price($item->get_variation_price('min', true)) : $item->get_price_html(); ?>
            <a href="<?= esc_url($item->get_permalink()) ?>" class="productooklekker-item">
                <?= $item->get_image('woocommerce_thumbnail', ['class' => 'productooklekker-afbeelding', 'alt' => '']) ?>
                <span class="productooklekker-tekst">
                    <strong class="productooklekker-naam"><?= esc_html($item->get_name()) ?></strong>
                    <span class="productooklekker-prijs"><?= $prijs ?></span>
                </span>
            </a>
        <?php } ?>
    </div>
</section>
