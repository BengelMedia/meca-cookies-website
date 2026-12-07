<?php
$intro = is_product_category() ? term_description() : get_post_field('post_content', wc_get_page_id('shop'));
?>

<div class="ShopKop">
    <div class="shopkop-inner">
        <?php Kruimelpad::display(); ?>

        <h1 class="shopkop-titel"><?php woocommerce_page_title(); ?></h1>

        <?php if ($intro) { ?>
            <div class="shopkop-intro"><?= wpautop(wp_kses_post($intro)) ?></div>
        <?php } ?>
    </div>
</div>
