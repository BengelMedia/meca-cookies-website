<?php
$klaar = is_wc_endpoint_url('order-received');
$huidig = is_cart() ? 0 : ($klaar ? 2 : 1);
$stappen = [meca_tekst('winkelmand', 'stap_winkelmand'), meca_tekst('winkelmand', 'stap_gegevens'), meca_tekst('winkelmand', 'stap_klaar')];
?>

<section class="Bestelpagina">
    <div class="bestelpagina-inner">
        <div class="bestelpagina-balk">
            <ol class="bestelpagina-stappen" aria-label="<?= esc_attr(meca_tekst('schermlezer', 'bestelstappen')) ?>">
                <?php foreach ($stappen as $index => $stap) { ?>
                    <li class="bestelpagina-stap<?= $index === $huidig ? ' is-actief' : ($index < $huidig ? ' is-klaar' : '') ?>" <?php if ($index === $huidig) { ?>aria-current="step"<?php } ?>>
                        <span class="bestelpagina-stap-nummer" aria-hidden="true"><?= $index + 1 ?></span>
                        <?= esc_html($stap) ?>
                    </li>
                <?php } ?>
            </ol>

            <?php if (!$klaar) { ?>
                <a href="<?= esc_url(wc_get_page_permalink('shop')) ?>" class="bestelpagina-terug">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                    <?= esc_html(meca_tekst('winkelmand', 'verder_winkelen')) ?>
                </a>
            <?php } ?>
        </div>

        <?php if (!$klaar) { ?>
            <h1 class="bestelpagina-titel"><?php the_title(); ?></h1>
        <?php } ?>

        <?php echo apply_filters('the_content', get_the_content()); ?>
    </div>
</section>
