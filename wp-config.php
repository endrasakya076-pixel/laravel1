<?php
define( 'WP_CACHE', true );
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'u117449122_YjB0S' );

/** Database username */
define( 'DB_USER', 'u117449122_8YqfQ' );

/** Database password */
define( 'DB_PASSWORD', 'X94SjK3nYt' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'KI` @|}HB5*xv?V}:D}@m[F R+Vxw!W_#IPF8Q_tPM4~4f!}yQt5eZfGv`4U9,-S' );
define( 'SECURE_AUTH_KEY',   'x-{&C>lKknBf+:V0m8.rgI*/UaK2_:UQXYYB!rm?d.>9Q2`Ay-]${;$QcznZ-V.)' );
define( 'LOGGED_IN_KEY',     ')S,6zTP2[E&xsdf@Xm}HYpG7G#)Xc~sy4;h2!ApUY],+&quo7j{9quJsM|R*K5x=' );
define( 'NONCE_KEY',         '@;kD@[hJ+`LA<nHmn)zR]Si9#5W$_8*jfxN*6fmNVRG)~GW99sz]4E6X_S[;m9@r' );
define( 'AUTH_SALT',         '$0IlU;(h+I#d5!}=U{hv*c,X95$wLCFbyFwRiZhN^dQHn5z1v]OZuR<3Ew/A!Hov' );
define( 'SECURE_AUTH_SALT',  '#lHWXy2QcTuG~ :yl1?%$|(A|f-{-WqJ8Ty<kSYewUf7KL#~r,7wKa<G9:J}(^Ob' );
define( 'LOGGED_IN_SALT',    '31/E7|hi;w!EO9ZBKh!f:GMwa~|<RzxG7%j;]Ex28A/qYF0IU1u:Wr_@pf)lkP{R' );
define( 'NONCE_SALT',        'W5|tp$K3CXX>P8v6U-$?y}zX5$r6b1B/N|Gh|<3M2V$GZnC6eHTXCt>WfdZkAD]k' );
define( 'WP_CACHE_KEY_SALT', 'Bx~A*k*y*WdKcY< u]j_0GWNafUS%Sieout-!/`}7ezZ)K g1=9Oc0RyX!`u|/$A' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', 'ac28a114e65623e23d58ca8860308369' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
