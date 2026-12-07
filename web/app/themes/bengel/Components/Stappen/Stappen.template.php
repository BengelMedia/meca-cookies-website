<?php
$anker = get_sub_field('anker');
$eyebrow = get_sub_field('eyebrow');
$titel = get_sub_field('titel');
$stappen = get_sub_field('stappen');
?>

<section class="Stappen" <?php if ($anker) { ?>id="<?= esc_attr($anker) ?>"<?php } ?>>
    <div class="stappen-inner">
        <div class="stappen-header animatie">
            <?php if ($eyebrow) { ?>
                <div class="stappen-eyebrow"><?= esc_html($eyebrow) ?></div>
            <?php } ?>

            <?php if ($titel) { ?>
                <h2 class="stappen-titel"><?= esc_html($titel) ?></h2>
            <?php } ?>
        </div>

        <?php if ($stappen) { ?>
            <ol class="stappen-lijst animatie-groep">
                <?php foreach ($stappen as $nummer => $stap) { ?>
                    <li class="stappen-stap">
                        <span class="stappen-nummer" aria-hidden="true"><?= $nummer + 1 ?></span>
                        <div>
                            <h3 class="stappen-stap-titel"><?= esc_html($stap['titel']) ?></h3>
                            <p class="stappen-stap-tekst"><?= esc_html($stap['tekst']) ?></p>
                        </div>
                    </li>
                <?php } ?>
            </ol>
        <?php } ?>
    </div>
</section>
