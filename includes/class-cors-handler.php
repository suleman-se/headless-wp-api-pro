<?php
/**
 * CORS Handler Class
 *
 * Handles Cross-Origin Resource Sharing configuration.
 *
 * @package Headless_WP_API_Pro
 */

class Headless_WP_CORS_Handler {

	/**
	 * Check if WooCommerce features are available for Store API.
	 *
	 * @return bool
	 */
	private static function can_use_store_api_headers() {
		if ( ! class_exists( 'Headless_WP_WC_Feature_Checker' ) ) {
			return false;
		}

		return Headless_WP_WC_Feature_Checker::is_store_api_available();
	}

	/**
	 * Initialize CORS handler.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'handle_cors_headers' ), 1 );
		add_filter( 'rest_pre_serve_request', array( __CLASS__, 'cors_rest_api' ), 15 );

		// Add specific support for WooCommerce Store API.
		add_filter( 'woocommerce_store_api_disable_nonce_check', array( __CLASS__, 'maybe_disable_store_api_nonce_check' ) );
		add_action( 'woocommerce_store_api_checkout_update_order_from_request', array( __CLASS__, 'add_store_api_cors_headers' ), 10, 2 );
	}

	/**
	 * Get allowed origins.
	 *
	 * @return array
	 */
	public static function get_allowed_origins() {
		$origins = apply_filters(
			'wc_headless_allowed_origins',
			array(
				'http://localhost:3000',
				'http://localhost:3001',
				'https://stg-sutoor.vercel.app',
				'https://sutoor.pk',
			)
		);

		return $origins;
	}

	/**
	 * Handle CORS headers early.
	 */
	public static function handle_cors_headers() {
		$origin          = isset( $_SERVER['HTTP_ORIGIN'] ) ? $_SERVER['HTTP_ORIGIN'] : '';
		$allowed_origins = self::get_allowed_origins();

		if ( $origin && in_array( $origin, $allowed_origins, true ) ) {
			header( 'Access-Control-Allow-Origin: ' . esc_url_raw( $origin ) );
			header( 'Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS' );
			header( 'Access-Control-Allow-Credentials: true' );

			// Always include all necessary headers for WordPress and WooCommerce.
			// Including WooCommerce headers even if Store API isn't detected prevents CORS issues.
			$allowed_headers = array(
				'Authorization',
				'Content-Type',
				'Nonce',
				'X-WC-Store-API-Nonce',
				'Cart-Token'
			);

			$expose_headers = array(
				'Nonce',
				'Cart-Token',
				'X-WC-Store-API-Nonce'
			);

			header( 'Access-Control-Allow-Headers: ' . implode( ', ', $allowed_headers ) );
			header( 'Access-Control-Expose-Headers: ' . implode( ', ', $expose_headers ) );
		}

		// Handle preflight OPTIONS requests.
		if ( $_SERVER['REQUEST_METHOD'] === 'OPTIONS' ) {
			header( 'Access-Control-Max-Age: 86400' );
			status_header( 200 );
			exit( 0 );
		}
	}

	/**
	 * CORS for REST API responses.
	 *
	 * @param mixed $value Response value.
	 * @return mixed
	 */
	public static function cors_rest_api( $value ) {
		$origin          = isset( $_SERVER['HTTP_ORIGIN'] ) ? $_SERVER['HTTP_ORIGIN'] : '';
		$allowed_origins = self::get_allowed_origins();

		if ( $origin && in_array( $origin, $allowed_origins, true ) ) {
			header( 'Access-Control-Allow-Origin: ' . esc_url_raw( $origin ) );
			header( 'Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS' );
			header( 'Access-Control-Allow-Credentials: true' );

			// Always include all necessary headers for WordPress and WooCommerce.
			// Including WooCommerce headers even if Store API isn't detected prevents CORS issues.
			$allowed_headers = array(
				'Authorization',
				'Content-Type',
				'Nonce',
				'X-WC-Store-API-Nonce',
				'Cart-Token'
			);

			$expose_headers = array(
				'Nonce',
				'Cart-Token',
				'X-WC-Store-API-Nonce'
			);

			header( 'Access-Control-Allow-Headers: ' . implode( ', ', $allowed_headers ) );
			header( 'Access-Control-Expose-Headers: ' . implode( ', ', $expose_headers ) );
		}

		return $value;
	}

	/**
	 * Maybe disable Store API nonce check for allowed origins.
	 *
	 * @param bool $disabled Whether to disable nonce check.
	 * @return bool
	 */
	public static function maybe_disable_store_api_nonce_check( $disabled ) {
		$origin          = isset( $_SERVER['HTTP_ORIGIN'] ) ? $_SERVER['HTTP_ORIGIN'] : '';
		$allowed_origins = self::get_allowed_origins();

		// Disable nonce check for allowed origins (they use Cart-Token instead).
		if ( $origin && in_array( $origin, $allowed_origins, true ) ) {
			return true;
		}

		return $disabled;
	}

	/**
	 * Add CORS headers specifically for Store API requests.
	 *
	 * @param \WC_Order $order The order object.
	 * @param \WP_REST_Request $request The request object.
	 */
	public static function add_store_api_cors_headers( $order, $request ) {
		$origin          = isset( $_SERVER['HTTP_ORIGIN'] ) ? $_SERVER['HTTP_ORIGIN'] : '';
		$allowed_origins = self::get_allowed_origins();

		if ( $origin && in_array( $origin, $allowed_origins, true ) ) {
			if ( ! headers_sent() ) {
				header( 'Access-Control-Allow-Origin: ' . esc_url_raw( $origin ) );
				header( 'Access-Control-Allow-Credentials: true' );
			}
		}
	}
}
