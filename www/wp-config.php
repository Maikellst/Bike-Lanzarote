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
define( 'DB_NAME', 'Bike Lanzarote' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'tiger' );

/** Database hostname */
define( 'DB_HOST', 'database' );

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
define( 'AUTH_KEY',         '.TF`C-R-,=,^wfc;Y6CATzcF-p]`y2nnJ/|M+k{:%) ({%mF9@K}q1LG0[ sdzEV' );
define( 'SECURE_AUTH_KEY',  'F$$>n,+/O?>=]r$JjnAVK`VOZ3f;5H-2H*SDP7P<`%8RV`R/je/#LKBR-.F@;; ~' );
define( 'LOGGED_IN_KEY',    '3@TqrD/wP?ROC3Y+|]+WZ/F4;[dWS:f0s3D]a0=J9SGl:6[xMd-[zYc@L/EgQ}-_' );
define( 'NONCE_KEY',        'H#DVX>N$&VTy~qn?xdvOJDC7i$28ADn(|D~1r6uw?}1}HmTM](EUBG+4Kw5enNkO' );
define( 'AUTH_SALT',        'Fx5^U}g+TH7@WLJ847xA$^KwTn }T&U:-y8R8gn@)&_c[,[$-Ls|(M-me^x&YLd{' );
define( 'SECURE_AUTH_SALT', '7%P[*$WFR42tKH;2L83p)-mr1^ELHQSA{ -phw#)}d6{Qj#0p^SIaWOiW^r}p*6(' );
define( 'LOGGED_IN_SALT',   '3H}B3AUC qnioYD9_V+]>(^bjx=20GP5v+4@)I443OtJeGOFcJDBCo>6dXOQC}k`' );
define( 'NONCE_SALT',       'R7os;aT<{dw*l>;$UC>042T5(beHNnCoX<pV)bhZ_UEhg(!-5PsnD9&tj )M932@' );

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
