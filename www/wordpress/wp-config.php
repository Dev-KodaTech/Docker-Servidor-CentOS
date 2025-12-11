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
define( 'DB_NAME', 'kobori_database' );

/** Database username */
define( 'DB_USER', 'app_user' );

/** Database password */
define( 'DB_PASSWORD', 'app_password' );

/** Database hostname */
define( 'DB_HOST', 'mysql' );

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
define( 'AUTH_KEY',         '.c4M6ftk?8FPrX[><gHEnX5zcxgdF+kba/uzRii:AYC$?Dq&__Q?A2IL]?H(4~Wh' );
define( 'SECURE_AUTH_KEY',  'j5dci4j;9Ny*RW>BpAIRb-J[D_|p@)K^T4/|@:hCoP.Z+v*WGu!4Gr}=W/5^sgP6' );
define( 'LOGGED_IN_KEY',    'WT{P]Vxse)yiW.nd/#i`]7Yd@Q!O[GY=g`ZGX4la|s[v+]luk-FLbj[x22cZbLXN' );
define( 'NONCE_KEY',        'dm+L[B40p|OX%smOX*<BePu{tY0b6#!d{;Mx_:`CjR9S2/p>%7ky>c$-sbW)Q^WZ' );
define( 'AUTH_SALT',        '_mGh2*i7w)OD=>(Qa7X^p^M;]/PC-@,jJx^2HFTQGl#.t5ye+L7xs*^0Nol CCoH' );
define( 'SECURE_AUTH_SALT', 'B38-~k!UM/)|ghs`]s3f.R  f!iw+z+zb0+kfsj?j|Ww5J)IHm%+kkkJg+rn^Sj@' );
define( 'LOGGED_IN_SALT',   '~[spXbl~| QiEmG4(RpqHy^_J*V:oQUKVJDhf`]b+;u9a5+|KT*2%zi?l3mjuH9l' );
define( 'NONCE_SALT',       ',4QI0t{4u4On _!8=;)I!wLBqAb$pEr;{VkUv=l|ZHhA1BMQMFyWYbyEGGrK(~;:' );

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
