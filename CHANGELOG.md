# Changelog

All notable changes to Headless WP API Pro will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.1.0] - 2025-12-03

### Added

- Newsletter subscription API endpoint (`/wp/v2/subscribe`)
- `Headless_WP_Newsletter_Subscription` class for handling subscriptions
- Email storage for newsletter subscribers in WordPress options
- Automatic welcome email for new subscribers
- Optional Mailchimp integration support via `subscribe_to_mailchimp()` method
- Configuration options via `wp-config.php` for Mailchimp API (`MAILCHIMP_API_KEY`, `MAILCHIMP_LIST_ID`)
- Duplicate subscription checking functionality
- Translation support for newsletter messages

### Improved

- Documentation with newsletter subscription examples and usage
- Plugin description to include newsletter functionality

### Tested

- WordPress 6.4
- PHP 8.2

## [2.0.1] - 2024-11-27

### Fixed

- CORS headers now always include WooCommerce Store API headers (`X-WC-Store-API-Nonce`, `Cart-Token`)
- Removed conditional logic in `class-cors-handler.php` that could prevent WooCommerce headers from being sent when Store API detection fails
- More reliable CORS configuration for headless WooCommerce implementations

### Improved

- CORS handler now uses a simpler, more robust approach without feature detection dependencies

## [2.0.0] - 2025-01-25

### Added
- JWT Authentication endpoint (`/jwt-auth/v1/token`)
- Token generation with HS256 algorithm
- Token verification functionality
- Customizable token expiration (default 7 days)
- Translation support (text domain: `headless-wp-api-pro`)
- Filter hook `wc_headless_allowed_origins` for CORS customization
- Filter hook `wc_headless_password_reset_url` for password reset URL
- Proper WordPress coding standards compliance
- Comprehensive inline documentation
- Modular class structure

### Changed
- Plugin name: "WooCommerce CORS & Reset Password API" → "Headless WP API Pro"
- Restructured code into separate classes:
  - `WC_Headless_CORS_Handler` - CORS management
  - `WC_Headless_JWT_Auth` - JWT authentication
  - `WC_Headless_Password_Reset` - Password reset
  - `WC_Headless_Activator` - Plugin activation
  - `WC_Headless_Deactivator` - Plugin deactivation

### Improved
- Security with proper input sanitization and escaping
- Code organization and maintainability
- Base64 URL encoding for JWT tokens
- CORS preflight handling

### Tested
- WordPress 6.4
- WooCommerce 9.0
- PHP 8.2

## [1.1.0] - 2024-11-20

### Added
- Password reset API endpoints
- Forgot password functionality (`/wp/v2/users/forgot-password`)
- Reset password functionality (`/wp/v2/users/reset-password`)
- Email notifications for password reset
- WooCommerce Store API headers:
  - `Cart-Token` header exposure
  - `Nonce` header exposure
  - `X-WC-Store-API-Nonce` header exposure

### Improved
- CORS configuration with additional headers
- Documentation

### Fixed
- OPTIONS preflight request handling
- CORS headers for REST API responses

### Tested
- WordPress 6.3
- WooCommerce 8.0

## [1.0.0] - 2024-10-15

### Added
- Initial release
- CORS configuration for headless WordPress
- Multiple origin support with whitelist
- Access-Control headers:
  - `Access-Control-Allow-Origin`
  - `Access-Control-Allow-Methods`
  - `Access-Control-Allow-Credentials`
  - `Access-Control-Allow-Headers`
  - `Access-Control-Expose-Headers`
- Store API compatibility
- Support for GraphQL endpoints
- Webhook endpoints support

### Tested
- WordPress 6.2
- WooCommerce 7.5
- PHP 7.4, 8.0, 8.1

---

## Version History Summary

| Version | Date | Key Features |
|---------|------|--------------|
| 2.1.0 | 2025-12-03 | Newsletter Subscription API |
| 2.0.1 | 2024-11-27 | Fixed WooCommerce CORS headers |
| 2.0.0 | 2025-01-25 | JWT Authentication, Modular structure |
| 1.1.0 | 2024-11-20 | Password Reset API, Store API headers |
| 1.0.0 | 2024-10-15 | Initial release, CORS support |

[2.1.0]: https://github.com/suleman-se/headless-wp-api-pro/compare/v2.0.1...v2.1.0
[2.0.1]: https://github.com/suleman-se/headless-wp-api-pro/compare/v2.0.0...v2.0.1
[2.0.0]: https://github.com/suleman-se/headless-wp-api-pro/compare/v1.1.0...v2.0.0
[1.1.0]: https://github.com/suleman-se/headless-wp-api-pro/compare/v1.0.0...v1.1.0
[1.0.0]: https://github.com/suleman-se/headless-wp-api-pro/releases/tag/v1.0.0
