<?php
/**
 * Remove plugin settings on uninstall.
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'wpdc_settings' );
