<?php
$anker = get_sub_field('anker');
$afbeelding = get_sub_field('afbeelding');
$eyebrow = get_sub_field('eyebrow');
$titel = get_sub_field('titel');
$tekst = get_sub_field('tekst');
$quote = get_sub_field('quote');
$quote_auteur = get_sub_field('quote_auteur');
?>

<section class="TekstAfbeelding" <?php if ($anker) { ?>id="<?= esc_attr($anker) ?>"<?php } ?>>
    <div class="tekst-afbeelding-inner">
        <?php if ($afbeelding) { ?>
            <div class="tekst-afbeelding-visual animatie">
                <?= wp_get_attachment_image($afbeelding['ID'], 'large', false, ['class' => 'tekst-afbeelding-foto']) ?>
            </div>
        <?php } ?>

        <div class="tekst-afbeelding-tekst animatie">
            <?php if ($eyebrow) { ?>
                <div class="tekst-afbeelding-eyebrow"><?= esc_html($eyebrow) ?></div>
            <?php } ?>

            <?php if ($titel) { ?>
                <h2 class="tekst-afbeelding-titel"><?= esc_html($titel) ?></h2>
            <?php } ?>

            <?php if ($tekst) { ?>
                <div class="tekst-afbeelding-content"><?= $tekst ?></div>
            <?php } ?>

            <?php if ($quote) { ?>
                <figure class="tekst-afbeelding-quote">
                    <blockquote>“<?= esc_html($quote) ?>”</blockquote>
                    <?php if ($quote_auteur) { ?>
                        <figcaption>– <?= esc_html($quote_auteur) ?></figcaption>
                    <?php } ?>
                </figure>
            <?php } ?>
        </div>
    </div>
</section>
