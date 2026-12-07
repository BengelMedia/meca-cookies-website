<?php
$shop = get_field('shop', 'options') ?: [];
$titel = $shop['tip_titel'] ?? '';
$tekst = $shop['tip_tekst'] ?? '';

if (!$titel && !$tekst) {
    return;
}
?>

<div class="ShopTip">
    <?php if ($titel) { ?>
        <span class="shoptip-titel"><?= esc_html($titel) ?></span>
    <?php } ?>

    <?php if ($tekst) { ?>
        <p class="shoptip-tekst"><?= esc_html($tekst) ?></p>
    <?php } ?>
</div>
