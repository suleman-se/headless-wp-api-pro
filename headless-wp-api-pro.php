<?php
/**
 * Plugin Name: Headless WP API Pro
 * Plugin URI: https://github.com/suleman-se/headless-wp-api-pro
 * Description: Complete headless WordPress solution with CORS, JWT Authentication, Password Reset API, Newsletter Subscription, and WooCommerce Store API support. Perfect for Next.js, React, Vue.js, and other JavaScript frameworks.
 * Version: 2.1.0
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Author: M. Suleman
 * Author URI: https://www.linkedin.com/in/m-suleman-khan/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: headless-wp-api-pro
 * Domain Path: /languages
 * WC requires at least: 5.0
 * WC tested up to: 9.0
 * Requires Plugins: woocommerce
 *
 * @package Headless_WP_API_Pro
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants.
define( 'WC_HEADLESS_API_VERSION', '2.1.0' );
define( 'WC_HEADLESS_API_FILE', __FILE__ );
define( 'WC_HEADLESS_API_PATH', plugin_dir_path( __FILE__ ) );
define( 'WC_HEADLESS_API_URL', plugin_dir_url( __FILE__ ) );

// Include required files.
require_once WC_HEADLESS_API_PATH . 'includes/class-wc-feature-checker.php';
require_once WC_HEADLESS_API_PATH . 'includes/class-cors-handler.php';
require_once WC_HEADLESS_API_PATH . 'includes/class-jwt-auth.php';
require_once WC_HEADLESS_API_PATH . 'includes/class-password-reset.php';
require_once WC_HEADLESS_API_PATH . 'includes/class-newsletter-subscription.php';
require_once WC_HEADLESS_API_PATH . 'includes/class-activator.php';
require_once WC_HEADLESS_API_PATH . 'includes/class-deactivator.php';

/**
 * Initialize the plugin.
 */
function wc_headless_api_pro_init() {
	// Load text domain.
	load_plugin_textdomain( 'headless-wp-api-pro', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );

	// Check WooCommerce compatibility.
	if ( ! Headless_WP_WC_Feature_Checker::are_required_features_available() ) {
		// Add admin notice for missing required features.
		add_action( 'admin_notices', array( 'Headless_WP_WC_Feature_Checker', 'display_missing_features_notice' ) );

		// Log feature status in debug mode.
		Headless_WP_WC_Feature_Checker::log_feature_status();

		// Still initialize core components (JWT, Password Reset, Newsletter) as they don't require WooCommerce.
		Headless_WP_CORS_Handler::init();
		Headless_WP_JWT_Auth::init();
		Headless_WP_Password_Reset::init();
		Headless_WP_Newsletter_Subscription::init();
		return;
	}

	// Log feature status in debug mode.
	Headless_WP_WC_Feature_Checker::log_feature_status();

	// Display optional features info.
	add_action( 'admin_notices', array( 'Headless_WP_WC_Feature_Checker', 'display_optional_features_info' ) );

	// Initialize components.
	Headless_WP_CORS_Handler::init();
	Headless_WP_JWT_Auth::init();
	Headless_WP_Password_Reset::init();
	Headless_WP_Newsletter_Subscription::init();
}
add_action( 'plugins_loaded', 'wc_headless_api_pro_init' );

/**
 * Declare compatibility with WooCommerce features.
 */
function wc_headless_api_pro_declare_compatibility() {
	if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
		// Declare HPOS compatibility.
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
			'custom_order_tables',
			__FILE__,
			true
		);

		// Declare Cart and Checkout Blocks compatibility.
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
			'cart_checkout_blocks',
			__FILE__,
			true
		);
	}
}
add_action( 'before_woocommerce_init', 'wc_headless_api_pro_declare_compatibility' );

/**
 * Plugin activation.
 */
function activate_wc_headless_api_pro() {
	Headless_WP_Activator::activate();
}
register_activation_hook( __FILE__, 'activate_wc_headless_api_pro' );

/**
 * Plugin deactivation.
 */
function deactivate_wc_headless_api_pro() {
	Headless_WP_Deactivator::deactivate();
}
register_deactivation_hook( __FILE__, 'deactivate_wc_headless_api_pro' );

/**
 * Plugin uninstall.
 */
function uninstall_wc_headless_api_pro() {
	// Clean up options.
	delete_option( 'wc_headless_api_version' );
	delete_option( 'wc_headless_api_settings' );
}
register_uninstall_hook( __FILE__, 'uninstall_wc_headless_api_pro' );
