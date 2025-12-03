# Headless WP API Pro

Complete headless WordPress solution with CORS, JWT Authentication, Password Reset API, Newsletter Subscription, and WooCommerce Store API support.

![Version](https://img.shields.io/badge/version-2.1.0-blue.svg)
![WordPress](https://img.shields.io/badge/WordPress-5.8%2B-blue.svg)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-purple.svg)
![License](https://img.shields.io/badge/license-GPL--2.0-green.svg)

## Features

- ✅ **JWT Authentication** - Secure token-based authentication
- ✅ **CORS Management** - Properly configured Cross-Origin Resource Sharing
- ✅ **Password Reset API** - Complete password reset flow
- ✅ **Newsletter Subscription** - API endpoint with optional Mailchimp integration
- ✅ **WooCommerce Store API Support** - Cart-Token and Nonce headers
- ✅ **Zero Dependencies** - All-in-one solution
- ✅ **Developer Friendly** - Clean code, well-documented

## Installation

### Via WordPress Admin
1. Download the plugin ZIP file
2. Go to Plugins → Add New → Upload Plugin
3. Choose the ZIP file and click Install Now
4. Activate the plugin

### Manual Installation
1. Upload `headless-wp-api-pro` folder to `/wp-content/plugins/`
2. Activate through WordPress admin

### Configuration

Add to `wp-config.php`:

```php
define('JWT_AUTH_SECRET_KEY', 'your-super-secret-key-here');
```

## API Endpoints

### JWT Authentication
```http
POST /wp-json/jwt-auth/v1/token
Content-Type: application/json

{
  "username": "user@example.com",
  "password": "password123"
}
```

### Forgot Password
```http
POST /wp-json/wp/v2/users/forgot-password
Content-Type: application/json

{
  "email": "user@example.com"
}
```

### Reset Password
```http
POST /wp-json/wp/v2/users/reset-password
Content-Type: application/json

{
  "key": "reset_key",
  "login": "username",
  "password": "new_password"
}
```

### Newsletter Subscription
```http
POST /wp-json/wp/v2/subscribe
Content-Type: application/json

{
  "email": "user@example.com"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Thank you for subscribing to our newsletter!"
}
```

**Optional Mailchimp Integration:**
Add to `wp-config.php`:
```php
define('MAILCHIMP_API_KEY', 'your-api-key');
define('MAILCHIMP_LIST_ID', 'your-list-id');
```

## Changelog

### Version 2.1.0 (2025-12-03)

- Added: Newsletter subscription API endpoint (/wp/v2/subscribe)
- Added: Email storage for newsletter subscribers
- Added: Welcome email for new subscribers
- Added: Optional Mailchimp integration support
- Improved: Documentation with newsletter subscription examples

### Version 2.0.1 (2024-11-27)

- Fixed: CORS headers now always include WooCommerce Store API headers (X-WC-Store-API-Nonce, Cart-Token)
- Fixed: Removed conditional logic that could prevent WooCommerce headers from being sent
- Improved: More reliable CORS configuration for headless WooCommerce implementations

See [CHANGELOG.md](CHANGELOG.md) for complete version history.

## License

GPL-2.0-or-later
