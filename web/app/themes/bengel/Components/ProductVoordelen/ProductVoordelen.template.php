<?php
$voordelen = get_field('productpagina', 'options')['voordelen'] ?? [];

if (!$voordelen) {
    return;
}
?>

<ul class="ProductVoordelen">
    <?php foreach ($voordelen as $voordeel) { ?>
        <li class="productvoordelen-item">
            <i class="fa-solid fa-check" aria-hidden="true"></i>
            <?= esc_html($voordeel['tekst']) ?>
        </li>
    <?php } ?>
</ul>
