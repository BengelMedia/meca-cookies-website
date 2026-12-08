<?php

add_action( 'wp', function () {
	remove_action( 'woocommerce_cart_is_empty', 'wc_empty_cart_message', 10 );
	remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );
} );

add_action( 'woocommerce_before_cart', function () {
	echo '<div class="winkelmand-pagina">';
}, 20 );

add_action( 'woocommerce_after_cart', function () {
	echo '</div>';
}, 5 );

add_action( 'woocommerce_cart_is_empty', function () {
	WinkelmandLeeg::display();
} );

add_filter( 'woocommerce_cart_item_class', function ( string $klasse, array $item ): string {
	return $klasse . meca_kleur_klasse( $item['product_id'] );
}, 10, 2 );

add_filter( 'woocommerce_cart_item_remove_link', function ( string $link ): string {
	return preg_replace( '/>\s*&times;\s*</', '><i class="fa-solid fa-xmark" aria-hidden="true"></i><span>' . esc_html( meca_tekst( 'winkelmand', 'verwijder' ) ) . '</span><', $link );
} );

add_filter( 'woocommerce_cart_ready_to_calc_shipping', fn( $klaar ) => is_cart() ? false : $klaar );

add_action( 'woocommerce_cart_totals_before_order_total', function () {
	$winkelmand = get_field( 'winkelmand', 'options' );
	if ( ! empty( $winkelmand['bezorging_label'] ) ) {
		echo '<tr class="winkelmand-bezorging"><th>' . esc_html( $winkelmand['bezorging_label'] ) . '</th><td>' . esc_html( $winkelmand['bezorging_prijs'] ) . '</td></tr>';
	}
} );

add_action( 'woocommerce_after_cart_table', function () {
	$notitie = get_field( 'winkelmand', 'options' )['notitie'] ?? '';
	if ( $notitie ) {
		echo '<p class="winkelmand-notitie"><i class="fa-solid fa-truck" aria-hidden="true"></i>' . esc_html( $notitie ) . '</p>';
	}
} );

add_action( 'woocommerce_after_cart_totals', function () {
	$betalen = get_field( 'winkelmand', 'options' )['betalen'] ?? '';
	if ( $betalen ) {
		echo '<p class="winkelmand-betalen">' . esc_html( $betalen ) . '</p>';
	}
} );

add_filter( 'woocommerce_cart_totals_order_total_html', function ( string $html ): string {
	return wc_price( WC()->cart->get_total( 'edit' ) );
} );

add_filter( 'gettext_woocommerce', function ( string $vertaling, string $tekst ): string {
	$veld = match ( $tekst ) {
		'Cart totals' => 'overzicht_titel',
		'Proceed to checkout' => 'knop_afrekenen',
		'Update cart' => 'bijwerken',
		'Remove this item' => 'verwijder_label',
		'Remove %s from cart' => 'verwijder_product',
		'Cart updated.' => 'bijgewerkt',
		'%s removed.' => 'verwijderd',
		'Undo?' => 'ongedaan',
		default => null,
	};

	return $veld && is_cart() ? ( meca_tekst( 'winkelmand', $veld, [ '{product}' => '%s' ] ) ?: $vertaling ) : $vertaling;
}, 10, 2 );
