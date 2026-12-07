<?php

use Freekattema\Wp\Components\ComponentData;

$product = ComponentData::data()->get('product');
if (!$product instanceof WC_Product) {
    return;
}
$label = get_field('label', $product->get_id());
$bestel = $product;
if ($product instanceof WC_Product_Variable) {
    $varianten = $product->get_visible_children();
    $bestel = $varianten ? wc_get_product($varianten[0]) : $product;
}
?>

<article class="ProductKaart<?= meca_kleur_klasse($product->get_id()) ?><?= $product->is_in_stock() ? '' : ' is-niet-bestelbaar' ?>">
    <?php if ($label) { ?>
        <span class="product-label"><?= esc_html($label) ?></span>
    <?php } ?>

    <a href="<?= esc_url($product->get_permalink()) ?>" class="product-afbeelding" tabindex="-1" aria-hidden="true">
        <?= $product->get_image('medium_large') ?>
    </a>

    <div class="product-content">
        <h3 class="product-naam">
            <a href="<?= esc_url($product->get_permalink()) ?>"><?= $product->get_name() ?></a>
        </h3>

        <?php if ($omschrijving = $product->get_short_description()) { ?>
            <p class="product-omschrijving"><?= wp_strip_all_tags($omschrijving) ?></p>
        <?php } ?>
    </div>

    <div class="product-footer">
        <div class="product-prijs"><?= $bestel->get_price_html() ?></div>

        <?php if ($product->is_in_stock()) {
            $box = meca_box_aantal($product);
            $ajax = $bestel->is_purchasable() && $bestel->is_in_stock() && ($bestel->supports('ajax_add_to_cart') || $bestel instanceof WC_Product_Variation) && !$box;
            $tekst = $ajax ? meca_tekst('shop', 'kaart_knop') : ($box ? meca_tekst('box', 'kaart_knop') : meca_tekst('shop', 'kaart_bekijk'));
        ?>
            <a href="<?= esc_url($ajax ? add_query_arg('add-to-cart', $bestel->get_id(), $product->get_permalink()) : $product->get_permalink()) ?>"
               class="product-winkelwagen<?= $ajax ? ' add_to_cart_button ajax_add_to_cart' : '' ?>"
               data-product_id="<?= esc_attr($bestel->get_id()) ?>"
               data-quantity="1"
               rel="nofollow"
               aria-label="<?= esc_attr($tekst . ': ' . $product->get_name()) ?>">
                <i class="fa-solid fa-plus"></i>
                <span class="product-winkelwagen-tekst"><?= esc_html($tekst) ?></span>
            </a>
        <?php } ?>
    </div>
</article>
