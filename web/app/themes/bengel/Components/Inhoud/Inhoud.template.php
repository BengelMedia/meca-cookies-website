<section class="Inhoud">
    <div class="inhoud-inner">
        <h1 class="inhoud-titel"><?php the_title(); ?></h1>

        <?php echo apply_filters('the_content', get_the_content()); ?>
    </div>
</section>
