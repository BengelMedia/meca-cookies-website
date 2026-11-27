<?php
$pagina = get_field('pagina_niet_gevonden', 'options') ?: [];
$titel = $pagina['titel'] ?? '';
$tekst = $pagina['tekst'] ?? '';
$button = $pagina['button'] ?? null;
?>

<section class="PaginaNietGevonden">
    <div class="pagina-niet-gevonden-inner">
        <h1 class="pagina-niet-gevonden-code">404</h1>

        <?php if ($titel) { ?>
            <h2 class="pagina-niet-gevonden-titel"><?= esc_html($titel) ?></h2>
        <?php } ?>

        <?php if ($tekst) { ?>
            <p class="pagina-niet-gevonden-tekst"><?= esc_html($tekst) ?></p>
        <?php } ?>

        <?php if ($button) { ?>
            <a href="<?= esc_url($button['url']) ?>" class="pagina-niet-gevonden-knop" <?php if ($button['target']) { ?>target="<?= esc_attr($button['target']) ?>"<?php } ?>><?= esc_html($button['title']) ?></a>
        <?php } ?>
    </div>
</section>
