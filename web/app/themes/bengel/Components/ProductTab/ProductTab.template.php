<?php

use Freekattema\Wp\Components\ComponentData;

global $product;
$tab = ComponentData::data()->get('tab');
?>

<div class="ProductTab">
    <?php if ($tab === 'beschrijving') { ?>
        <?= apply_filters('the_content', $product->get_description()) ?>
    <?php } ?>

    <?php if ($tab === 'ingredienten') {
        $ingredienten = get_field('ingredienten', $product->get_id());
        $allergenen = get_field('allergenen', $product->get_id()); ?>
        <p>
            <?php if ($ingredienten) { ?>
                <strong><?= esc_html(meca_tekst('productpagina', 'ingredienten')) ?>:</strong> <?= nl2br(esc_html($ingredienten)) ?>
            <?php } ?>
            <?php if ($ingredienten && $allergenen) { ?><br><?php } ?>
            <?php if ($allergenen) { ?>
                <strong><?= esc_html(meca_tekst('productpagina', 'allergenen')) ?>:</strong> <?= esc_html($allergenen) ?>
            <?php } ?>
        </p>
    <?php } ?>

    <?php if ($tab === 'bezorging') { ?>
        <?= wpautop(esc_html(meca_tekst('productpagina', 'bezorging'))) ?>
    <?php } ?>
</div>
