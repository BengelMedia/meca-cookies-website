<?php
$eyebrow = get_sub_field('eyebrow');
$titel = get_sub_field('titel');
$link = get_sub_field('link');
$producten = get_sub_field('producten');
?>

<section class="Producten">
    <div class="producten-inner">
        <div class="producten-header animatie">
            <div>
                <?php if ($eyebrow) { ?>
                    <div class="producten-eyebrow"><?= $eyebrow ?></div>
                <?php } ?>

                <?php if ($titel) { ?>
                    <h2 class="producten-titel"><?= $titel ?></h2>
                <?php } ?>
            </div>

            <?php if ($link) { ?>
                <?= meca_link($link, 'producten-link') ?>
            <?php } ?>
        </div>

        <?php if ($producten) { ?>
            <div class="producten-lijst animatie-groep">
                <?php foreach ($producten as $post_product) {
                    ProductKaart::display(['product' => wc_get_product($post_product->ID)]);
                } ?>
            </div>
        <?php } ?>
    </div>
</section>
