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
define( 'DB_NAME', 'wp_project' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',         'Cw%jK/?W=tBlIGBP@&]yq,.{7]r~Nx(/9fynowu2[j>DT[OZNg3>a`HYuWpEFxs~' );
define( 'SECURE_AUTH_KEY',  'jzbX$U|{dLIv!k$4v%(LNBAmcZ~<(h%g:>wZ+ roS^3vE7*siQ TSWF*q U,amDM' );
define( 'LOGGED_IN_KEY',    'jH]5_j#%ige1t! 8&eY@m5yD |~kRU7AwW)3j]aCjS]QvemG4j;6>N-+S6o<Q> 2' );
define( 'NONCE_KEY',        'T.udg(lMCL@]0Wk<*)V$zTecR&-{-h>>lcfGT1f*yJ~+nbh-|:XVZ 1h[r!6HP7l' );
define( 'AUTH_SALT',        '=p:)%Hl}KpaUS1m6C*.sfyp=sF#5E#0eT$^NqnL?C{b!_rCy*=`ZrU$h+z7!pQb~' );
define( 'SECURE_AUTH_SALT', 'I8<>``4j3:LWYAIgDkJDJ},(_0Q/D]v^?g](RqwPK<rq3r|;7Zm=K* e]$dFxB0:' );
define( 'LOGGED_IN_SALT',   'NhPyN7PAb)~h{^^%C(ZcHx<b0mB?Cc8,$e$8])n>tJq(4Cv4fT{zfB(W}BH/>>`c' );
define( 'NONCE_SALT',       'IC)[TJzDMS92V(x4}UPag_BK0$jN1Vjo925Hejz]4J!3#[?UctrNqrca5h9;N?K/' );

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
