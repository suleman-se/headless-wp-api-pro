<?php
/**
 * Plugin Activator Class
 *
 * @package Headless_WP_API_Pro
 */

class Headless_WP_Activator {

	/**
	 * Activate plugin.
	 */
	public static function activate() {
		// Store plugin version.
		update_option( 'wc_headless_api_version', WC_HEADLESS_API_VERSION );

		// Flush rewrite rules.
		flush_rewrite_rules();
	}
}
