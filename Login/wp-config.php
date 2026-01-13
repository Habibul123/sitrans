<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'sitz2761_wp637' );

/** Database username */
define( 'DB_USER', 'sitz2761_wp637' );

/** Database password */
define( 'DB_PASSWORD', '7S-Q25pk@b' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'hig4t5z4good2vngjwdve1lsu0ipi1bfcj96vqpuzb61xuzt2q0jbbzhdf3twttv' );
define( 'SECURE_AUTH_KEY',  'wgnfs3v1fyg6esj2oo1fnjrl79mmpmwtsmpvmthiisobuvoeffek5h9hpvfrijfm' );
define( 'LOGGED_IN_KEY',    'mvovadahwtbzmthwkuquhpl6dqouqoofcbtocbtg4sanusd5vvuil8ps6uyu4ymm' );
define( 'NONCE_KEY',        '54oy7vb4ztqoys3cm0aiuaqqogkzqw3gr78gvdsnxxrh3ouf9jiip3pamhhc3x6v' );
define( 'AUTH_SALT',        'ts8viqa4nkm8xvy80s9wdyltzhdjvoykanfgd9oy442xz8eseftix1earhhfb97x' );
define( 'SECURE_AUTH_SALT', 'fhtkktx20murag084fkzhvkgipcz6rlufzsw0baaqh1c8ugkaviw8ext0qtsfdlz' );
define( 'LOGGED_IN_SALT',   'w0mc1ssxjkvegz3czazg8zt6strqahhoxiekbsewkot8qhox5n9wz0leyk1yn5q6' );
define( 'NONCE_SALT',       'jflpczjzwhyfzx6t1yz7ma7c8fdbmwoitgipebcyksbke6hldlufmgedfagkdzgu' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wpei_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
