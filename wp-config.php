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
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wpjewerly' );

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
define( 'AUTH_KEY',         'J8Qw5##.xGLUb)kP2uf!smLN<J]*X@|CtoxPO7lu)Gv)(jTH> d)HOz)r32:i]FF' );
define( 'SECURE_AUTH_KEY',  'gD~7`CL)h%CC|j&U6Z;59HK[1)>:kG}7GSjN5|GOqr{R)EV`OWM((hy6K]K,z;.:' );
define( 'LOGGED_IN_KEY',    'kKD+mp9Bz7%{XZ/bAJ2wjS/VQdz1lv@[U5&UcTT5gK^KT0_L9@7 D}K6o<M%lw.h' );
define( 'NONCE_KEY',        'xbiS3H_MnTq81=2ib?>N,W|K=W-Lsd[wSlATP&&JtEE8rn7gSW,(#.h-Y&y^8j|B' );
define( 'AUTH_SALT',        '+()W(|o|]_/?w3LRa.OipD|tl1R/t;o {G&G6i-;W09EM^Ups]mr&c(]GNH9=P*a' );
define( 'SECURE_AUTH_SALT', '*L8xyA$@dIzw^$;nsD6AHSgaM}umtb1vVP/tP*hU N8jR<po*_<~tpc=8Oiz4L;@' );
define( 'LOGGED_IN_SALT',   '.~,OK~9[V,bJrfV9F.XwPHr6! ]<D+NWigd0EJP0S1=JoF Y01(?oFeGhBmIXF_C' );
define( 'NONCE_SALT',       '8J%MPpYuZR.LiLFy}*)71Fl[z)i5[$VaZ{v@=KYZh{+Ci<WTE6zRcsXKS_dS`mNB' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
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
