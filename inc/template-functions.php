<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package Guardian_Angel
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function guardian_angel_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'guardian_angel_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function guardian_angel_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'guardian_angel_pingback_header' );

function ga_wp_search_form( $form ) {
	$form = '<form role="search" method="get" action="' . esc_url( home_url( '/' ) ) . '">
        <div class="form-container">
            <label>
                <span class="screen-reader-text">Search for:</span>
                <input type="search" class="search-field" placeholder="Search" value="" name="s">
            </label>
            <button type="submit" class="search-submit">
            <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
				<g clip-path="url(#clip0_99_501)">
				<path d="M17.93 17.3498C19.39 15.6798 20.29 13.4898 20.29 11.0998C20.29 5.84984 16.03 1.58984 10.78 1.58984C5.53003 1.58984 1.28003 5.84984 1.28003 11.0998C1.28003 16.3498 5.54003 20.6098 10.79 20.6098C13.64 20.6098 16.2 19.3498 17.94 17.3598" stroke="#231F20" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				<path d="M25.9999 24.4096L17.9299 17.3496" stroke="#231F20" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				</g>
				<defs>
				<clipPath id="clip0_99_501">
				<rect width="26.72" height="24.82" fill="white" transform="translate(0.280029 0.589844)"/>
				</clipPath>
				</defs>
			</svg>
            </button>
        </div>
    </form>';
	return $form;
}
add_filter( 'get_search_form', 'ga_wp_search_form' );

function guardian_angel_mime_types( $mimes ) {
	$mimes['svg'] = 'image/svg+xml';
	return $mimes;
}
add_filter( 'upload_mimes', 'guardian_angel_mime_types' );
