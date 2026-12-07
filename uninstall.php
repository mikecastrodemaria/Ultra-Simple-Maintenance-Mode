<?php
/**
 * Uninstall Ultra Simple Maintenance Mode.
 *
 * Removes all plugin options from the database when the plugin is deleted.
 *
 * @package USMM
 * @since   1.2.0
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'usmm_maintenance_mode' );
delete_option( 'usmm_background_color' );
delete_option( 'usmm_redirect_to_wp_admin' );
delete_option( 'usmm_maintenance_message' );
delete_option( 'usmm_custom_css' );
delete_option( 'usmm_show_social_media' );
delete_option( 'usmm_facebook_url' );
delete_option( 'usmm_twitter_url' );
delete_option( 'usmm_instagram_url' );
delete_option( 'usmm_linkedin_url' );
delete_option( 'usmm_youtube_url' );
delete_option( 'usmm_estimated_return' );
delete_option( 'usmm_show_countdown' );
