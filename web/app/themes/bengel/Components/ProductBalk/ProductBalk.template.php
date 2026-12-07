<?php

use Freekattema\Wp\Components\ComponentData;

$product = ComponentData::data()->get('product');
if (!$product instanceof WC_Product || !$product->is_purchasable() || !$product->is_in_stock()) {
    return;
}
?>

<div class="ProductBalk" inert>
    <span class="product-balk-naam"><?= esc_html($product->get_name()) ?></span>
    <button type="button" class="product-balk-knop"><?= esc_html($product->single_add_to_cart_text()) ?></button>
</div>
