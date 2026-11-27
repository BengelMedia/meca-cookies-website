<?php
/**
 * Plugin Name: Verberg deprecated-meldingen
 */

if ( defined( 'WP_ENV' ) && WP_ENV === 'development' ) {
	error_reporting( E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED );

	add_filter( 'deprecated_function_trigger_error', '__return_false' );
	add_filter( 'deprecated_argument_trigger_error', '__return_false' );
	add_filter( 'deprecated_hook_trigger_error', '__return_false' );
	add_filter( 'deprecated_file_trigger_error', '__return_false' );

	add_filter( 'doing_it_wrong_trigger_error', function ( bool $trigger, string $functie ): bool {
		return $functie === '_load_textdomain_just_in_time' ? false : $trigger;
	}, 10, 2 );
}
