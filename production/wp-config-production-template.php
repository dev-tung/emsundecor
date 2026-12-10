<?php
/**
 * EMSUNDECOR Production Configuration
 * 
 * ⚠️ IMPORTANT: This is a TEMPLATE file
 * Update the values below with your actual hosting credentials
 * Then rename to: wp-config.php on your production server
 *
 * @package WordPress
 */

// ============================================
// 🔧 DATABASE CONFIGURATION - UPDATE THESE!
// ============================================

/** Database name on your hosting */
define( 'DB_NAME', 'jsglguudhosting_emsundecor' );  // ← Change to your database name

/** Database username */
define( 'DB_USER', 'jsglguudhosting_username' );    // ← Change to your hosting username

/** Database password */
define( 'DB_PASSWORD', 'your_secure_password_here' );  // ← Change to your database password

/** Database hostname */
define( 'DB_HOST', 'localhost' );                   // ← Keep as localhost (or ask hosting)

/** Database charset to use */
define( 'DB_CHARSET', 'utf8mb4' );

/** Database collation type (leave empty for default) */
define( 'DB_COLLATE', '' );

// ============================================
// 🔐 SECURITY KEYS AND SALTS
// ============================================
// Generate new keys at: https://api.wordpress.org/secret-key/1.1/salt/
// Copy and paste all 8 keys below

define( 'AUTH_KEY',         'put your unique phrase here' );
define( 'SECURE_AUTH_KEY',  'put your unique phrase here' );
define( 'LOGGED_IN_KEY',    'put your unique phrase here' );
define( 'NONCE_KEY',        'put your unique phrase here' );
define( 'AUTH_SALT',        'put your unique phrase here' );
define( 'SECURE_AUTH_SALT', 'put your unique phrase here' );
define( 'LOGGED_IN_SALT',   'put your unique phrase here' );
define( 'NONCE_SALT',       'put your unique phrase here' );

// ============================================
// 📋 WORDPRESS SETTINGS
// ============================================

/** WordPress database table prefix */
$table_prefix = 'wp_';

/** Enable automatic WordPress core updates */
define( 'WP_AUTO_UPDATE_CORE', true );

/** Enable automatic WordPress plugin updates */
define( 'AUTOMATIC_UPDATER_DISABLED', false );

/** Debug mode - set to false in production! */
define( 'WP_DEBUG', false );

// ============================================
// 🔒 SECURITY SETTINGS (RECOMMENDED)
// ============================================

/** Disable file editing to prevent hacks */
define( 'DISALLOW_FILE_EDIT', true );

/** Disable file/folder modifications through WordPress UI */
define( 'DISALLOW_FILE_MODS', false );  // Set to true if hosting has restrictions

/** Force SSL for admin and login */
define( 'FORCE_SSL_ADMIN', true );
define( 'FORCE_SSL_LOGIN', true );

// ============================================
// 📧 EMAIL CONFIGURATION (OPTIONAL)
// ============================================
// If you want to use SMTP for emails, uncomment and configure:
// define( 'SMTP_HOST', 'smtp.your-hosting.com' );
// define( 'SMTP_PORT', 587 );
// define( 'SMTP_USER', 'your-email@emsundecor.com' );
// define( 'SMTP_PASS', 'your-email-password' );

// ============================================
// 🌐 PROXY AND HTTPS SETTINGS
// ============================================
// Uncomment if behind a proxy or load balancer

if ( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && 'https' === $_SERVER['HTTP_X_FORWARDED_PROTO'] ) {
    $_SERVER['HTTPS'] = 'on';
}

// If using CloudFlare or similar:
// if ( isset( $_SERVER['HTTP_CF_VISITING_SCHEME'] ) ) {
//     $_SERVER['HTTPS'] = ( $_SERVER['HTTP_CF_VISITING_SCHEME'] === 'https' ) ? 'on' : 'off';
// }

// ============================================
// ⚙️ WORDPRESS SYSTEM
// ============================================

/** Absolute path to the WordPress directory */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Load WordPress and WordPress plugins */
require_once ABSPATH . 'wp-settings.php';

// ============================================
// ✅ CONFIGURATION COMPLETE
// ============================================
// Once you've filled in all the settings above:
// 1. Upload this file to your server as: wp-config.php
// 2. Update the database name, user, and password
// 3. Generate security keys at: https://api.wordpress.org/secret-key/1.1/salt/
// 4. Test your website: https://emsundecor.com
// 5. If you get "Can't connect to database" error, verify credentials
// ============================================
?>
