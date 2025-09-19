<?php
/**
 * Greeny - Landing Page Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package greeny
 * @since 1.0.0
 */

/**
 * Define Constants
 */

if ( ! defined( 'GREENY_THEME_VERSION' ) ) {
	define( 'GREENY_THEME_VERSION', '1.0.0' );
}
if ( ! defined( 'GREENY_THEME_DIR' ) ) {
	define( 'GREENY_THEME_DIR', untrailingslashit( get_stylesheet_directory() ) );
}
if ( ! defined( 'GREENY_THEME_DIR_URI' ) ) {
	define( 'GREENY_THEME_DIR_URI', untrailingslashit( get_stylesheet_directory_uri() ) );
}


/**
 * Enqueue styles
 */
function child_enqueue_styles() {
	wp_enqueue_style( 'greeny-theme', GREENY_THEME_DIR_URI . '/style.css', array(), GREENY_THEME_VERSION, 'all' );
}

add_action( 'wp_enqueue_scripts', 'child_enqueue_styles', 15 );

// Load enqueue script/styles.
require_once GREENY_THEME_DIR . '/inc/enqueue-assets.php';
require_once GREENY_THEME_DIR . '/inc/tgmpa/class-tgm-plugin-activation.php';
require_once GREENY_THEME_DIR . '/inc/custom-functions.php';
