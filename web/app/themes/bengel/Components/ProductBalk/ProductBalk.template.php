<?php

use Freekattema\Wp\Components\ComponentData;

$product = ComponentData::data()->get('product');
if (!$product instanceof WC_Product || !$product->is_purchasable() || !$product->is_in_stock()) {
    return;
}
?>

<div class="ProductBalk" data-box="<?= esc_attr(meca_tekst('box', 'balk_knop')) ?>" data-keuze="<?= esc_attr(meca_tekst('productpagina', 'keuze_nodig')) ?>" inert>
    <span class="product-balk-naam"><?= esc_html($product->get_name()) ?></span>
    <button type="button" class="product-balk-knop"><?= esc_html($product->single_add_to_cart_text()) ?></button>
</div>
