<?php

function meca_box_aantal( WC_Product|int $product ): int {
	$product_id = $product instanceof WC_Product ? $product->get_id() : $product;

	return (int) get_field( 'box_aantal', $product_id );
}

/**
 * @return WC_Product[]
 */
function meca_box_smaken(): array {
	static $smaken = null;
	if ( $smaken !== null ) {
		return $smaken;
	}

	$smaken = wc_get_products( [
		'category' => [ get_field( 'box', 'options' )['categorie']->slug ?? '' ],
		'status'   => 'publish',
		'limit'    => - 1,
		'orderby'  => 'menu_order',
		'order'    => 'ASC',
	] );

	$smaken = array_values( array_filter( $smaken, fn( WC_Product $smaak ) => $smaak->is_in_stock() ) );

	return $smaken;
}

/**
 * @return array<int, int> product id => aantal
 */
function meca_box_keuze_uit_verzoek(): array {
	$invoer = $_POST['box_smaken'] ?? [];
	if ( ! $invoer || ! is_array( $invoer ) ) {
		return [];
	}

	$toegestaan = array_map( fn( WC_Product $smaak ) => $smaak->get_id(), meca_box_smaken() );
	$keuze      = [];
	foreach ( $invoer as $product_id => $aantal ) {
		$product_id = absint( $product_id );
		$aantal     = absint( $aantal );
		if ( $aantal > 0 && in_array( $product_id, $toegestaan, true ) ) {
			$keuze[ $product_id ] = $aantal;
		}
	}

	return $keuze;
}

function meca_box_keuze_regels( array $keuze ): array {
	$regels = [];
	foreach ( $keuze as $product_id => $aantal ) {
		$smaak = wc_get_product( $product_id );
		if ( $smaak ) {
			$regels[] = $aantal . '× ' . $smaak->get_name();
		}
	}

	return $regels;
}

add_action( 'woocommerce_before_add_to_cart_button', function () {
	global $product;
	if ( meca_box_aantal( $product ) ) {
		BoxSamenstellen::display( [ 'product' => $product ] );
	}
}, 5 );

add_filter( 'woocommerce_add_to_cart_validation', function ( bool $geldig, int $product_id ): bool {
	$aantal = meca_box_aantal( $product_id );
	if ( ! $geldig || ! $aantal ) {
		return $geldig;
	}

	$gekozen = array_sum( meca_box_keuze_uit_verzoek() );
	if ( $gekozen !== $aantal ) {
		wc_add_notice( meca_tekst( 'box', 'fout', [ '{aantal}' => $aantal, '{gekozen}' => $gekozen ] ), 'error' );

		return false;
	}

	return true;
}, 10, 2 );

add_filter( 'woocommerce_add_cart_item_data', function ( array $data, int $product_id ): array {
	if ( meca_box_aantal( $product_id ) ) {
		$data['box_smaken'] = meca_box_keuze_uit_verzoek();
	}

	return $data;
}, 10, 2 );

add_filter( 'woocommerce_get_item_data', function ( array $gegevens, array $item ): array {
	if ( ! empty( $item['box_smaken'] ) ) {
		$regels     = meca_box_keuze_regels( $item['box_smaken'] );
		$gegevens[] = [
			'key'     => meca_tekst( 'box', 'smaken' ),
			'value'   => implode( ', ', $regels ),
			'display' => esc_html( implode( "\n", $regels ) ),
		];
	}

	return $gegevens;
}, 10, 2 );

add_action( 'woocommerce_checkout_create_order_line_item', function ( WC_Order_Item_Product $regel, string $sleutel, array $item ) {
	if ( ! empty( $item['box_smaken'] ) ) {
		$regel->add_meta_data( meca_tekst( 'box', 'smaken' ), implode( ', ', meca_box_keuze_regels( $item['box_smaken'] ) ) );
		$regel->add_meta_data( '_box_smaken', $item['box_smaken'] );
	}
}, 10, 3 );

add_filter( 'woocommerce_order_again_cart_item_data', function ( array $data, WC_Order_Item_Product $regel ): array {
	$keuze = $regel->get_meta( '_box_smaken' );
	if ( is_array( $keuze ) && $keuze ) {
		$data['box_smaken'] = $keuze;
	}

	return $data;
}, 10, 2 );

add_action( 'woocommerce_update_product', function ( int $product_id ): void {
	$hoeveelheid = get_field( 'box_variatie', $product_id );
	if ( ! $hoeveelheid instanceof WP_Term ) {
		return;
	}

	$box       = wc_get_product( $product_id );
	$variaties = get_posts( [
		'post_type'   => 'product_variation',
		'post_status' => 'any',
		'numberposts' => - 1,
		'fields'      => 'ids',
		'meta_key'    => 'attribute_' . $hoeveelheid->taxonomy,
		'meta_value'  => $hoeveelheid->slug,
	] );

	foreach ( $variaties as $variatie_id ) {
		$variatie = wc_get_product( $variatie_id );
		$variatie->set_regular_price( $box->get_regular_price() );
		$variatie->set_sale_price( $box->get_sale_price() );
		$variatie->save();
	}
} );
