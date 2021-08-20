<?php
/**
 * Plugin Name:       WP Disable Comments
 * Description:       Turn off comments site-wide, or per post type, with one settings page.
 * Version:           1.2.1
 * Requires at least: 5.6
 * Requires PHP:      7.4
 * Author:            Kazim Ali
 * License:           GPL-2.0-or-later
 * Text Domain:       wp-disable-comments
 */

defined( 'ABSPATH' ) || exit;

define( 'WPDC_OPTION', 'wpdc_settings' );

/**
 * Get plugin settings merged with defaults.
 */
function wpdc_get_settings() {
	$defaults = array(
		'everywhere' => 1,
		'post_types' => array(),
	);
	return wp_parse_args( get_option( WPDC_OPTION, array() ), $defaults );
}

/**
 * Should comments be disabled for this post type?
 */
function wpdc_is_disabled_for( $post_type ) {
	$settings = wpdc_get_settings();
	if ( ! empty( $settings['everywhere'] ) ) {
		return true;
	}
	return in_array( $post_type, (array) $settings['post_types'], true );
}

/**
 * Remove comment and trackback support from affected post types.
 */
add_action( 'init', function () {
	foreach ( get_post_types() as $post_type ) {
		if ( wpdc_is_disabled_for( $post_type ) && post_type_supports( $post_type, 'comments' ) ) {
			remove_post_type_support( $post_type, 'comments' );
			remove_post_type_support( $post_type, 'trackbacks' );
		}
	}
}, 100 );

/**
 * Close comments and pings on the front end.
 */
function wpdc_close( $open, $post_id ) {
	$post = get_post( $post_id );
	return ( $post && wpdc_is_disabled_for( $post->post_type ) ) ? false : $open;
}
add_filter( 'comments_open', 'wpdc_close', 20, 2 );
add_filter( 'pings_open', 'wpdc_close', 20, 2 );

/**
 * Hide existing comments on affected posts.
 */
add_filter( 'comments_array', function ( $comments, $post_id ) {
	$post = get_post( $post_id );
	return ( $post && wpdc_is_disabled_for( $post->post_type ) ) ? array() : $comments;
}, 10, 2 );

/**
 * When disabled everywhere, also clean up the admin.
 */
add_action( 'admin_menu', function () {
	$settings = wpdc_get_settings();
	if ( ! empty( $settings['everywhere'] ) ) {
		remove_menu_page( 'edit-comments.php' );
		remove_submenu_page( 'options-general.php', 'options-discussion.php' );
	}
} );

add_action( 'admin_init', function () {
	$settings = wpdc_get_settings();
	if ( empty( $settings['everywhere'] ) ) {
		return;
	}
	global $pagenow;
	if ( 'edit-comments.php' === $pagenow ) {
		wp_safe_redirect( admin_url() );
		exit;
	}
	remove_meta_box( 'dashboard_recent_comments', 'dashboard', 'normal' );
} );

add_action( 'wp_before_admin_bar_render', function () {
	$settings = wpdc_get_settings();
	if ( ! empty( $settings['everywhere'] ) ) {
		global $wp_admin_bar;
		$wp_admin_bar->remove_menu( 'comments' );
	}
} );

/**
 * Remove the comments REST endpoint when disabled everywhere.
 */
add_filter( 'rest_endpoints', function ( $endpoints ) {
	$settings = wpdc_get_settings();
	if ( ! empty( $settings['everywhere'] ) ) {
		unset( $endpoints['/wp/v2/comments'], $endpoints['/wp/v2/comments/(?P<id>[\d]+)'] );
	}
	return $endpoints;
} );

if ( is_admin() ) {
	require_once __DIR__ . '/includes/settings-page.php';
}
