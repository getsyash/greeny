<?php
/**
 * Enqueue landing page–specific assets for the Greeny - Landing Page
 *
 * @package Greeny
 * @since   1.0.0
 */

/**
 * Enqueue CSS/JS only for the Landing Page template.
 *
 * @return void
 */
function greeny_child_enqueue_assets() {

	wp_register_style(
		'greeny-styles',
		GREENY_THEME_DIR_URI . '/assets/css/landing-styles.css',
		array( 'greeny-theme' ),
		GREENY_THEME_VERSION,
		'all'
	);
	wp_register_script(
		'greeny-scripts',
		GREENY_THEME_DIR_URI . '/assets/js/landing-scripts.js',
		array( 'jquery' ),
		GREENY_THEME_VERSION,
		true
	);

	if ( is_page_template( 'templates/page-landing.php' ) ) {
		wp_enqueue_style( 'greeny-styles' );
		wp_enqueue_script( 'greeny-scripts' );
	}
}
add_action( 'wp_enqueue_scripts', 'greeny_child_enqueue_assets' );
