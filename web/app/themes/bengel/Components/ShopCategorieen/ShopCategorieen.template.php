<?php
$categorieen = get_terms([
    'taxonomy' => 'product_cat',
    'parent' => 0,
    'hide_empty' => true,
    'orderby' => 'meta_value_num',
    'meta_key' => 'order',
]);
$huidige = is_product_category() ? get_queried_object_id() : 0;
$totaal = (int) wp_count_posts('product')->publish;
?>

<nav class="ShopCategorieen" aria-label="<?= esc_attr(meca_tekst('schermlezer', 'categorieen')) ?>">
    <h2 class="shopcategorieen-titel"><?= esc_html(meca_tekst('shop', 'categorie_titel')) ?></h2>

    <div class="shopcategorieen-lijst">
        <a href="<?= esc_url(wc_get_page_permalink('shop')) ?>" class="shopcategorieen-item<?= $huidige ? '' : ' is-actief' ?>" <?= $huidige ? '' : 'aria-current="page"' ?>>
            <span><?= esc_html(meca_tekst('shop', 'alles')) ?></span>
            <span class="shopcategorieen-aantal"><?= $totaal ?></span>
        </a>

        <?php if ($categorieen && !is_wp_error($categorieen)) {
            foreach ($categorieen as $categorie) {
                $actief = $huidige === $categorie->term_id; ?>
                <a href="<?= esc_url(get_term_link($categorie)) ?>" class="shopcategorieen-item<?= $actief ? ' is-actief' : '' ?>" <?= $actief ? 'aria-current="page"' : '' ?>>
                    <span><?= esc_html($categorie->name) ?></span>
                    <span class="shopcategorieen-aantal"><?= (int) $categorie->count ?></span>
                </a>
            <?php }
        } ?>
    </div>
</nav>
