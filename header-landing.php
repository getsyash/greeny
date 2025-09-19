<?php
/**
 * The template for displaying the header for Greeny - Landing Page
 *
 * This is the template that displays all of the <head> section and header
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package greeny
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

?>
<!DOCTYPE html>
<?php astra_html_before(); ?>
<html <?php language_attributes(); ?>>

<head>
	<?php astra_head_top(); ?>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php
	if ( apply_filters( 'astra_header_profile_gmpg_link', true ) ) {
		?>
		<link rel="profile" href="https://gmpg.org/xfn/11">
		<?php
	}
	?>
	<?php wp_head(); ?>
	<?php astra_head_bottom(); ?>
</head>

<body <?php astra_schema_body(); ?> <?php body_class(); ?>>
	<?php astra_body_top(); ?>
	<?php wp_body_open(); ?>
	<header class="header-area header-sticky" data-wow-duration="0.75s" data-wow-delay="0s">
		<div class="ast-container">
			<div class="ast-builder-grid-row ast-builder-grid-row-has-sides ast-builder-grid-row-no-center">
				<a href="index.html" class="logo">
					<img src="<?php echo esc_url( GREENY_THEME_DIR_URI . '/assets/images/Greeny-Logo.svg' ); ?>" alt="Greeny Logo">
				</a>
				<nav class="main-nav">
				<?php
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => 'ul',
							'menu_class'     => 'nav',
						)
					);
					?>
					<a class='menu-trigger'>
						<span>Menu</span>
					</a>
				</nav>
			</div>
		</div>
	</header>