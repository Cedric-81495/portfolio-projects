<?php
/**
 * Brand M3dia child theme functions.
 *
 * @package HelloElementorChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Prevent direct access to this file.
}

define( 'BM3_CHILD_VERSION', '1.0.0' );

/**
 * Load the child theme stylesheet after the parent theme's styles.
 */
function bm3_child_enqueue_styles() {
	// Only depend on parent stylesheets that are actually loaded.
	// A missing dependency would silently stop this stylesheet from loading.
	$parent_handles = array( 'hello-elementor', 'hello-elementor-theme-style' );
	$deps           = array_values( array_filter( $parent_handles, 'wp_style_is' ) );

	// Use the stylesheet's last-modified time as its version, so browsers
	// download the new file whenever it changes. Fall back to the theme version.
	$style_path = get_stylesheet_directory() . '/style.css';
	$version    = file_exists( $style_path ) ? (string) filemtime( $style_path ) : BM3_CHILD_VERSION;

	wp_enqueue_style(
		'bm3-child-style',
		get_stylesheet_uri(),
		$deps,
		$version
	);
}
add_action( 'wp_enqueue_scripts', 'bm3_child_enqueue_styles', 20 );