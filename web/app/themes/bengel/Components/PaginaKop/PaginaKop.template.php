<?php
$eyebrow = get_field('eyebrow');
?>

<div class="PaginaKop animatie">
    <?php if ($eyebrow) { ?>
        <div class="paginakop-eyebrow"><?= $eyebrow ?></div>
    <?php } ?>

    <h1 class="paginakop-titel"><?php the_title(); ?></h1>

    <div class="paginakop-inleiding">
        <?php the_content(); ?>
    </div>

    <?php if (has_post_thumbnail()) { ?>
        <div class="paginakop-afbeelding">
            <?php the_post_thumbnail('full'); ?>
        </div>
    <?php } ?>
</div>
