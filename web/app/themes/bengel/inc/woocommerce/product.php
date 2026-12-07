<?php

add_action( 'wp', function () {
	remove_action( 'woocommerce_before_single_product', 'woocommerce_output_all_notices', 10 );

	remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
	remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );

	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );

	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
} );

add_action( 'woocommerce_before_main_content', function () {
	if ( ! is_product() ) {
		return;
	}
	echo '<section class="ProductDetail"><div class="product-detail-inner">';
	Kruimelpad::display();
}, 20 );

add_action( 'woocommerce_after_main_content', function () {
	if ( ! is_product() ) {
		return;
	}
	echo '</div></section>';
}, 20 );

add_action( 'woocommerce_before_single_product_summary', function () {
	echo '<div class="product-detail-top">';
}, 5 );

add_action( 'woocommerce_before_single_product_summary', function () {
	ProductGalerij::display();
}, 20 );

add_action( 'woocommerce_after_single_product_summary', function () {
	echo '</div>';
}, 5 );

add_action( 'woocommerce_single_product_summary', function () {
	global $product;
	$categorieen = wc_get_product_terms( $product->get_id(), 'product_cat', [ 'fields' => 'names' ] );
	if ( $categorieen ) {
		echo '<span class="product-detail-categorie">' . esc_html( $categorieen[0] ) . '</span>';
	}
}, 4 );

add_action( 'woocommerce_single_product_summary', function () {
	global $product;
	if ( ! $product instanceof WC_Product_Variable ) {
		woocommerce_template_single_price();
	}
}, 25 );

add_action( 'woocommerce_single_product_summary', 'woocommerce_output_all_notices', 31 );

add_action( 'woocommerce_single_product_summary', function () {
	ProductVoordelen::display();
}, 35 );

add_action( 'woocommerce_after_single_product_summary', function () {
	ProductOokLekker::display();
}, 20 );

add_filter( 'woocommerce_product_tabs', function () {
	global $product;

	$tabs = [
		'beschrijving' => [ meca_tekst( 'productpagina', 'tab_beschrijving' ), 10, $product->get_description() ],
		'ingredienten' => [ meca_tekst( 'productpagina', 'tab_ingredienten' ), 20, get_field( 'ingredienten', $product->get_id() ) || get_field( 'allergenen', $product->get_id() ) ],
		'bezorging'    => [ meca_tekst( 'productpagina', 'tab_bezorging' ), 30, meca_tekst( 'productpagina', 'bezorging' ) ],
	];

	$product_tabs = [];
	foreach ( $tabs as $key => [ $titel, $volgorde, $tonen ] ) {
		if ( $tonen ) {
			$product_tabs[ $key ] = [
				'title'    => $titel,
				'priority' => $volgorde,
				'callback' => fn() => ProductTab::display( [ 'tab' => $key ] ),
			];
		}
	}

	return $product_tabs;
}, 98 );

add_action( 'woocommerce_before_quantity_input_field', function () {
	if ( is_product() || is_cart() ) {
		echo '<button type="button" class="aantal-knop aantal-min" aria-label="' . esc_attr( meca_tekst( 'productpagina', 'minder' ) ) . '"><i class="fa-solid fa-minus" aria-hidden="true"></i></button>';
	}
} );

add_action( 'woocommerce_after_quantity_input_field', function () {
	if ( is_product() || is_cart() ) {
		echo '<button type="button" class="aantal-knop aantal-plus" aria-label="' . esc_attr( meca_tekst( 'productpagina', 'meer' ) ) . '"><i class="fa-solid fa-plus" aria-hidden="true"></i></button>';
	}
} );

add_filter( 'woocommerce_product_single_add_to_cart_text', fn() => meca_tekst( 'productpagina', 'knop' ) );

add_action( 'woocommerce_before_add_to_cart_button', function () {
	global $product;
	$prijs = $product instanceof WC_Product_Variable ? $product->get_variation_price( 'min', true ) : wc_get_price_to_display( $product );
	printf(
		'<span class="product-detail-prijs-data" data-prijs="%s" data-mobiel="%s" data-valuta="%s" data-decimalen="%d" data-scheiding="%s" data-duizendtal="%s" data-formaat="%s" hidden></span>',
		esc_attr( $prijs ),
		esc_attr( meca_tekst( 'productpagina', 'knop_mobiel' ) ),
		esc_attr( html_entity_decode( get_woocommerce_currency_symbol() ) ),
		wc_get_price_decimals(),
		esc_attr( wc_get_price_decimal_separator() ),
		esc_attr( wc_get_price_thousand_separator() ),
		esc_attr( str_replace( '&nbsp;', ' ', get_woocommerce_price_format() ) )
	);
} );

add_filter( 'wc_add_to_cart_message_html', function (): string {
	return esc_html( meca_tekst( 'productpagina', 'toegevoegd' ) ) . ' <a href="' . esc_url( wc_get_cart_url() ) . '">' . esc_html( meca_tekst( 'productpagina', 'toegevoegd_link' ) ) . '</a>';
} );

add_filter( 'woocommerce_dropdown_variation_attribute_options_html', function ( string $html, array $args ): string {
	$attribuut = $args['attribute'];
	$opties    = $args['options'];
	$product   = $args['product'];
	$gekozen   = (string) $args['selected'];

	if ( ! $opties || ! $product instanceof WC_Product_Variable ) {
		return $html;
	}

	static $variaties = [];
	$variaties[ $product->get_id() ] ??= $product->get_available_variations( 'objects' );

	$prijzen = [];
	foreach ( $variaties[ $product->get_id() ] as $variatie ) {
		$waarde = $variatie->get_attributes()[ sanitize_title( $attribuut ) ] ?? '';
		if ( $waarde !== '' ) {
			$prijzen[ $waarde ] = wc_get_price_to_display( $variatie );
		}
	}

	$knoppen = [];
	if ( taxonomy_exists( $attribuut ) ) {
		foreach ( wc_get_product_terms( $product->get_id(), $attribuut, [ 'fields' => 'all' ] ) as $term ) {
			if ( in_array( $term->slug, $opties, true ) ) {
				$knoppen[ $term->slug ] = [ $term->name, (int) get_term_meta( $term->term_id, 'aantal', true ) ];
			}
		}
	} else {
		foreach ( $opties as $optie ) {
			$knoppen[ $optie ] = [ $optie, 0 ];
		}
	}

	$titel_id = 'variatie-titel-' . sanitize_title( $attribuut );
	$uitvoer  = '<p class="variatie-titel" id="' . esc_attr( $titel_id ) . '">' . esc_html( meca_tekst( 'productpagina', 'variatie_titel' ) ) . ' ' . esc_html( strtolower( wc_attribute_label( $attribuut, $product ) ) ) . '</p>';
	$uitvoer .= '<div class="variatie-knoppen" role="radiogroup" aria-labelledby="' . esc_attr( $titel_id ) . '">';
	foreach ( $knoppen as $waarde => [ $naam, $aantal ] ) {
		$actief = $waarde === $gekozen;
		$prijs  = $prijzen[ $waarde ] ?? null;
		$notitie = $aantal > 1 && $prijs ? wc_price( $prijs / $aantal ) . ' ' . esc_html( meca_tekst( 'productpagina', 'per_stuk' ) ) : esc_html( meca_tekst( 'productpagina', 'los' ) );

		$uitvoer .= '<button type="button" class="variatie-knop' . ( $actief ? ' is-actief' : '' ) . '" role="radio" aria-checked="' . ( $actief ? 'true' : 'false' ) . '" data-waarde="' . esc_attr( $waarde ) . '">';
		$uitvoer .= '<span class="variatie-knop-naam">' . esc_html( $naam ) . '</span>';
		if ( $prijs !== null ) {
			$uitvoer .= '<span class="variatie-knop-prijs">' . wc_price( $prijs ) . '</span>';
		}
		$uitvoer .= '<span class="variatie-knop-notitie">' . $notitie . '</span>';
		$uitvoer .= '</button>';
	}
	$uitvoer .= '</div>';

	return '<div class="variatie-keuze">' . $html . $uitvoer . '</div>';
}, 10, 2 );

add_filter( 'woocommerce_reset_variations_link', '__return_empty_string' );

add_action( 'woocommerce_after_single_product', function () {
	global $product;
	ProductBalk::display( [ 'product' => $product ] );
} );
