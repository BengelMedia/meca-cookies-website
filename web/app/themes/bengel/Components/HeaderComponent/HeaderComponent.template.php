<?php
$logo = get_field('logo', 'options');
$aankondigingen = get_field('aankondigingen', 'options');
$knop = get_field('header_knop', 'options');
$aantal = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
?>

<?php if ($aankondigingen) { ?>
    <div class="header-aankondiging">
        <?php foreach ($aankondigingen as $aankondiging) { ?>
            <span class="<?= $aankondiging['uitgelicht'] ? 'is-uitgelicht' : '' ?>"><?= esc_html($aankondiging['tekst']) ?></span>
        <?php } ?>
    </div>
<?php } ?>

<header class="HeaderComponent">
    <div class="header-inner">
        <button type="button" class="header-rond header-toggle" aria-label="Menu" aria-expanded="false" aria-controls="header-menu">
            <i class="fa-solid fa-bars header-toggle-open" aria-hidden="true"></i>
            <i class="fa-solid fa-xmark header-toggle-close" aria-hidden="true"></i>
        </button>

        <?php if ($logo) { ?>
            <a href="<?= esc_url(home_url('/')) ?>" class="header-logo" aria-label="<?= esc_attr(get_bloginfo('name') . ' – naar home') ?>">
                <?= wp_get_attachment_image($logo['ID'], 'medium_large', false, ['class' => 'no-lazyload', 'loading' => 'eager']) ?>
            </a>
        <?php } ?>

        <nav class="header-menu" id="header-menu" aria-label="Hoofdmenu">
            <?php wp_nav_menu(array(
                'theme_location' => 'main-menu',
                'container' => false,
            )); ?>
        </nav>

        <div class="header-acties">
            <a href="<?= esc_url(wc_get_cart_url()) ?>" class="header-rond header-winkelmand">
                <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                <?= meca_winkelmand_aantal($aantal) ?>
            </a>

            <?php if ($knop) { ?>
                <a href="<?= esc_url($knop['url']) ?>" class="header-knop" <?php if ($knop['target']) { ?>target="<?= esc_attr($knop['target']) ?>"<?php } ?>>
                    <?= $knop['title'] ?>
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            <?php } ?>
        </div>
    </div>
</header>
