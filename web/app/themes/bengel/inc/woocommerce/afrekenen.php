<?php

add_action( 'wp_enqueue_scripts', function () {
	if ( is_checkout() ) {
		wp_dequeue_script( 'selectWoo' );
		wp_dequeue_style( 'select2' );
	}
}, 100 );

add_action( 'wp', function () {
	remove_action( 'woocommerce_thankyou', 'woocommerce_order_details_table', 10 );

	$rembours = WC()->payment_gateways()->payment_gateways()['cod'] ?? null;
	if ( $rembours ) {
		remove_action( 'woocommerce_thankyou_cod', [ $rembours, 'thankyou_page' ] );
	}
} );

add_action( 'woocommerce_checkout_before_customer_details', function () {
	echo '<div class="afrekenen-gegevens">';
} );

add_action( 'woocommerce_checkout_after_customer_details', function () {
	$betaalmethodes = WC()->payment_gateways()->get_available_payment_gateways();
	if ( $betaalmethodes ) {
		echo '<fieldset class="afrekenen-betalen"><legend>' . esc_html( meca_tekst( 'afrekenen', 'betalen_titel' ) ) . '</legend>';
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
	echo '<a href="' . esc_url( wc_get_cart_url() ) . '" class="afrekenen-terug"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i>' . esc_html( meca_tekst( 'afrekenen', 'terug' ) ) . '</a>';
} );

add_filter( 'woocommerce_order_button_text', fn() => meca_tekst( 'afrekenen', 'knop' ) );

add_filter( 'woocommerce_checkout_cart_item_quantity', '__return_empty_string' );

add_filter( 'woocommerce_cart_item_name', function ( string $naam, array $item ): string {
	return is_checkout() ? '<span class="afrekenen-aantal">' . $item['quantity'] . '×</span> ' . $naam : $naam;
}, 10, 2 );

add_filter( 'woocommerce_shipping_package_name', fn() => meca_tekst( 'afrekenen', 'bezorging_titel' ) );

add_filter( 'woocommerce_cart_shipping_method_full_label', function ( string $label ): string {
	if ( ! is_checkout() ) {
		return $label;
	}
	$bezorging = get_field( 'afrekenen', 'options' )['bezorging'] ?? '';

	return $bezorging ? esc_html( $bezorging ) : $label;
} );

add_filter( 'woocommerce_shipping_may_be_available_html', fn() => '<span class="afrekenen-bezorging-melding">' . esc_html( meca_tekst( 'afrekenen', 'postcode_melding' ) ) . '</span>' );

add_filter( 'woocommerce_no_shipping_available_html', function (): string {
	return '<span class="afrekenen-bezorging-melding is-fout">' . esc_html( meca_tekst( 'afrekenen', 'buiten_ede' ) ) . '</span>';
} );

function meca_veld_indeling( array $velden, string $voorvoegsel = '' ): array {
	$indeling = [
		'first_name' => [ 10, 'veld-half' ],
		'last_name'  => [ 20, 'veld-half' ],
		'address_1'  => [ 50, 'veld-lg-half' ],
		'postcode'   => [ 65, 'veld-half' ],
		'city'       => [ 70, 'veld-half' ],
		'phone'      => [ 80, 'veld-lg-half' ],
		'email'      => [ 90, 'veld-breed' ],
		'country'    => [ 100, 'veld-verborgen' ],
	];

	unset( $velden[ $voorvoegsel . 'company' ], $velden[ $voorvoegsel . 'address_2' ], $velden[ $voorvoegsel . 'state' ] );

	foreach ( $indeling as $veld => [ $volgorde, $breedte ] ) {
		if ( isset( $velden[ $voorvoegsel . $veld ] ) ) {
			$velden[ $voorvoegsel . $veld ]['priority']    = $volgorde;
			$velden[ $voorvoegsel . $veld ]['placeholder'] = '';
			$velden[ $voorvoegsel . $veld ]['class']       = [ $breedte ];
		}
	}

	if ( isset( $velden[ $voorvoegsel . 'phone' ] ) ) {
		$velden[ $voorvoegsel . 'phone' ]['required'] = true;
	}

	if ( isset( $velden[ $voorvoegsel . 'city' ] ) ) {
		$velden[ $voorvoegsel . 'city' ]['default'] = get_option( 'woocommerce_store_city' );
	}

	return $velden;
}

add_filter( 'woocommerce_default_address_fields', fn( array $velden ) => meca_veld_indeling( $velden ) );
add_filter( 'woocommerce_billing_fields', fn( array $velden ) => meca_veld_indeling( $velden, 'billing_' ), 20 );

add_filter( 'woocommerce_checkout_fields', function ( array $velden ): array {
	if ( isset( $velden['order']['order_comments'] ) ) {
		$velden['order']['order_comments']['label']       = meca_tekst( 'afrekenen', 'opmerking_label' );
		$velden['order']['order_comments']['placeholder'] = meca_tekst( 'afrekenen', 'opmerking_placeholder' );
	}

	return $velden;
}, 20 );

add_filter( 'woocommerce_endpoint_order-received_title', fn() => meca_tekst( 'afrekenen', 'bedankt_titel' ) );

add_action( 'woocommerce_before_thankyou', function ( int $bestelling ) {
	$order = wc_get_order( $bestelling );
	if ( $order && ! $order->has_status( 'failed' ) ) {
		Bedankt::display( [ 'bestelling' => $order ] );
	}
} );

add_filter( 'gettext_woocommerce', function ( string $vertaling, string $tekst ): string {
	$veld = match ( $tekst ) {
		'%s is a required field.' => 'verplicht',
		'No shipping method has been selected. Please double check your address, or contact us if you need any help.' => 'buiten_ede',
		'Please enter a valid email address.' => 'ongeldig_email',
		'Please enter a valid phone number.' => 'ongeldig_telefoon',
		'There was an error processing your order. Please check for any charges in your payment method and review your <a href="%s">order history</a> before placing the order again.' => 'fout_bestellen',
		default => null,
	};

	return $veld && is_checkout() ? ( meca_tekst( 'afrekenen', $veld, [ '{veld}' => '%s' ] ) ?: $vertaling ) : $vertaling;
}, 10, 2 );

add_filter( 'gettext_with_context_woocommerce', function ( string $vertaling, string $tekst, string $context ): string {
	return $tekst === 'Billing %s' && $context === 'checkout-validation' ? '%s' : $vertaling;
}, 10, 3 );
