<?php
/**
 * Password Reset API Class
 *
 * Handles password reset functionality.
 *
 * @package Headless_WP_API_Pro
 */

class Headless_WP_Password_Reset {

	/**
	 * Initialize password reset.
	 */
	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
	}

	/**
	 * Register REST API routes.
	 */
	public static function register_routes() {
		register_rest_route(
			'wp/v2',
			'/users/forgot-password',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'forgot_password' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			'wp/v2',
			'/users/reset-password',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'reset_password' ),
				'permission_callback' => '__return_true',
			)
		);
	}

	/**
	 * Handle forgot password request.
	 *
	 * @param WP_REST_Request $request Request object.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function forgot_password( $request ) {
		$email = sanitize_email( $request->get_param( 'email' ) );

		if ( empty( $email ) || ! is_email( $email ) ) {
			return new WP_Error(
				'invalid_email',
				__( 'Please provide a valid email address.', 'headless-wp-api-pro' ),
				array( 'status' => 400 )
			);
		}

		$user = get_user_by( 'email', $email );

		if ( ! $user ) {
			return new WP_Error(
				'user_not_found',
				__( 'No user found with this email address.', 'headless-wp-api-pro' ),
				array( 'status' => 404 )
			);
		}

		$reset_key = get_password_reset_key( $user );

		if ( is_wp_error( $reset_key ) ) {
			return new WP_Error(
				'reset_key_error',
				__( 'Could not generate a password reset key.', 'headless-wp-api-pro' ),
				array( 'status' => 500 )
			);
		}

		$reset_url = apply_filters( 'wc_headless_password_reset_url', 'https://sutoor.pk/reset-password' );
		$reset_link = add_query_arg(
			array(
				'key'   => $reset_key,
				'login' => rawurlencode( $user->user_login ),
			),
			$reset_url
		);

		$subject = __( 'Password Reset Request', 'headless-wp-api-pro' );
		$message = sprintf(
			'<html><body><h2>%s</h2><p>%s</p><p><a href="%s">%s</a></p><p>%s</p></body></html>',
			esc_html__( 'Password Reset Request', 'headless-wp-api-pro' ),
			sprintf( esc_html__( 'Hi %s,', 'headless-wp-api-pro' ), esc_html( $user->user_login ) ),
			esc_url( $reset_link ),
			esc_html__( 'Reset Password', 'headless-wp-api-pro' ),
			esc_html__( "If you didn't request this, please ignore this email.", 'headless-wp-api-pro' )
		);

		$headers = array( 'Content-Type: text/html; charset=UTF-8' );

		if ( ! wp_mail( $email, $subject, $message, $headers ) ) {
			return new WP_Error(
				'email_failed',
				__( 'Failed to send the reset password email.', 'headless-wp-api-pro' ),
				array( 'status' => 500 )
			);
		}

		return rest_ensure_response(
			array(
				'success' => true,
				'message' => __( 'A password reset link has been sent to your email address.', 'headless-wp-api-pro' ),
			)
		);
	}

	/**
	 * Handle reset password request.
	 *
	 * @param WP_REST_Request $request Request object.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function reset_password( $request ) {
		$key      = $request->get_param( 'key' );
		$login    = $request->get_param( 'login' );
		$password = $request->get_param( 'password' );

		if ( empty( $key ) || empty( $login ) || empty( $password ) ) {
			return new WP_Error(
				'missing_parameters',
				__( 'Required parameters are missing.', 'headless-wp-api-pro' ),
				array( 'status' => 400 )
			);
		}

		$user = check_password_reset_key( $key, $login );

		if ( is_wp_error( $user ) ) {
			return new WP_Error(
				'invalid_key',
				__( 'Invalid or expired reset key.', 'headless-wp-api-pro' ),
				array( 'status' => 400 )
			);
		}

		reset_password( $user, $password );

		return rest_ensure_response(
			array(
				'success' => true,
				'message' => __( 'Password has been successfully reset.', 'headless-wp-api-pro' ),
			)
		);
	}
}
