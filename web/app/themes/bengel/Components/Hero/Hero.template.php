<?php
$eyebrow = get_field('eyebrow');
$buttons = get_sub_field('button');
$kenmerken = get_sub_field('kenmerken');
$sticker = get_sub_field('sticker');
$prijslabel = get_sub_field('prijslabel');
?>

<section class="Hero">
    <div class="hero-inner">
        <div class="hero-copy">
            <?php if ($eyebrow) { ?>
                <div class="hero-eyebrow"><?= $eyebrow ?></div>
            <?php } ?>

            <div class="hero-content">
                <?php the_content(); ?>
            </div>
        </div>

        <?php if (has_post_thumbnail()) { ?>
            <div class="hero-visual">
                <div class="hero-image">
                    <?php the_post_thumbnail('large', ['class' => 'no-lazyload', 'loading' => 'eager', 'fetchpriority' => 'high']); ?>

                    <?php if ($sticker) { ?>
                        <div class="hero-sticker"><?= str_replace('|', '<br>', esc_html($sticker)) ?></div>
                    <?php } ?>

                    <?php if ($prijslabel) { ?>
                        <div class="hero-prijslabel"><?= esc_html($prijslabel) ?></div>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>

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

        <?php if ($kenmerken) { ?>
            <ul class="hero-kenmerken">
                <?php foreach ($kenmerken as $kenmerk) { ?>
                    <li class="hero-kenmerk">
                        <span class="hero-kenmerk-icoon"><?= $kenmerk['icoon'] ?></span>
                        <?= $kenmerk['tekst'] ?>
                    </li>
                <?php } ?>
            </ul>
        <?php } ?>
    </div>
</section>
