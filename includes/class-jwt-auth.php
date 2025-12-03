<?php
/**
 * JWT Authentication Class
 *
 * Handles JWT token generation and verification.
 *
 * @package Headless_WP_API_Pro
 */

class Headless_WP_JWT_Auth {

	/**
	 * Initialize JWT auth.
	 */
	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
	}

	/**
	 * Register REST API routes.
	 */
	public static function register_routes() {
		register_rest_route(
			'jwt-auth/v1',
			'/token',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'generate_token' ),
				'permission_callback' => '__return_true',
			)
		);
	}

	/**
	 * Get JWT secret key.
	 *
	 * @return string
	 */
	private static function get_secret_key() {
		if ( defined( 'JWT_AUTH_SECRET_KEY' ) ) {
			return JWT_AUTH_SECRET_KEY;
		}
		return md5( get_site_url() . 'jwt-secret-key-sutoor' );
	}

	/**
	 * Generate JWT token.
	 *
	 * @param WP_REST_Request $request Request object.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function generate_token( $request ) {
		$username = sanitize_text_field( $request->get_param( 'username' ) );
		$password = $request->get_param( 'password' );

		if ( empty( $username ) || empty( $password ) ) {
			return new WP_Error(
				'missing_credentials',
				__( 'Username and password are required.', 'headless-wp-api-pro' ),
				array( 'status' => 400 )
			);
		}

		$user = wp_authenticate( $username, $password );

		if ( is_wp_error( $user ) ) {
			return new WP_Error(
				'invalid_credentials',
				__( 'Invalid username or password.', 'headless-wp-api-pro' ),
				array( 'status' => 403 )
			);
		}

		$token = self::create_token( $user );

		return rest_ensure_response(
			array(
				'token'              => $token,
				'user_email'         => $user->user_email,
				'user_nicename'      => $user->user_nicename,
				'user_display_name'  => $user->display_name,
				'user_id'            => $user->ID,
			)
		);
	}

	/**
	 * Create JWT token.
	 *
	 * @param WP_User $user User object.
	 * @return string
	 */
	private static function create_token( $user ) {
		$secret_key = self::get_secret_key();

		$header  = wp_json_encode( array( 'typ' => 'JWT', 'alg' => 'HS256' ) );
		$payload = wp_json_encode(
			array(
				'iss'  => get_site_url(),
				'iat'  => time(),
				'exp'  => time() + ( 60 * 60 * 24 * 7 ), // 7 days
				'data' => array(
					'user' => array(
						'id'           => $user->ID,
						'email'        => $user->user_email,
						'nicename'     => $user->user_nicename,
						'display_name' => $user->display_name,
					),
				),
			)
		);

		$base64_url_header  = self::base64_url_encode( $header );
		$base64_url_payload = self::base64_url_encode( $payload );
		$signature          = hash_hmac( 'sha256', $base64_url_header . '.' . $base64_url_payload, $secret_key, true );
		$base64_url_signature = self::base64_url_encode( $signature );

		return $base64_url_header . '.' . $base64_url_payload . '.' . $base64_url_signature;
	}

	/**
	 * Verify JWT token.
	 *
	 * @param string $token JWT token.
	 * @return array|false
	 */
	public static function verify_token( $token ) {
		$secret_key  = self::get_secret_key();
		$token_parts = explode( '.', $token );

		if ( count( $token_parts ) !== 3 ) {
			return false;
		}

		list( $header64, $payload64, $signature64 ) = $token_parts;

		$header  = self::base64_url_decode( $header64 );
		$payload = self::base64_url_decode( $payload64 );

		$signature          = hash_hmac( 'sha256', $header64 . '.' . $payload64, $secret_key, true );
		$base64_url_signature = self::base64_url_encode( $signature );

		if ( $base64_url_signature !== $signature64 ) {
			return false;
		}

		$payload_data = json_decode( $payload, true );

		// Check expiration.
		if ( isset( $payload_data['exp'] ) && $payload_data['exp'] < time() ) {
			return false;
		}

		return $payload_data;
	}

	/**
	 * Base64 URL encode.
	 *
	 * @param string $data Data to encode.
	 * @return string
	 */
	private static function base64_url_encode( $data ) {
		return str_replace( array( '+', '/', '=' ), array( '-', '_', '' ), base64_encode( $data ) );
	}

	/**
	 * Base64 URL decode.
	 *
	 * @param string $data Data to decode.
	 * @return string
	 */
	private static function base64_url_decode( $data ) {
		return base64_decode( str_replace( array( '-', '_' ), array( '+', '/' ), $data ) );
	}
}
