<?php

function meca_tel_link( string $telefoon ): string {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', $telefoon );
}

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
