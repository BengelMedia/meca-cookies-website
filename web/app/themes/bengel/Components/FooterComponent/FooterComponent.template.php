<?php
$logo = get_field('logo', 'options');
$footer_tekst = get_field('footer_tekst', 'options');
$footer_copyright = get_field('footer_copyright', 'options');
$footer_socials = get_field('footer_socials', 'options');
$contact_titel = get_field('contact_titel', 'options');
$contact_footer = get_field('contact_footer', 'options');
$privacy_url = get_privacy_policy_url();
$maker_tekst = get_field('footer_maker_tekst', 'options');
$maker_logo = get_field('footer_maker_logo', 'options');
$maker_link = get_field('footer_maker_link', 'options');
$footer_menus = [
    'footer-menu' => get_field('footer_titel_menu', 'options'),
];
?>

<footer class="FooterComponent">
    <div class="footer-inner">
        <div class="footer-columns">
            <div class="footer-brand">
                <?php if ($logo) { ?>
                    <a href="<?= esc_url(home_url('/')) ?>" class="footer-logo" aria-label="<?= esc_attr(get_bloginfo('name')) ?>">
                        <?= wp_get_attachment_image($logo['ID'], 'medium') ?>
                    </a>
                <?php } ?>

                <?php if ($footer_tekst) { ?>
                    <p class="footer-tekst"><?= nl2br($footer_tekst) ?></p>
                <?php } ?>

                <?php if ($footer_socials) { ?>
                    <ul class="footer-socials">
                        <?php foreach ($footer_socials as $social) { ?>
                            <li>
                                <a href="<?= esc_url($social['link']) ?>" class="footer-social" target="_blank" rel="noopener" aria-label="<?= esc_attr($social['platform']['label']) ?>">
                                    <i class="fa-brands fa-<?= esc_attr($social['platform']['value']) ?>" aria-hidden="true"></i>
                                </a>
                            </li>
                        <?php } ?>
                    </ul>
                <?php } ?>
            </div>

            <?php foreach ($footer_menus as $location => $menu_titel) { ?>
                <?php if (has_nav_menu($location)) { ?>
                    <div class="footer-menu">
                        <?php if ($menu_titel) { ?>
                            <h3 class="footer-titel"><?= esc_html($menu_titel) ?></h3>
                        <?php } ?>
                        <?php wp_nav_menu(array(
                            'theme_location' => $location,
                            'container' => false,
                        )); ?>
                    </div>
                <?php } ?>
            <?php } ?>

            <?php if ($contact_footer) { ?>
                <div class="footer-contact">
                    <?php if ($contact_titel) { ?>
                        <h3 class="footer-titel"><?= $contact_titel ?></h3>
                    <?php } ?>

                    <ul class="footer-contact-list">
                        <?php foreach ($contact_footer as $contact) { ?>
                            <li class="footer-contact-item">
                                <?php if ($contact['icoon']) { ?>
                                    <span class="footer-contact-icoon"><?= $contact['icoon'] ?></span>
                                <?php } ?>
                                <span><?= nl2br($contact['titel']) ?></span>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>
        </div>

        <div class="footer-bottom">
            <span class="footer-copyright">© <?= date('Y') ?> <?= $footer_copyright ?></span>

            <?php if ($privacy_url) { ?>
                <a href="<?= esc_url($privacy_url) ?>" class="footer-privacy">Privacy</a>
            <?php } ?>

            <?php if ($maker_logo) { ?>
                <?php if ($maker_link) { ?>
                    <a href="<?= esc_url($maker_link['url']) ?>" class="footer-maker" <?php if ($maker_link['target']) { ?>target="<?= esc_attr($maker_link['target']) ?>" rel="noopener"<?php } ?>>
                <?php } else { ?>
                    <div class="footer-maker">
                <?php } ?>
                    <?php if ($maker_tekst) { ?>
                        <span><?= esc_html($maker_tekst) ?></span>
                    <?php } ?>
                    <?= wp_get_attachment_image($maker_logo['ID'], 'full', false, ['class' => 'footer-maker-logo']) ?>
                <?= $maker_link ? '</a>' : '</div>' ?>
            <?php } ?>
        </div>
    </div>
</footer>
