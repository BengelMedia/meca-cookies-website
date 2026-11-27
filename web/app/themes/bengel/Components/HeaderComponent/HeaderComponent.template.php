<?php
$logo = get_field('logo', 'options');
?>

<header class="HeaderComponent">
    <div class="header-inner">
        <?php if ($logo) { ?>
            <a href="<?= esc_url(home_url('/')) ?>" class="header-logo" aria-label="<?= esc_attr(get_bloginfo('name')) ?>">
                <?= wp_get_attachment_image($logo['ID'], 'large') ?>
            </a>
        <?php } ?>

        <nav class="header-menu" id="header-menu" aria-label="Hoofdnavigatie">
            <?php wp_nav_menu(array(
                'theme_location' => 'main-menu',
                'container' => false,
            )); ?>
        </nav>

        <div class="header-actions">
            <form class="header-search" role="search" method="get" action="<?= esc_url(home_url('/')) ?>">
                <input type="search" name="s" placeholder="Zoeken..." aria-label="Zoeken">
                <button type="submit" class="header-icon-btn header-search-btn" aria-label="Zoeken">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>

            <button type="button" class="header-icon-btn header-toggle" aria-label="Menu openen" aria-expanded="false" aria-controls="header-menu">
                <i class="fa-solid fa-bars header-toggle-open"></i>
                <i class="fa-solid fa-xmark header-toggle-close"></i>
            </button>
        </div>
    </div>
</header>
