<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
include_once "inc/inc.php";
include_once "inc/helpers.php";
include_once "inc/formulieren.php";
include_once "inc/woocommerce/algemeen.php";
include_once "inc/woocommerce/productkaart.php";
include_once "inc/woocommerce/shop.php";
include_once "inc/woocommerce/product.php";
include_once "inc/woocommerce/winkelmand.php";
include_once "inc/woocommerce/afrekenen.php";

add_theme_support( 'title-tag' );

add_filter( 'acf/update_value/type=link', function ( $value ) {
	if ( is_array( $value ) && ! empty( $value['url'] ) ) {
		$value['url'] = meca_relatieve_url( $value['url'] );
	}

	return $value;
} );

add_filter( 'acf/update_value/type=wysiwyg', 'meca_relatieve_urls' );

add_filter( 'content_save_pre', 'meca_relatieve_urls' );

\Freekattema\Wp\ThemeSetup\Theme::init( [
	'hide_admin_posts'                 => true,
	'hide_admin_comments'              => true,
	'hide_admin_tools'                 => false,
	'remove_default_wordpress_styling' => true,
	'remove_wordpress_jquery'          => false,
	'hide_must_use_plugins'            => true,
	'hide_admin_dashboard'             => true,
	'hide_admin_bar'                   => true,
	'admin_bar_cleanup'                => true,
	'hide_admin_dashboard_widgets'     => true,
	'register_nav_menus'               => [
		'main-menu'     => 'Main Menu',
		'footer-menu'   => 'Footer Menu 1',
		'footer-menu-2' => 'Footer Menu 2',
	],
] );

function get_vite_files() {
	return [
		'inc/scripts/theme.ts',
		'inc/styling/theme.scss'
	];
}

function mytheme_add_woocommerce_support(): void
{
    add_theme_support('woocommerce');
}

add_action('after_setup_theme', 'mytheme_add_woocommerce_support');
