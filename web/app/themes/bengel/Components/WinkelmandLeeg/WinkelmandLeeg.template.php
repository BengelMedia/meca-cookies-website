<?php
$winkelmand = get_field('winkelmand', 'options');
?>

<div class="WinkelmandLeeg wc-empty-cart-message">
    <p class="winkelmand-leeg-titel"><?= esc_html($winkelmand['leeg_titel'] ?? '') ?></p>

    <a href="<?= esc_url(wc_get_page_permalink('shop')) ?>" class="winkelmand-leeg-knop">
        <?= esc_html($winkelmand['leeg_knop'] ?? '') ?>
    </a>
</div>
