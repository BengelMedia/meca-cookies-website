<?php
$titel = get_sub_field('titel');
$tekst = get_sub_field('tekst');
$socials = get_field('footer_socials', 'options');
?>

<section class="VolgOns">
    <div class="volg-ons-inner">
        <div class="volg-ons-blok animatie">
            <div class="volg-ons-tekst">
                <?php if ($titel) { ?>
                    <h2 class="volg-ons-titel"><?= esc_html($titel) ?></h2>
                <?php } ?>

                <?php if ($tekst) { ?>
                    <p><?= esc_html($tekst) ?></p>
                <?php } ?>
            </div>

            <?php if ($socials) { ?>
                <ul class="volg-ons-socials">
                    <?php foreach ($socials as $social) { ?>
                        <li>
                            <a href="<?= esc_url($social['link']) ?>" class="volg-ons-social" target="_blank" rel="noopener" aria-label="<?= esc_attr(get_bloginfo('name') . ' op ' . $social['platform']['label']) ?>">
                                <i class="fa-brands fa-<?= esc_attr($social['platform']['value']) ?>" aria-hidden="true"></i>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            <?php } ?>
        </div>
    </div>
</section>
