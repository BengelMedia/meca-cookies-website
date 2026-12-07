<?php

add_action( 'wp_enqueue_scripts', function () {
	if ( is_checkout() ) {
		wp_dequeue_script( 'selectWoo' );
		wp_dequeue_style( 'select2' );
	}
}, 100 );

add_action( 'wp', function () {
	remove_action( 'woocommerce_thankyou', 'woocommerce_order_details_table', 10 );
} );

add_action( 'woocommerce_checkout_before_customer_details', function () {
	echo '<div class="afrekenen-gegevens">';
} );

add_action( 'woocommerce_checkout_after_customer_details', function () {
	$betaalmethodes = WC()->payment_gateways()->get_available_payment_gateways();
	if ( $betaalmethodes ) {
		echo '<fieldset class="afrekenen-betalen"><legend>Betalen</legend>';
		foreach ( $betaalmethodes as $betaalmethode ) {
			echo '<p class="afrekenen-betalen-methode"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>' . esc_html( $betaalmethode->get_title() ) . '</p>';
			if ( $betaalmethode->get_description() ) {
				echo '<p class="afrekenen-betalen-tekst">' . esc_html( $betaalmethode->get_description() ) . '</p>';
			}
		}
		echo '</fieldset>';
	}
	echo '</div>';
} );

add_action( 'woocommerce_checkout_before_order_review_heading', function () {
	echo '<div class="afrekenen-overzicht">';
} );

add_action( 'woocommerce_checkout_after_order_review', function () {
	echo '</div>';
} );

add_action( 'woocommerce_review_order_after_submit', function () {
	echo '<a href="' . esc_url( wc_get_cart_url() ) . '" class="afrekenen-terug"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i>Terug naar winkelmand</a>';
} );

add_filter( 'woocommerce_order_button_text', fn() => 'Bestelling plaatsen' );

add_filter( 'woocommerce_checkout_cart_item_quantity', '__return_empty_string' );

add_filter( 'woocommerce_cart_item_name', function ( string $naam, array $item ): string {
	return is_checkout() ? '<span class="afrekenen-aantal">' . $item['quantity'] . '×</span> ' . $naam : $naam;
}, 10, 2 );

add_filter( 'woocommerce_shipping_package_name', fn() => 'Bezorging' );

add_filter( 'woocommerce_cart_shipping_method_full_label', function ( string $label ): string {
	if ( ! is_checkout() ) {
		return $label;
	}
	$bezorging = get_field( 'afrekenen', 'options' )['bezorging'] ?? '';

	return $bezorging ? esc_html( $bezorging ) : $label;
} );

add_filter( 'woocommerce_shipping_may_be_available_html', fn() => '<span class="afrekenen-bezorging-melding">Vul je postcode in om te zien of we bij je bezorgen.</span>' );

add_filter( 'woocommerce_no_shipping_available_html', function (): string {
	return '<span class="afrekenen-bezorging-melding is-fout">' . esc_html( get_field( 'afrekenen', 'options' )['buiten_ede'] ?? '' ) . '</span>';
} );

add_filter( 'woocommerce_enable_order_notes_field', '__return_true' );

function meca_veld_indeling( array $velden, string $voorvoegsel = '' ): array {
	$indeling = [
		'first_name' => [ 'Voornaam', 10, 'veld-half' ],
		'last_name'  => [ 'Achternaam', 20, 'veld-half' ],
		'address_1'  => [ 'Straat en huisnummer', 50, 'veld-lg-half' ],
		'postcode'   => [ 'Postcode', 65, 'veld-half' ],
		'city'       => [ 'Plaats', 70, 'veld-half' ],
		'phone'      => [ 'Telefoonnummer', 80, 'veld-lg-half' ],
		'email'      => [ 'E-mailadres', 90, 'veld-breed' ],
		'country'    => [ 'Land', 100, 'veld-verborgen' ],
	];

	unset( $velden[ $voorvoegsel . 'company' ], $velden[ $voorvoegsel . 'address_2' ], $velden[ $voorvoegsel . 'state' ] );

	foreach ( $indeling as $veld => [ $label, $volgorde, $breedte ] ) {
		if ( isset( $velden[ $voorvoegsel . $veld ] ) ) {
			$velden[ $voorvoegsel . $veld ]['label']       = $label;
			$velden[ $voorvoegsel . $veld ]['priority']    = $volgorde;
			$velden[ $voorvoegsel . $veld ]['placeholder'] = '';
			$velden[ $voorvoegsel . $veld ]['class']       = [ $breedte ];
		}
	}

	if ( isset( $velden[ $voorvoegsel . 'phone' ] ) ) {
		$velden[ $voorvoegsel . 'phone' ]['required'] = true;
	}

	if ( isset( $velden[ $voorvoegsel . 'city' ] ) ) {
		$velden[ $voorvoegsel . 'city' ]['default'] = 'Ede';
	}

	return $velden;
}

add_filter( 'woocommerce_default_address_fields', fn( array $velden ) => meca_veld_indeling( $velden ) );
add_filter( 'woocommerce_billing_fields', fn( array $velden ) => meca_veld_indeling( $velden, 'billing_' ), 20 );

add_filter( 'woocommerce_checkout_fields', function ( array $velden ): array {
	if ( isset( $velden['order']['order_comments'] ) ) {
		$velden['order']['order_comments']['label']       = 'Opmerking';
		$velden['order']['order_comments']['placeholder'] = 'Bijv. een cadeautje? Laat het ons weten!';
	}

	return $velden;
}, 20 );

add_filter( 'woocommerce_endpoint_order-received_title', fn() => 'Bedankt voor je bestelling!' );

add_action( 'woocommerce_before_thankyou', function ( int $bestelling ) {
	$order = wc_get_order( $bestelling );
	if ( $order && ! $order->has_status( 'failed' ) ) {
		Bedankt::display( [ 'bestelling' => $order ] );
	}
} );

add_filter( 'gettext_woocommerce', function ( string $vertaling, string $tekst ): string {
	$eigen = match ( $tekst ) {
		'%s is a required field.' => '%s is verplicht.',
		'No shipping method has been selected. Please double check your address, or contact us if you need any help.' => get_field( 'afrekenen', 'options' )['buiten_ede'] ?? null,
		'Please enter a valid email address.' => 'Vul een geldig e-mailadres in.',
		'Please enter a valid phone number.' => 'Vul een geldig telefoonnummer in.',
		'There was an error processing your order. Please check for any charges in your payment method and review your <a href="%s">order history</a> before placing the order again.' => 'Er ging iets mis bij het plaatsen van je bestelling. Probeer het nog eens.',
		default => null,
	};

	return $eigen !== null && is_checkout() ? $eigen : $vertaling;
}, 10, 2 );

add_filter( 'gettext_with_context_woocommerce', function ( string $vertaling, string $tekst, string $context ): string {
	return $tekst === 'Billing %s' && $context === 'checkout-validation' ? '%s' : $vertaling;
}, 10, 3 );
