<?php
/**
 * The base configuration for WordPress
 *
 * @package WordPress
 */

// ** Database settings - Được cấu hình từ docker-compose.yml ** //
/** Tên database cho WordPress */
define( 'DB_NAME', getenv('WORDPRESS_DB_NAME') ?: 'wordpress' );

/** Tên user database */
define( 'DB_USER', getenv('WORDPRESS_DB_USER') ?: 'wordpress' );

/** Mật khẩu database */
define( 'DB_PASSWORD', getenv('WORDPRESS_DB_PASSWORD') ?: 'wordpress_password' );

/** Hostname database */
define( 'DB_HOST', getenv('WORDPRESS_DB_HOST') ?: 'localhost' );

/** Database charset để sử dụng */
define( 'DB_CHARSET', 'utf8mb4' );

/** Collate type database */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Thay đổi các giá trị bên dưới thành các unique phrases!
 * Bạn có thể generate chúng tại https://api.wordpress.org/secret-key/1.1/salt/
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'put your unique phrase here' );
define( 'SECURE_AUTH_KEY',  'put your unique phrase here' );
define( 'LOGGED_IN_KEY',    'put your unique phrase here' );
define( 'NONCE_KEY',        'put your unique phrase here' );
define( 'AUTH_SALT',        'put your unique phrase here' );
define( 'SECURE_AUTH_SALT', 'put your unique phrase here' );
define( 'LOGGED_IN_SALT',   'put your unique phrase here' );
define( 'NONCE_SALT',       'put your unique phrase here' );

/**#@-*/

/** WordPress database table prefix. */
$table_prefix = 'wp_';

/** Cho phép WordPress tự động update */
define( 'WP_AUTO_UPDATE_CORE', true );

/* Thêm bất cứ giá trị custom nào ở trên dòng này, không được thêm vào phía trên! */

/** Absolute path tới thư mục WordPress. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Đặt biến $_SERVER['HTTP_X_FORWARDED_PROTO'] nếu được pass qua proxy */
if ( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && 'https' === $_SERVER['HTTP_X_FORWARDED_PROTO'] ) {
	$_SERVER['HTTPS'] = 'on';
}

/** Load WordPress */
require_once ABSPATH . 'wp-settings.php';
