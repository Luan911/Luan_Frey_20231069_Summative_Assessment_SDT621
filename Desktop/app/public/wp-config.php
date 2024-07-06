<?php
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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', true);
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
define( 'AUTH_KEY',          'daXFg; Uz8?E1VN:{[p}oyv(li30&{vYf.uduDctL93O?<wvQynt>F[,5K)VhR&V' );
define( 'SECURE_AUTH_KEY',   'r~TTM&NN4#9O$QnRG?)U$q|nj2%9NmTc%^iE/+],0&oKwwT6dn.lT{L{;U{R0I[$' );
define( 'LOGGED_IN_KEY',     's&h!JG/DN2I{x3)c/aIwo2AN:$Iy%~;[/`eC.<4pqbPhj/jYy,BFBq}TbATQ0Dfp' );
define( 'NONCE_KEY',         'wxG<o}fieq-.c<?~@JU/a> Ow6?N-#wXi=!r?d!Vb[GXtDJ2P49h,JBE1!j#%9l6' );
define( 'AUTH_SALT',         'U|UZu|a>G$JiKB*Pk9{2xL<?zr1WkkpPy?IzVBjb:<|}s|q?Y~vT-!!Pg YZ_3])' );
define( 'SECURE_AUTH_SALT',  'k]cj{]Q[n2Jl,U<OfSQ/.)f@v]U:fC.yA BpGEeN0}}N0*mWP7s%~F7WfW+GO0k*' );
define( 'LOGGED_IN_SALT',    'Er?%A^bWe9sq9+^A23~B,XUcfvwD}[e4k90)*vi{tj[T1:h;+.H BW+{<I9J9+te' );
define( 'NONCE_SALT',        'f]Qd rb/WHCW_UmOmTVnvgK|1(-Q5CQvoF_{$zYCZ}6iV7OszqOR}P& q+6_61 _' );
define( 'WP_CACHE_KEY_SALT', '<64x-%~FzqQT&p}e41Pa8LO0JgG-yn{X1 V*(zhi}wl}/;Luf7&mrLanb5V3>Ond' );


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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
