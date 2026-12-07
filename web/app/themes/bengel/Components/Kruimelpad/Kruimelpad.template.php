<div class="Kruimelpad">
    <div class="kruimelpad-inner">
        <?php woocommerce_breadcrumb([
            'wrap_before' => '<nav class="kruimelpad" aria-label="' . esc_attr(meca_tekst('schermlezer', 'kruimelpad')) . '">',
            'wrap_after' => '</nav>',
            'delimiter' => '<span aria-hidden="true">/</span>',
        ]); ?>
    </div>
</div>
