<?php
$uitgelicht = get_sub_field('uitgelicht');
$boxen = get_sub_field('boxen');
$uitgelicht_product = $uitgelicht['product'] ? wc_get_product($uitgelicht['product']->ID) : null;
?>

<section class="Aanbod">
    <div class="aanbod-inner animatie-groep">
        <?php if ($uitgelicht_product) { ?>
            <div class="aanbod-uitgelicht">
                <?= $uitgelicht_product->get_image('medium', ['class' => 'aanbod-uitgelicht-foto']) ?>

                <div class="aanbod-uitgelicht-tekst">
                    <?php if ($uitgelicht['label']) { ?>
                        <span class="aanbod-label"><?= esc_html($uitgelicht['label']) ?></span>
                    <?php } ?>

                    <h2 class="aanbod-titel"><?= esc_html($uitgelicht['titel'] ?: $uitgelicht_product->get_name()) ?></h2>

                    <p class="aanbod-prijs">
                        <?= esc_html($uitgelicht['prijs_tekst']) ?>
                        <strong><?= wc_price(wc_get_price_to_display($uitgelicht_product)) ?></strong><?php if ($uitgelicht['tekst']) { ?><span class="aanbod-prijs-tekst">. <?= esc_html($uitgelicht['tekst']) ?></span><?php } ?>
                    </p>

                    <?php if ($uitgelicht['link']) { ?>
                        <?= meca_link($uitgelicht['link'], 'aanbod-knop') ?>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>

        <?php if ($boxen['producten']) { ?>
            <div class="aanbod-boxen">
                <?php if ($boxen['titel']) { ?>
                    <h2 class="aanbod-titel"><?= esc_html($boxen['titel']) ?></h2>
                <?php } ?>

                <ul class="aanbod-boxen-lijst">
                    <?php foreach ($boxen['producten'] as $post_product) {
                        $box = wc_get_product($post_product->ID); ?>
                        <li>
                            <a href="<?= esc_url($box->get_permalink()) ?>" class="aanbod-box">
                                <span class="aanbod-box-naam"><?= esc_html($box->get_name()) ?></span>
                                <span class="aanbod-box-prijs"><?= wc_price(wc_get_price_to_display($box)) ?></span>
                            </a>
                        </li>
                    <?php } ?>
                </ul>

                <?php if ($boxen['link']) { ?>
                    <?= meca_link($boxen['link'], 'aanbod-knop') ?>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</section>
