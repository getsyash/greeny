<?php
/**
 * The template for displaying the footer for Greeny - Landing Page
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package greeny
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
astra_content_bottom();
astra_content_after();

$greeny_queried_object = get_queried_object();
$greeny_postid         = ( is_object( $greeny_queried_object ) && property_exists( $greeny_queried_object, 'ID' ) ) ? $greeny_queried_object->ID : 0;

// Footer Data.
$greeny_footer_data = greeny_get_field( 'global_items', $greeny_postid, array() );
$logo               = ! empty( $greeny_footer_data['logo'] ) ? $greeny_footer_data['logo'] : GREENY_THEME_DIR_URI . '/assets/images/Greeny-Logo.svg';
$social_icons       = ! empty( $greeny_footer_data['social_icons'] ) ? $greeny_footer_data['social_icons'] : array();
$social_icons_html  = '';
foreach ( $social_icons as $social_label => $social_link ) {

	if ( 'linkedin' === $social_label ) {
		$social_icons_html .= sprintf(
			'<a href="%s" target="_blank"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.78333 4.1675C5.78311 4.60953 5.60731 5.03336 5.29459 5.34577C4.98187 5.65817 4.55786 5.83355 4.11583 5.83333C3.67381 5.83311 3.24997 5.65731 2.93757 5.34459C2.62516 5.03187 2.44978 4.60786 2.45 4.16583C2.45022 3.72381 2.62603 3.29997 2.93874 2.98757C3.25146 2.67516 3.67547 2.49978 4.1175 2.5C4.55953 2.50022 4.98336 2.67603 5.29577 2.98874C5.60817 3.30146 5.78355 3.72547 5.78333 4.1675ZM5.83333 7.0675H2.5V17.5008H5.83333V7.0675ZM11.1 7.0675H7.78333V17.5008H11.0667V12.0258C11.0667 8.97583 15.0417 8.6925 15.0417 12.0258V17.5008H18.3333V10.8925C18.3333 5.75083 12.45 5.9425 11.0667 8.4675L11.1 7.0675Z" fill="white"/></svg></a>',
			esc_url( $social_link )
		);
	} elseif ( 'twitter' === $social_label ) {
		$social_icons_html .= sprintf(
			'<a href="%s" target="_blank"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M18.4683 4.71254C17.8321 4.99396 17.1575 5.17878 16.4667 5.26087C17.1948 4.8254 17.7398 4.14005 18 3.33254C17.3167 3.73921 16.5675 4.02421 15.7867 4.17837C15.2622 3.61719 14.567 3.24501 13.8091 3.11969C13.0513 2.99438 12.2733 3.12295 11.5961 3.48542C10.9188 3.84789 10.3803 4.42394 10.0643 5.12403C9.7482 5.82412 9.67229 6.60902 9.84833 7.35671C8.46259 7.28725 7.10694 6.92714 5.86941 6.29976C4.63187 5.67238 3.54011 4.79175 2.665 3.71504C2.35524 4.24708 2.19246 4.8519 2.19333 5.46754C2.19333 6.67587 2.80833 7.74337 3.74333 8.36837C3.19002 8.35089 2.64889 8.20146 2.165 7.93254V7.97587C2.16517 8.78062 2.44364 9.56055 2.95321 10.1834C3.46277 10.8063 4.17207 11.2338 4.96083 11.3934C4.44718 11.5326 3.90859 11.5531 3.38583 11.4534C3.60822 12.1461 4.04167 12.7519 4.62549 13.186C5.20931 13.6201 5.91427 13.8607 6.64167 13.8742C5.91886 14.4419 5.09125 14.8616 4.20615 15.1092C3.32104 15.3569 2.39581 15.4277 1.48333 15.3175C3.0764 16.3421 4.93091 16.886 6.825 16.8842C13.235 16.8842 16.7417 11.5734 16.7417 6.96754C16.7417 6.81754 16.7367 6.66587 16.73 6.51754C17.4124 6.02436 18.0013 5.4134 18.4692 4.71337V4.71254H18.4683Z" fill="white"/></svg></a>',
			esc_url( $social_link )
		);
	} elseif ( 'facebook' === $social_label ) {
		$social_icons_html .= sprintf(
			'<a href="%s" target="_blank"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.6667 11.2501H13.75L14.5833 7.91675H11.6667V6.25008C11.6667 5.39175 11.6667 4.58341 13.3333 4.58341H14.5833V1.78341C14.3117 1.74758 13.2858 1.66675 12.2025 1.66675C9.94 1.66675 8.33334 3.04758 8.33334 5.58341V7.91675H5.83334V11.2501H8.33334V18.3334H11.6667V11.2501Z" fill="white"/></svg></a>',
			esc_url( $social_link )
		);

	} elseif ( 'youtube' === $social_label ) {
		$social_icons_html .= sprintf(
			'<a href="%s" target="_blank"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M17.9525 5.41492C18.3333 6.89992 18.3333 9.99992 18.3333 9.99992C18.3333 9.99992 18.3333 13.0999 17.9525 14.5849C17.7408 15.4058 17.1217 16.0516 16.3375 16.2699C14.9133 16.6666 10 16.6666 10 16.6666C10 16.6666 5.08916 16.6666 3.6625 16.2699C2.875 16.0483 2.25666 15.4033 2.0475 14.5849C1.66666 13.0999 1.66666 9.99992 1.66666 9.99992C1.66666 9.99992 1.66666 6.89992 2.0475 5.41492C2.25916 4.59409 2.87833 3.94825 3.6625 3.72992C5.08916 3.33325 10 3.33325 10 3.33325C10 3.33325 14.9133 3.33325 16.3375 3.72992C17.125 3.95159 17.7433 4.59659 17.9525 5.41492ZM8.33333 12.9166L13.3333 9.99992L8.33333 7.08325V12.9166Z" fill="white"/></svg></a>',
			esc_url( $social_link )
		);

	}
}
?>
<footer class="site-footer">
	<div class="ast-container">
		<div class="logo-container">
			<div class="logo-holder">
				<img src="<?php echo esc_url( $logo ); ?>" alt="Greeny Logo">
			</div>
			<div class="social-container">
				<?php echo wp_kses_post( $social_icons_html ); ?>
			</div>
		</div>
		<div class="footer-description">
			<?php echo wp_kses_post( $greeny_footer_data['footer_right_content'] ); ?>
		</div>
	</div>
</footer>
<?php
astra_body_bottom();
wp_footer();
?>
</body>

</html>