<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'modulo' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'modulo.dvl.to' );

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
define( 'AUTH_KEY',         '==bR$acX ?V)MCT;(S2vy=!imwK9&@q|o_,evGvw0J5n@<}wTo]citQ6R.&)YU@Z' );
define( 'SECURE_AUTH_KEY',  '$}w*OvD4Cx78C{PceCW8?6?4kY4)}1.M-ZMcUVZ1}8|HD]tONaPzW|KG|r2JaWEi' );
define( 'LOGGED_IN_KEY',    'K0O@xI=DZR.gt{v>p).{fnX;w@RdL12K5(/B|-xRZt],1QYIyCqWJ:S!9 [Us9x.' );
define( 'NONCE_KEY',        'G4BrVa!vcplzHqMnPJ~(SVxg;=cCQRj_Mob[>m4aaB|H->wMgZ/zfAY2tQ~Z >W{' );
define( 'AUTH_SALT',        '6>-6ppR5i{r;!`X@n7lOe&7hS./Ye~lt#qSXl& bLTRLlQKY~[.k>r0cpb[~q(f0' );
define( 'SECURE_AUTH_SALT', 'UP$jmJ*Ea-&Gb>R@e qg1%,H]mjAwV/ExR[3EV>Q#vdw$|v:2Tiqg L]bi3!7P/,' );
define( 'LOGGED_IN_SALT',   't=[{2pn-:)>Q35>uPjZt]xlQ{/w|uue/0oWgvPP3cEO?2a|fRLw%~Vg#J&M8T2U8' );
define( 'NONCE_SALT',       '/F`8z`g{!HoILb#FtArm;b*,&*OJvTmf]Z|/Ws0lMG@q5B_Q/xix3{dXB0~js Oe' );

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
$table_prefix = 'wp_';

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
