<?php
/**
 * Newsletter Subscription Handler
 *
 * @package Headless_WP_API_Pro
 * @since 2.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Headless_WP_Newsletter_Subscription
 *
 * Handles newsletter subscription functionality via REST API.
 */
class Headless_WP_Newsletter_Subscription {

	/**
	 * Initialize newsletter subscription.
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
			'/subscribe',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'handle_subscription' ),
				'permission_callback' => '__return_true',
			)
		);
	}

	/**
	 * Handle newsletter subscription.
	 *
	 * @param WP_REST_Request $request Request object.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function handle_subscription( $request ) {
		$email = sanitize_email( $request->get_param( 'email' ) );

		if ( empty( $email ) || ! is_email( $email ) ) {
			return new WP_Error(
				'invalid_email',
				__( 'Please provide a valid email address.', 'headless-wp-api-pro' ),
				array( 'status' => 400 )
			);
		}

		// Check if email is already subscribed (optional - implement if needed)
		// $is_subscribed = self::is_email_subscribed( $email );
		// if ( $is_subscribed ) {
		//     return new WP_Error(
		//         'already_subscribed',
		//         __( 'This email is already subscribed.', 'headless-wp-api-pro' ),
		//         array( 'status' => 409 )
		//     );
		// }

		// Store email in database or send to newsletter service
		$result = self::subscribe_email( $email );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response(
			array(
				'success' => true,
				'message' => __( 'Thank you for subscribing to our newsletter!', 'headless-wp-api-pro' ),
			)
		);
	}

	/**
	 * Subscribe email to newsletter.
	 *
	 * @param string $email Email address.
	 * @return true|WP_Error
	 */
	private static function subscribe_email( $email ) {
		// Option 1: Store in WordPress options (simple array)
		$subscribers = get_option( 'headless_wp_api_pro_subscribers', array() );

		if ( ! in_array( $email, $subscribers, true ) ) {
			$subscribers[] = $email;
			update_option( 'headless_wp_api_pro_subscribers', $subscribers );
		}

		// Option 2: Send welcome email
		$subject = __( 'Welcome to our newsletter!', 'headless-wp-api-pro' );
		$message = sprintf(
			__( 'Thank you for subscribing to our newsletter, %s!', 'headless-wp-api-pro' ),
			$email
		);

		$headers = array( 'Content-Type: text/html; charset=UTF-8' );

		wp_mail( $email, $subject, $message, $headers );

		// Option 3: Integrate with external service (Mailchimp, etc.)
		// Uncomment and configure as needed
		// return self::subscribe_to_mailchimp( $email );

		return true;
	}

	/**
	 * Check if email is already subscribed.
	 *
	 * @param string $email Email address.
	 * @return bool
	 */
	private static function is_email_subscribed( $email ) {
		$subscribers = get_option( 'headless_wp_api_pro_subscribers', array() );
		return in_array( $email, $subscribers, true );
	}

	/**
	 * Subscribe to Mailchimp (example implementation).
	 *
	 * @param string $email Email address.
	 * @return true|WP_Error
	 */
	private static function subscribe_to_mailchimp( $email ) {
		// Replace with your Mailchimp API key and list ID
		$api_key = defined( 'MAILCHIMP_API_KEY' ) ? MAILCHIMP_API_KEY : '';
		$list_id = defined( 'MAILCHIMP_LIST_ID' ) ? MAILCHIMP_LIST_ID : '';

		if ( empty( $api_key ) || empty( $list_id ) ) {
			return new WP_Error(
				'mailchimp_config_error',
				__( 'Mailchimp configuration is missing.', 'headless-wp-api-pro' ),
				array( 'status' => 500 )
			);
		}

		$dc = substr( $api_key, strpos( $api_key, '-' ) + 1 );
		$url = 'https://' . $dc . '.api.mailchimp.com/3.0/lists/' . $list_id . '/members';

		$data = array(
			'email_address' => $email,
			'status'        => 'subscribed',
		);

		$response = wp_remote_post(
			$url,
			array(
				'headers' => array(
					'Authorization' => 'Basic ' . base64_encode( 'user:' . $api_key ),
					'Content-Type'  => 'application/json',
				),
				'body'    => wp_json_encode( $data ),
			)
		);

		if ( is_wp_error( $response ) ) {
			return new WP_Error(
				'mailchimp_api_error',
				__( 'Failed to connect to Mailchimp API.', 'headless-wp-api-pro' ),
				array( 'status' => 500 )
			);
		}

		$body = wp_remote_retrieve_body( $response );
		$result = json_decode( $body, true );

		if ( wp_remote_retrieve_response_code( $response ) !== 200 ) {
			return new WP_Error(
				'mailchimp_subscription_error',
				$result['detail'] ?? __( 'Failed to subscribe to newsletter.', 'headless-wp-api-pro' ),
				array( 'status' => 500 )
			);
		}

		return true;
	}
}