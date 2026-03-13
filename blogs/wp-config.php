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
define( 'DB_NAME', 'GO_blogs_db' );

/** Database username */
define( 'DB_USER', 'GO_blogs_user' );

/** Database password */
define( 'DB_PASSWORD', '?bX1xJ83zPPa' );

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
define( 'AUTH_KEY',         '`AvRZnRb#=5J$9CKak,D^8q]Ad.AC9Z4 SiBvs*!>Y_5t&08id#A+9~cg`&yf@QX' );
define( 'SECURE_AUTH_KEY',  'alf5X1(~]zpbVB7_v46qf!<zNz^~ @:Iw%Qr<W6zSBBB|:=n.9m&o{Qj@[e%Vhom' );
define( 'LOGGED_IN_KEY',    'k UBe+lxqGmQ|o&O 3EuV7Vj-%%Q$w%dl~nAD u:pAZG-v.kFU9DMslar`8cUax+' );
define( 'NONCE_KEY',        'rO@5ic20V5bn-8{Swp=}{m/hsQ)xkFS5/ZI#pXLUWOaw:}QvnjoLepma[V/)N`H1' );
define( 'AUTH_SALT',        'inDUk3}6`yq5des!GghCn[kVG5)D@b&w4>m4,MO_{.P6l|a0 cH/3mKRey:#sE;v' );
define( 'SECURE_AUTH_SALT', 'u>iNDqj_>M_a=Tkz{|-%Ph`^3+%R=+%Wax&{K!*DXqM~I%3Lr] -2_%oZGb8~I[J' );
define( 'LOGGED_IN_SALT',   'UnG@+.-eRZItALT0~$2 <e{6O0L:D`dxUQ-q!h.OdzN6TjK)2#]=/?+tNi@HaEp0' );
define( 'NONCE_SALT',       '~s0Z~rFVOlrAaU$s=8)s?e!kE{6R<=]/$t03gb~XEKVgwN1;8XOIB]t3sUX<H:FR' );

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
