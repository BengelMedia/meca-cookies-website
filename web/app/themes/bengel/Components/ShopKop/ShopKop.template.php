<?php
$intro = is_product_category() ? term_description() : apply_filters('the_content', get_post_field('post_content', wc_get_page_id('shop')));
?>

<div class="ShopKop">
    <div class="shopkop-inner">
        <?php Kruimelpad::display(); ?>

        <h1 class="shopkop-titel"><?php woocommerce_page_title(); ?></h1>

        <?php if ($intro) { ?>
            <div class="shopkop-intro"><?= $intro ?></div>
        <?php } ?>
    </div>
</div>
