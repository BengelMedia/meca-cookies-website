<?php

add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

add_action( 'wp', function () {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
} );

add_action( 'woocommerce_before_main_content', function () {
	echo '<main>';
}, 10 );

add_action( 'woocommerce_after_main_content', function () {
	echo '</main>';
}, 50 );

add_filter( 'woocommerce_breadcrumb_defaults', function ( array $args ) {
	$home = get_option( 'page_on_front' );
	if ( $home ) {
		$args['home'] = get_the_title( $home );
	}

	return $args;
} );

add_filter( 'woocommerce_add_to_cart_fragments', function ( array $fragments ): array {
	$fragments['.header-winkelmand-label'] = meca_winkelmand_aantal( WC()->cart->get_cart_contents_count() );

	return $fragments;
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_script( 'wc-cart-fragments' );
} );

add_action( 'template_redirect', function () {
	if ( is_account_page() ) {
		wp_safe_redirect( wc_get_page_permalink( 'shop' ) );
		exit;
	}
} );

remove_filter( 'lostpassword_url', 'wc_lostpassword_url', 10 );
