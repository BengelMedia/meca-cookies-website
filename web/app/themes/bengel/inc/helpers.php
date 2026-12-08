<?php

function meca_relatieve_url( string $url ): string {
	$home = untrailingslashit( home_url() );

	return str_starts_with( $url, $home ) ? ( substr( $url, strlen( $home ) ) ?: '/' ) : $url;
}

function meca_relatieve_urls( $tekst ) {
	if ( ! is_string( $tekst ) ) {
		return $tekst;
	}

	$home = untrailingslashit( home_url() );

	return str_replace( [ '="' . $home . '/', "='" . $home . '/', '="' . $home . '"' ], [ '="/', "='/", '="/"' ], $tekst );
}

function meca_tekst( string $groep, string $veld, array $waarden = [] ): string {
	static $groepen = [];
	if ( empty( $groepen[ $groep ] ) ) {
		$groepen[ $groep ] = get_field( $groep, 'options' ) ?: [];
	}

	return strtr( (string) ( $groepen[ $groep ][ $veld ] ?? '' ), $waarden );
}

function meca_kleur_klasse( int $product_id ): string {
	$kleur = get_field( 'kleur', $product_id );

	return $kleur ? ' is-' . esc_attr( $kleur ) : '';
}

function meca_link( array $link, string $klasse ): string {
	$doel = $link['target'] ? ' target="' . esc_attr( $link['target'] ) . '" rel="noopener"' : '';

	return '<a href="' . esc_url( $link['url'] ) . '" class="' . esc_attr( $klasse ) . '"' . $doel . '>' . esc_html( $link['title'] ) . '</a>';
}

function meca_winkelmand_aantal( int $aantal ): string {
	$label = '<span class="sr-only">' . esc_html( meca_tekst( 'schermlezer', $aantal === 1 ? 'winkelmand_een' : 'winkelmand', [ '{aantal}' => $aantal ] ) ) . '</span>';
	$badge = $aantal ? '<span class="header-winkelmand-aantal" aria-hidden="true">' . $aantal . '</span>' : '';

	return '<span class="header-winkelmand-label">' . $label . $badge . '</span>';
}

add_filter( 'nav_menu_css_class', function ( array $classes, $item ): array {
	if ( str_contains( $item->url, '#' ) ) {
		$classes = array_diff( $classes, [ 'current-menu-item', 'current_page_item' ] );
	}

	return $classes;
}, 10, 2 );
