<?php
global $product;
$sticker = get_field('sticker', $product->get_id());
?>

<div class="ProductGalerij<?= meca_kleur_klasse($product->get_id()) ?>">
    <?php if ($product->get_image_id()) { ?>
        <?= wp_get_attachment_image($product->get_image_id(), 'large', false, ['class' => 'productgalerij-afbeelding no-lazyload', 'loading' => 'eager', 'fetchpriority' => 'high']) ?>
    <?php } ?>

    <?php if ($sticker) { ?>
        <span class="productgalerij-sticker"><?= esc_html($sticker) ?></span>
    <?php } ?>
</div>
