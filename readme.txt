=== Headless WP API Pro ===
Contributors: msulemandev
Tags: headless, woocommerce, jwt, api, cors, rest-api, nextjs, react, vue, newsletter
Requires at least: 5.8
Tested up to: 6.4
Requires PHP: 7.4
Stable tag: 2.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Complete headless WordPress solution with CORS, JWT Authentication, Password Reset API, Newsletter Subscription, and WooCommerce Store API support.

== Description ==

Transform your WordPress + WooCommerce site into a powerful headless CMS for modern JavaScript frameworks like Next.js, React, Vue.js, and more.

**Headless WP API Pro** provides everything you need to build a headless e-commerce application:

= Features =

* **JWT Authentication** - Secure token-based authentication for your headless frontend
* **CORS Management** - Properly configured Cross-Origin Resource Sharing
* **Password Reset API** - Complete password reset flow via REST API
* **Newsletter Subscription** - API endpoint for newsletter subscriptions with optional Mailchimp integration
* **WooCommerce Store API Support** - Cart-Token and Nonce header exposure
* **Zero External Dependencies** - All-in-one solution, no other plugins needed
* **Developer Friendly** - Clean code, well-documented, extensible with filters

= Perfect For =

* Next.js + WooCommerce applications
* React e-commerce frontends
* Vue.js storefronts
* Headless CMS implementations
* JAMstack architectures
* Progressive Web Apps (PWA)

= API Endpoints =

* `POST /wp-json/jwt-auth/v1/token` - Generate JWT authentication token
* `POST /wp-json/wp/v2/users/forgot-password` - Request password reset
* `POST /wp-json/wp/v2/users/reset-password` - Reset user password
* `POST /wp-json/wp/v2/subscribe` - Subscribe to newsletter

= Developer Features =

* Customizable CORS origins via filter hook
* JWT secret key configuration
* Translation ready
* Compatible with WooCommerce Store API
* Supports GraphQL endpoints
* Webhook endpoints support

== Installation ==

1. Upload the plugin files to `/wp-content/plugins/headless-wp-api-pro/`
2. Activate the plugin through the 'Plugins' screen in WordPress
3. Add JWT_AUTH_SECRET_KEY to your wp-config.php (recommended)
4. Configure your frontend URL in the CORS settings

= Configuration =

Add to your `wp-config.php`:

`define('JWT_AUTH_SECRET_KEY', 'your-super-secret-key-here');`

Generate a secure key:
`openssl rand -base64 64`

== Frequently Asked Questions ==

= Do I need any other plugins? =

No! This plugin includes everything you need for headless WordPress + WooCommerce. You don't need separate JWT or CORS plugins.

= Is this compatible with WooCommerce? =

Yes! The plugin is specifically designed to work with WooCommerce and exposes necessary headers for the Store API.

= How do I customize allowed origins? =

Use the `wc_headless_allowed_origins` filter in your theme or plugin:

`
add_filter('wc_headless_allowed_origins', function($origins) {
    $origins[] = 'https://your-domain.com';
    return $origins;
});
`

= How long do JWT tokens last? =

By default, tokens expire after 7 days. This can be customized by modifying the exp value in the JWT generation.

= Is this secure? =

Yes! The plugin uses industry-standard HS256 JWT signing, WordPress core authentication, and proper CORS configuration. Always use HTTPS in production.

= Can I use this with Next.js? =

Absolutely! This plugin is perfect for Next.js e-commerce applications using WooCommerce as the backend.

== Screenshots ==

1. JWT Authentication endpoint in action
2. Password reset email template
3. CORS headers properly configured
4. Compatible with WooCommerce Store API

== Changelog ==

= 2.1.0 - 2025-12-03 =
* Added: Newsletter subscription API endpoint (/wp/v2/subscribe)
* Added: Email storage for newsletter subscribers
* Added: Welcome email for new subscribers
* Improved: Documentation with newsletter subscription examples
* Tested: WordPress 6.4
* Tested: PHP 8.2

= 2.0.1 - 2025-11-27 =
* Fixed: CORS headers now always include WooCommerce Store API headers (X-WC-Store-API-Nonce, Cart-Token)
* Fixed: Removed conditional logic that could prevent WooCommerce headers from being sent
* Improved: More reliable CORS configuration for headless WooCommerce implementations

= 2.0.0 - 2025-01-25 =
* Added: JWT Authentication endpoint (/jwt-auth/v1/token)
* Added: Token generation and verification functions
* Added: Customizable token expiration (default 7 days)
* Added: Translation support (headless-wp-api-pro text domain)
* Added: Filters for CORS origins customization
* Added: Password reset URL filter hook
* Improved: Code organization with separate classes
* Improved: WordPress coding standards compliance
* Improved: Security with proper input sanitization
* Improved: Documentation and inline comments
* Changed: Plugin name from "WooCommerce CORS & Reset Password API" to "Headless WP API Pro"
* Changed: Restructured code into modular classes
* Fixed: Base64 URL encoding in JWT tokens
* Fixed: CORS preflight handling
* Tested: WordPress 6.4
* Tested: WooCommerce 9.0
* Tested: PHP 8.2

= 1.1.0 - 2024-11-20 =
* Added: Password reset API endpoints
* Added: Forgot password functionality
* Added: Email notifications for password reset
* Added: WooCommerce Store API headers (Cart-Token, Nonce)
* Improved: CORS configuration
* Fixed: OPTIONS preflight handling
* Tested: WordPress 6.3
* Tested: WooCommerce 8.0

= 1.0.0 - 2024-10-15 =
* Initial release
* Added: CORS configuration for headless WordPress
* Added: Multiple origin support
* Added: Access-Control headers
* Added: Store API compatibility
* Tested: WordPress 6.2
* Tested: WooCommerce 7.5

== Upgrade Notice ==

= 2.0.0 =
Major update! Adds JWT Authentication functionality. No breaking changes - fully backward compatible. Recommended to add JWT_AUTH_SECRET_KEY to wp-config.php.

= 1.1.0 =
Adds password reset API. Fully backward compatible with 1.0.0.

== Additional Information ==

= Requirements =

* WordPress 5.8 or higher
* PHP 7.4 or higher
* WooCommerce 5.0 or higher (optional, but recommended)

= Documentation =

For detailed documentation, visit: [Plugin Documentation](https://github.com/suleman-se/headless-wp-api-pro)

= Support =

For support and feature requests, please use the WordPress.org support forums.

= Contributing =

Contributions are welcome! Visit our GitHub repository to contribute.

== Privacy Policy ==

This plugin does not collect or store any user data. JWT tokens are generated on-demand and sent to the frontend. Password reset keys are handled by WordPress core functions.
