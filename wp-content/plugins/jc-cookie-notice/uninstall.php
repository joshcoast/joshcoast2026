<?php
/**
 * Remove the plugin's option on uninstall.
 *
 * @package JC_Cookie_Notice
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'jc_cookie_notice' );
