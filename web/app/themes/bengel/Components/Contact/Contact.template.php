<?php
$eyebrow = get_sub_field('eyebrow');
$titel = get_sub_field('titel');
$tekst = get_sub_field('tekst');
$formulier = get_sub_field('formulier');
?>

<section class="Contact">
    <div class="contact-inner">
        <div class="contact-tekst animatie">
            <?php if ($eyebrow) { ?>
                <div class="contact-eyebrow"><?= esc_html($eyebrow) ?></div>
            <?php } ?>

            <?php if ($titel) { ?>
                <h1 class="contact-titel"><?= esc_html($titel) ?></h1>
            <?php } ?>

            <?php if ($tekst) { ?>
                <div class="contact-content"><?= $tekst ?></div>
            <?php } ?>
        </div>

        <?php if ($formulier) { ?>
            <div class="contact-formulier animatie">
                <?php gravity_form($formulier, false, false, false, null, true); ?>
            </div>
        <?php } ?>
    </div>
</section>
