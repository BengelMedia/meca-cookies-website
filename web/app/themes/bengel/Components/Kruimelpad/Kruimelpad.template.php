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
            'delimiter' => '<span aria-hidden="true">/</span>',
        ]); ?>
    </div>
</div>
