<?php
/**
 * Custom functions for the Greeny - Landing Page
 *
 * @package Greeny
 * @since   1.0.0
 */

/**
 * Enable SVG uploads in WordPress media library.
 *
 * @param array $mimes Allowed mime types.
 * @return array Modified mime types.
 */
function greeny_allow_svg_upload( $mimes ) {
	$mimes['svg'] = 'image/svg+xml';
	return $mimes;
}
add_filter( 'upload_mimes', 'greeny_allow_svg_upload' );

/**
 * Fix SVG thumbnails not showing in media library.
 *
 * @param array $response Media response data.
 * @param array $_attachment Media attachment data (Unused).
 * @param array $_meta Media meta data (Unused).
 * @return array Modified media response.
 */
function greeny_fix_svg_thumbnails( $response, $_attachment, $_meta ) {
	if ( 'image/svg+xml' === $response['mime'] ) {
		$response['icon']  = wp_mime_type_icon( 'svg' );
		$response['sizes'] = (object) array();
	}
	return $response;
}
add_filter( 'wp_prepare_attachment_for_js', 'greeny_fix_svg_thumbnails', 10, 3 );

/**
 * Add <svg> and <path> tags to the allowed HTML for `wp_kses_post()`.
 *
 * @param array  $tags    The currently allowed HTML tags and attributes.
 * @param string $context Context for which to add SVG support (e.g., 'post').
 * @return array Modified list of allowed HTML tags and attributes.
 */
function greeny_allow_svg_tags( $tags, $context ) {
	if ( 'post' === $context ) {
		$tags['svg']  = array(
			'class'       => true,
			'xmlns'       => true,
			'width'       => true,
			'height'      => true,
			'viewBox'     => true,
			'aria-hidden' => true,
			'role'        => true,
			'fill'        => true,
		);
		$tags['path'] = array(
			'd'      => true,
			'fill'   => true,
			'stroke' => true,
		);
	}
	return $tags;
}
add_filter( 'wp_kses_allowed_html', 'greeny_allow_svg_tags', 10, 2 );


/**
 * Register required plugins using TGMPA.
 *
 * @return void
 */
function greeny_register_required_plugins() {
	$plugins = array(
		array(
			'name'     => 'Advanced Custom Fields',
			'slug'     => 'advanced-custom-fields',
			'required' => true,
		),
	);
	$config  = array(
		'id'           => 'astra-child',
		'menu'         => 'tgmpa-install-plugins',
		'has_notices'  => true,
		'dismissable'  => false,
		'is_automatic' => false,
	);

	if ( function_exists( 'tgmpa' ) ) {
		tgmpa( $plugins, $config );
	}
}
add_action( 'tgmpa_register', 'greeny_register_required_plugins' );

/**
 * Safely get an ACF field value for a post, with fallback.
 *
 * @param string $field_name   The ACF field name.
 * @param int    $post_id      Post ID to get the field from.
 * @param mixed  $default_value Default value if the field is empty.
 * @return mixed Field value or default.
 */
function greeny_get_field( $field_name, $post_id, $default_value = null ) {
	$cache_key    = 'greeny_acf_' . $post_id . '_' . md5( $field_name );
	$cached_value = get_transient( $cache_key );
	if ( false !== $cached_value ) {
		return $cached_value;
	}
	if ( function_exists( 'get_field' ) ) {
		$field = get_field( $field_name, $post_id );
		if ( ! empty( $field ) ) {
			set_transient( $cache_key, $field, 12 * HOUR_IN_SECONDS );
			return $field;
		}
	}

	// Caching default value as well to avoid multiple lookups.
	set_transient( $cache_key, $default_value, 12 * HOUR_IN_SECONDS );
	return $default_value;
}

/**
 * Clear cached ACF field transients for specific fields when a post is saved or updated.
 *
 * This ensures that any cached ACF data related to the post is removed so fresh data is loaded
 * the next time the fields are requested, preventing stale or outdated content from being displayed.
 *
 * Hooks into 'acf/save_post' action, triggered after saving ACF fields.
 *
 * @param int $post_id The ID of the post being saved.
 *
 * @return void
 */
function greeny_clear_acf_field_cache( $post_id ) {
	$fields_to_clear = array(
		'hero_section',
		'second_section',
		'third_section',
		'global_items',
	);
	foreach ( $fields_to_clear as $field_name ) {
		$cache_key = 'greeny_acf_' . $post_id . '_' . md5( $field_name );
		delete_transient( $cache_key );
	}
}
add_action( 'acf/save_post', 'greeny_clear_acf_field_cache', 20 );

/**
 * Render hero section.
 *
 * @param array $hero_section Array of hero section fields.
 */
function greeny_render_hero_section( $hero_section ) {
	if ( ! is_array( $hero_section ) || empty( $hero_section ) ) {
		return;
	}

	$left  = ! empty( $hero_section['left_section'] ) ? $hero_section['left_section'] : array();
	$right = ! empty( $hero_section['right_section'] ) ? $hero_section['right_section'] : array();
	?>
	<div class="main-banner">
		<div class="ast-container">
			<div class="ast-builder-grid-row ast-builder-grid-row-has-sides ast-builder-grid-row-no-center">
				<div class="left-text header-text">
					<?php
					echo wp_kses_post( $left['left_top_content'] ?? '' );
					echo wp_kses_post( $left['left_bottom_content'] ?? '' );
					?>
				</div>
				<div class="right-text header-text">
					<div class="cyan-eclipse"></div>
					<img src="<?php echo esc_url( GREENY_THEME_DIR_URI ) . '/assets/images/lock-image.png'; ?>" alt="<?php esc_attr__( 'lock image', 'greeny' ); ?>">
					<div class="right-text-holder">
						<h2><?php echo esc_html( $right['right_top_heading'] ?? '' ); ?></h2>
						<p><?php echo esc_html( $right['right_middle_description'] ?? '' ); ?></p>
						<?php
						echo wp_kses_post( $right['right_bottom_list_items'] ?? '' );
						?>
						<a href="<?php echo esc_url( $right['right_cta_button']['url'] ?? '#' ); ?>" target="<?php echo esc_attr( $right['right_cta_button']['target'] ?? '_self' ); ?>"><?php echo esc_html( $right['right_cta_button']['title'] ?? __( 'Learn more', 'greeny' ) ); ?></a>
					</div>
				</div>
				<div class="cyan-eclipse bottom"></div>
			</div>
		</div>
	</div>
	<?php
}
add_action( 'greeny_hero_section', 'greeny_render_hero_section' );

/**
 * Render second content section.
 *
 * @param array $second_section Array of second section fields.
 */
function greeny_render_second_section( $second_section ) {
	if ( ! is_array( $second_section ) || empty( $second_section ) ) {
		return;
	}
	?>
	<div class="second-section">
		<div class="ast-container">
			<div class="main-heading"><?php echo wp_kses_post( $second_section['second_section_title'] ?? '' ); ?></div>
			<div class="subtext"><?php echo wp_kses_post( $second_section['second_section_description'] ?? '' ); ?></div>
			<?php
			if ( ! empty( $second_section['second_section_banner_content'] ) ) {
				greeny_render_feature_card( $second_section['second_section_banner_content'] );
			}
			?>
			<div class="main-list-section"><?php echo wp_kses_post( $second_section['second_section_bottom_content'] ?? '' ); ?></div>
		</div>
	</div>
	<?php
}
add_action( 'greeny_second_section', 'greeny_render_second_section' );


/**
 * Render feature card for second section banner content.
 *
 * @param array $banner_content Banner content array.
 */
function greeny_render_feature_card( $banner_content ) {
	if ( ! is_array( $banner_content ) || empty( $banner_content ) ) {
		return;
	}
	?>
	<div class="featured-card-holder">
		<div class="feature-card">
			<div class="feature-card-content">
				<h2><?php echo esc_html( $banner_content['banner_content_title'] ?? '' ); ?></h2>
			</div>
			<div class="feature-card-details">
				<div><?php echo esc_html( $banner_content['banner_content_description'] ?? '' ); ?></div>
				<?php echo wp_kses_post( $banner_content['banner_content_list_items'] ?? '' ); ?>
				<a class="feature-btn" href="<?php echo esc_url( $banner_content['banner_content_cta_button']['url'] ?? '#' ); ?>" target="<?php echo esc_attr( $banner_content['banner_content_cta_button']['target'] ?? '_self' ); ?>">
					<?php echo esc_html( $banner_content['banner_content_cta_button']['title'] ?? __( 'Learn more', 'greeny' ) ); ?>
				</a>
			</div>
		</div>
		<div class="cyan-eclipse bottom"></div>
	</div>
	<?php
}

/**
 * Render third content section.
 *
 * @param array $third_section Array of third section fields.
 */
function greeny_render_third_section( $third_section ) {
	if ( ! is_array( $third_section ) || empty( $third_section ) ) {
		return;
	}
	?>
	<div class="third-section">	
		<div class="ast-container">
			<div class="main-heading"><?php echo wp_kses_post( $third_section['third_section_title'] ?? '' ); ?></div>
			<div class="subtext content-block"> <?php echo wp_kses_post( $third_section['third_section_description'] ?? '' ); ?></div>
			<?php
			$table_content = $third_section['table_content'];
			if (
				is_array( $table_content )
				&& isset( $table_content['column_1'] )
				&& isset( $table_content['column_2'] )
				&& isset( $table_content['column_3'] )
			) {
				$headings = array(
					$table_content['column_1']['heading'],
					$table_content['column_2']['heading'],
					$table_content['column_3']['heading'],
				);
				$num_rows = max(
					count( $table_content['column_1'] ?? array() ),
					count( $table_content['column_2'] ?? array() ),
					count( $table_content['column_3'] ?? array() )
				);
				echo '<table class="comparison-table">';
				echo '<thead><tr>';
				foreach ( $headings as $heading ) {
					echo '<th>' . esc_html( $heading ) . '</th>';
				}
				echo '</tr></thead>';
				echo '<tbody>';
				for ( $i = 1; $i <= $num_rows - 1; $i++ ) {
					echo '<tr>';
					$col1 = $table_content['column_1'][ 'row_' . $i ] ?? '';
					echo '<td>' . esc_html( $col1 ) . '</td>';
					$col2 = $table_content['column_2'][ 'row_' . $i ] ?? '';
					echo '<td>' . esc_html( $col2 ) . '</td>';
					$col3 = $table_content['column_3'][ 'row_' . $i ] ?? '';
					echo '<td>' . esc_html( $col3 ) . '</td>';
					echo '</tr>';
				}
				echo '</tbody></table>';
			}
			?>
			<div class="minor-text content-block"><?php echo wp_kses_post( $third_section['third_section_bottom_description'] ); ?></div>
			<div><?php echo wp_kses_post( $third_section['third_section_list_Items'] ); ?></div>
			<div class="note"><?php echo wp_kses_post( $third_section['third_section_bottom_line'] ); ?></div>
			<div class="btn-center">
				<a class="feature-btn teal-color " href="<?php echo esc_url( $third_section['third_section_cta_button']['url'] ?? '#' ); ?>" target="<?php echo esc_attr( $third_section['third_section_cta_button']['target'] ?? '_self' ); ?>">
					<?php echo esc_html( $third_section['third_section_cta_button']['title'] ?? __( 'Learn more', 'greeny' ) ); ?>
				</a>
			</div>
		</div>
	</div>
	<?php
}
add_action( 'greeny_third_section', 'greeny_render_third_section' );
