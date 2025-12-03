<?php
/**
 * Plugin Deactivator Class
 *
 * @package Headless_WP_API_Pro
 */

class Headless_WP_Deactivator {

	/**
	 * Deactivate plugin.
	 */
	public static function deactivate() {
		// Flush rewrite rules.
		flush_rewrite_rules();
	}
}
