<?php

use Freekattema\Wp\Components\ComponentData;

$bestelling = ComponentData::data()->get('bestelling');
$afrekenen = get_field('afrekenen', 'options');
$knop = $afrekenen['bedankt_knop'] ?? null;

if (!$bestelling instanceof WC_Order) {
    return;
}
?>

<div class="Bedankt">
    <?php if (!empty($afrekenen['bedankt_afbeelding'])) { ?>
        <?= wp_get_attachment_image($afrekenen['bedankt_afbeelding'], 'medium', false, ['class' => 'bedankt-afbeelding', 'alt' => '']) ?>
    <?php } ?>

    <?php if (!empty($afrekenen['bedankt_label'])) { ?>
        <span class="bedankt-label"><?= esc_html($afrekenen['bedankt_label']) ?></span>
    <?php } ?>

    <h1 class="bedankt-titel"><?= esc_html($afrekenen['bedankt_titel'] ?? '') ?></h1>

    <?php if (!empty($afrekenen['bedankt_tekst'])) { ?>
        <p class="bedankt-tekst"><?= esc_html($afrekenen['bedankt_tekst']) ?></p>
    <?php } ?>

    <dl class="bedankt-gegevens">
        <div>
            <dt><?= esc_html($afrekenen['bestelnummer'] ?? '') ?></dt>
            <dd><?= esc_html($bestelling->get_order_number()) ?></dd>
        </div>
        <div>
            <dt><?= esc_html($afrekenen['totaal'] ?? '') ?></dt>
            <dd><?= wc_price($bestelling->get_total(), ['currency' => $bestelling->get_currency()]) ?></dd>
        </div>
        <div>
            <dt><?= esc_html($afrekenen['betaalwijze'] ?? '') ?></dt>
            <dd><?= esc_html($bestelling->get_payment_method_title()) ?></dd>
        </div>
    </dl>

    <?php if ($knop) { ?>
        <?= meca_link($knop, 'bedankt-knop') ?>
    <?php } ?>

    <?php if ($slogan = get_field('footer_tekst', 'options')) { ?>
        <span class="bedankt-slogan"><?= esc_html($slogan) ?></span>
    <?php } ?>
</div>
