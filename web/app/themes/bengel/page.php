<?php get_header() ?>

<main>
	<?php
	$layouts = get_post_meta(get_the_ID(), 'content', true) ?: [];
	if (is_cart() || is_checkout()) {
		Bestelpagina::display();
	} else {
		if (($layouts[0] ?? '') !== 'hero') {
			Kruimelpad::display();
		}

		if ($layouts) {
			ContentComponent::display();
		} else {
			Inhoud::display();
		}
	}
	?>
</main>

<?php get_footer() ?>
