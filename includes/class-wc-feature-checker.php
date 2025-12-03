<?php
/**
 * WooCommerce Feature Checker Class
 *
 * Validates WooCommerce installation and required features.
 *
 * @package Headless_WP_API_Pro
 */

class Headless_WP_WC_Feature_Checker {

	/**
	 * Check if WooCommerce is active.
	 *
	 * @return bool
	 */
	public static function is_woocommerce_active() {
		return class_exists( 'WooCommerce' );
	}

	/**
	 * Check if WooCommerce Store API is available.
	 *
	 * @return bool
	 */
	public static function is_store_api_available() {
		if ( ! self::is_woocommerce_active() ) {
			return false;
		}

		// Check if Store API namespace exists.
		return class_exists( 'Automattic\WooCommerce\StoreApi\Server' );
	}

	/**
	 * Check WooCommerce version compatibility.
	 *
	 * @param string $minimum_version Minimum required version.
	 * @return bool
	 */
	public static function is_wc_version_compatible( $minimum_version = '5.0' ) {
		if ( ! self::is_woocommerce_active() ) {
			return false;
		}

		if ( defined( 'WC_VERSION' ) ) {
			return version_compare( WC_VERSION, $minimum_version, '>=' );
		}

		return false;
	}

	/**
	 * Check if Cart/Checkout blocks are available.
	 *
	 * @return bool
	 */
	public static function are_cart_checkout_blocks_available() {
		if ( ! self::is_woocommerce_active() ) {
			return false;
		}

		// Check if Cart and Checkout blocks are registered.
		return function_exists( 'woocommerce_blocks_initialize' );
	}

	/**
	 * Check if High-Performance Order Storage (HPOS) is enabled.
	 *
	 * @return bool
	 */
	public static function is_hpos_enabled() {
		if ( ! self::is_woocommerce_active() ) {
			return false;
		}

		if ( class_exists( 'Automattic\WooCommerce\Utilities\OrderUtil' ) ) {
			return \Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled();
		}

		return false;
	}

	/**
	 * Get all feature compatibility checks.
	 *
	 * @return array
	 */
	public static function get_feature_compatibility() {
		return array(
			'woocommerce_active'         => self::is_woocommerce_active(),
			'store_api_available'        => self::is_store_api_available(),
			'version_compatible'         => self::is_wc_version_compatible( '5.0' ),
			'cart_checkout_blocks'       => self::are_cart_checkout_blocks_available(),
			'hpos_enabled'               => self::is_hpos_enabled(),
		);
	}

	/**
	 * Check if all required features are available.
	 *
	 * @return bool
	 */
	public static function are_required_features_available() {
		// Only require WooCommerce to be active and Store API available.
		// Other features are optional.
		return self::is_woocommerce_active() && self::is_wc_version_compatible( '5.0' );
	}

	/**
	 * Get missing features that are required.
	 *
	 * @return array
	 */
	public static function get_missing_features() {
		$missing = array();

		if ( ! self::is_woocommerce_active() ) {
			$missing[] = __( 'WooCommerce plugin is not active', 'headless-wp-api-pro' );
		}

		if ( ! self::is_wc_version_compatible( '5.0' ) ) {
			$missing[] = __( 'WooCommerce version 5.0 or higher is required', 'headless-wp-api-pro' );
		}

		if ( self::is_woocommerce_active() && ! self::is_store_api_available() ) {
			$missing[] = __( 'WooCommerce Store API is not available (WooCommerce may need to be updated)', 'headless-wp-api-pro' );
		}

		return $missing;
	}

	/**
	 * Display admin notice for missing features.
	 */
	public static function display_missing_features_notice() {
		$missing = self::get_missing_features();

		if ( empty( $missing ) ) {
			return;
		}

		$message = '<strong>' . __( 'Headless WP API Pro:', 'headless-wp-api-pro' ) . '</strong><br>';
		$message .= implode( '<br>', $missing );

		printf(
			'<div class="notice notice-error"><p>%s</p></div>',
			wp_kses_post( $message )
		);
	}

	/**
	 * Display admin notice for optional features.
	 */
	public static function display_optional_features_info() {
		if ( ! self::is_woocommerce_active() ) {
			return;
		}

		$info = array();

		if ( ! self::is_store_api_available() ) {
			$info[] = __( 'Store API is not available. Cart and checkout functionality may be limited.', 'headless-wp-api-pro' );
		}

		if ( ! self::are_cart_checkout_blocks_available() ) {
			$info[] = __( 'Cart/Checkout blocks are not available. Some features may be limited.', 'headless-wp-api-pro' );
		}

		if ( self::is_hpos_enabled() ) {
			$info[] = __( 'High-Performance Order Storage (HPOS) is enabled and supported.', 'headless-wp-api-pro' );
		}

		if ( empty( $info ) ) {
			return;
		}

		$message = '<strong>' . __( 'Headless WP API Pro - Optional Features:', 'headless-wp-api-pro' ) . '</strong><br>';
		$message .= implode( '<br>', $info );

		printf(
			'<div class="notice notice-info is-dismissible"><p>%s</p></div>',
			wp_kses_post( $message )
		);
	}

	/**
	 * Log feature compatibility status.
	 */
	public static function log_feature_status() {
		if ( ! defined( 'WP_DEBUG' ) || ! WP_DEBUG ) {
			return;
		}

		$features = self::get_feature_compatibility();

		error_log( 'Headless WP API Pro - Feature Compatibility Check:' );
		foreach ( $features as $feature => $status ) {
			error_log( sprintf( '  - %s: %s', $feature, $status ? 'YES' : 'NO' ) );
		}

		if ( defined( 'WC_VERSION' ) ) {
			error_log( sprintf( '  - WooCommerce Version: %s', WC_VERSION ) );
		}
	}
}
