<?php

add_filter( 'woocommerce_catalog_orderby', fn() => [
	'menu_order' => 'Standaard',
	'price'      => 'Prijs: laag naar hoog',
	'price-desc' => 'Prijs: hoog naar laag',
] );

add_filter( 'loop_shop_per_page', fn() => 24 );

add_action( 'wp', function () {
	remove_action( 'woocommerce_shop_loop_header', 'woocommerce_product_taxonomy_archive_header', 10 );
	remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );
	remove_action( 'woocommerce_archive_description', 'woocommerce_product_archive_description', 10 );
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
} );

add_action( 'woocommerce_before_main_content', function () {
	if ( is_product() ) {
		return;
	}
	echo '<section class="ShopArchief">';
}, 20 );

add_action( 'woocommerce_shop_loop_header', function () {
	ShopKop::display();
	echo '<div class="shop-inner"><div class="shop-layout">';
	ShopCategorieen::display();
	echo '<div class="shop-content">';
}, 10 );

add_action( 'woocommerce_before_shop_loop', function () {
	$aantal = (int) wc_get_loop_prop( 'total' );
	echo '<div class="shop-toolbar">';
	echo '<p class="shop-aantal">' . $aantal . ' ' . _n( 'product', 'producten', $aantal ) . '</p>';
}, 5 );

add_action( 'woocommerce_before_shop_loop', function () {
	echo '</div>';
}, 40 );

add_action( 'woocommerce_after_main_content', function () {
	if ( is_product() ) {
		return;
	}
	echo '</div>';
	ShopTip::display();
	echo '</div></div></section>';
}, 20 );
