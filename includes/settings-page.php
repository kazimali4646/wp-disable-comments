<?php
/**
 * Settings page: Settings → Disable Comments.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
	add_options_page(
		__( 'Disable Comments', 'wp-disable-comments' ),
		__( 'Disable Comments', 'wp-disable-comments' ),
		'manage_options',
		'wp-disable-comments',
		'wpdc_render_settings_page'
	);
} );

add_action( 'admin_init', function () {
	register_setting( 'wpdc', WPDC_OPTION, array(
		'type'              => 'array',
		'sanitize_callback' => 'wpdc_sanitize_settings',
	) );
} );

function wpdc_sanitize_settings( $input ) {
	$valid_types = get_post_types( array( 'public' => true ) );
	$post_types  = isset( $input['post_types'] ) ? (array) $input['post_types'] : array();

	return array(
		'everywhere' => empty( $input['everywhere'] ) ? 0 : 1,
		'post_types' => array_values( array_intersect( array_map( 'sanitize_key', $post_types ), $valid_types ) ),
	);
}

function wpdc_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$settings   = wpdc_get_settings();
	$post_types = get_post_types( array( 'public' => true ), 'objects' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Disable Comments', 'wp-disable-comments' ); ?></h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'wpdc' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Everywhere', 'wp-disable-comments' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="<?php echo esc_attr( WPDC_OPTION ); ?>[everywhere]" value="1" <?php checked( $settings['everywhere'] ); ?>>
							<?php esc_html_e( 'Disable comments on the whole site and hide comment menus.', 'wp-disable-comments' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Only these post types', 'wp-disable-comments' ); ?></th>
					<td>
						<?php foreach ( $post_types as $type ) : ?>
							<label style="display:block">
								<input type="checkbox" name="<?php echo esc_attr( WPDC_OPTION ); ?>[post_types][]" value="<?php echo esc_attr( $type->name ); ?>" <?php checked( in_array( $type->name, $settings['post_types'], true ) ); ?>>
								<?php echo esc_html( $type->labels->name ); ?>
							</label>
						<?php endforeach; ?>
						<p class="description"><?php esc_html_e( 'Used when "Everywhere" is unchecked.', 'wp-disable-comments' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

add_filter( 'plugin_action_links_' . plugin_basename( dirname( __DIR__ ) . '/wp-disable-comments.php' ), function ( $links ) {
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=wp-disable-comments' ) ) . '">' . esc_html__( 'Settings', 'wp-disable-comments' ) . '</a>' );
	return $links;
} );
