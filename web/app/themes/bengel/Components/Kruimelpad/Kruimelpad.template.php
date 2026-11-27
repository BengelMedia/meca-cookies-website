<?php
if (!function_exists('woocommerce_breadcrumb')) {
    return;
}
?>

<div class="Kruimelpad">
    <div class="kruimelpad-inner">
        <?php woocommerce_breadcrumb([
            'wrap_before' => '<nav class="kruimelpad" aria-label="Kruimelpad">',
            'wrap_after' => '</nav>',
            'delimiter' => '<i class="fa-solid fa-chevron-right" aria-hidden="true"></i>',
        ]); ?>
    </div>
</div>
