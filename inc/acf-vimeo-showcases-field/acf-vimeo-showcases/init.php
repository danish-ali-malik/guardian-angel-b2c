<?php
/**
 * Registration logic for the new ACF field type.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'ga_include_acf_field_vimeo_showcases' );
/**
 * Registers the ACF field type.
 */
function ga_include_acf_field_vimeo_showcases() {
	if ( ! function_exists( 'acf_register_field_type' ) ) {
		return;
	}

	require_once __DIR__ . '/class-ga-acf-field-vimeo-showcases.php';

	acf_register_field_type( 'ga_acf_field_vimeo_showcases' );
}
