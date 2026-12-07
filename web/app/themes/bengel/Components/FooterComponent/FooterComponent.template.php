<?php
$naam = get_bloginfo('name');
$footer_tekst = get_field('footer_tekst', 'options');
$footer_copyright = get_field('footer_copyright', 'options');
$footer_slogan = get_field('footer_slogan', 'options');
$contact_titel = get_field('contact_titel', 'options');
$contact_footer = get_field('contact_footer', 'options');
$privacy_url = get_privacy_policy_url();
$maker_tekst = get_field('footer_maker_tekst', 'options');
$maker_logo = get_field('footer_maker_logo', 'options');
$maker_link = get_field('footer_maker_link', 'options');
$footer_menus = [
    'footer-menu' => get_field('footer_titel_menu', 'options'),
    'footer-menu-2' => get_field('footer_titel_menu_2', 'options'),
];
$naam_delen = explode(' ', $naam, 2);
?>

<footer class="FooterComponent" id="contact">
    <div class="footer-inner">
        <div class="footer-columns">
            <div class="footer-brand">
                <a href="<?= esc_url(home_url('/')) ?>" class="footer-naam">
                    <?= esc_html($naam_delen[0]) ?><?php if (isset($naam_delen[1])) { ?> <span><?= esc_html($naam_delen[1]) ?></span><?php } ?>
                </a>

                <?php if ($footer_tekst) { ?>
                    <p class="footer-tekst"><?= nl2br(esc_html($footer_tekst)) ?></p>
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
                        <h3 class="footer-titel"><?= esc_html($contact_titel) ?></h3>
                    <?php } ?>

                    <ul class="footer-contact-list">
                        <?php foreach ($contact_footer as $contact) {
                            $tekst = $contact['titel'];
                            if (is_email($tekst)) {
                                $tekst = '<a href="mailto:' . esc_attr($tekst) . '">' . esc_html($tekst) . '</a>';
                            } else {
                                $tekst = nl2br(esc_html($tekst));
                            } ?>
                            <li class="footer-contact-item">
                                <?php if ($contact['icoon']) { ?>
                                    <span class="footer-contact-icoon" aria-hidden="true"><?= $contact['icoon'] ?></span>
                                <?php } ?>
                                <span><?= $tekst ?></span>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>
        </div>

        <div class="footer-bottom">
            <span class="footer-copyright">© <?= date('Y') ?> <?= esc_html($footer_copyright) ?></span>

            <?php if ($privacy_url) { ?>
                <a href="<?= esc_url($privacy_url) ?>" class="footer-privacy"><?= esc_html(get_the_title((int) get_option('wp_page_for_privacy_policy'))) ?></a>
            <?php } ?>

            <?php if ($footer_slogan) { ?>
                <span class="footer-slogan"><?= esc_html($footer_slogan) ?></span>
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
