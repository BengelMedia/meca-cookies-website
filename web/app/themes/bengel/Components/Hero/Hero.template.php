<?php
$eyebrow = get_field('eyebrow');
$buttons = get_sub_field('button');
$afbeelding_hover = get_sub_field('afbeelding_hover');

$paginaheader = !is_front_page();

?>

<section class="Hero<?= $paginaheader ? ' is-paginaheader' : '' ?><?= has_post_thumbnail() ? '' : ' is-zonder-afbeelding' ?>">
    <div class="hero-inner">
        <?php if (has_post_thumbnail()) { ?>
            <div class="hero-image">
                <?php the_post_thumbnail('full', ['class' => 'no-lazyload', 'loading' => 'eager', 'fetchpriority' => 'high']); ?>
            </div>
        <?php } ?>

        <div class="hero-copy">
            <?php if ($paginaheader) {
                Kruimelpad::display();
            } ?>

            <?php if ($eyebrow) { ?>
                <div class="hero-eyebrow"><?= $eyebrow ?></div>
            <?php } ?>

            <div class="hero-content">
                <?php the_content(); ?>
            </div>

            <?php if ($buttons) { ?>
                <div class="hero-buttons">
                    <?php foreach ($buttons as $button) {
                        $link = $button['button_link'] ?? null;
                        $tag = $link ? 'a' : 'span';
                        ?>
                        <<?= $tag ?> class="hero-button" <?php if ($link) { ?>href="<?= esc_url($link['url']) ?>" <?php if ($link['target']) { ?>target="<?= esc_attr($link['target']) ?>"<?php } ?><?php } ?>>
                            <span class="hero-button-tekst"><?= $button['button_tekst'] ?></span>
                            <?php if ($button['button_icoon']) { ?>
                                <span class="hero-button-icoon"><?= $button['button_icoon'] ?></span>
                            <?php } ?>
                        </<?= $tag ?>>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>

        <?php if ($afbeelding_hover) { ?>
            <div class="hero-hover">
                <?php foreach ($afbeelding_hover as $item) { ?>
                    <div class="hero-hover-item">
                        <?php if ($item['icoon']) { ?>
                            <span class="hero-hover-icoon"><?= $item['icoon'] ?></span>
                        <?php } ?>
                        <div>
                            <h3 class="hero-hover-titel"><?= $item['titel'] ?></h3>
                            <div class="hero-hover-content"><?= $item['content'] ?></div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</section>
