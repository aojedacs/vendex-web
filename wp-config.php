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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'wordpress' );

/** Database password */
define( 'DB_PASSWORD', '9YnmJpoq3DAidOXuUM94SOSTPiqxzRxpVxeoicOFqhnLw' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          '(+xh%K9O`@NlVlQKp6qM&Ue_Ub6g3?o&/}cVwt-5ac8~~xTz]4O=`008{&jM=f4?' );
define( 'SECURE_AUTH_KEY',   'KyHR3qrtD:{wJgx0Q#7!CX]jZ5y23;T!eg(_v}:ih@.KT!oF%ArFT$IS7jYY@~-@' );
define( 'LOGGED_IN_KEY',     'H>-}nHnX|q[K{2ad7{6!1)x>Dd,lHw8gf/Tn[V# WvnPip}m4e}!Mm(_VRS&ikS~' );
define( 'NONCE_KEY',         'Wfg ?!5n 7l9ZkPi{^$p-0Ku=i?_iJp0eG9mIKqJH8YI=IJt+IdI%5!GfKEW}XA^' );
define( 'AUTH_SALT',         'l@Y&&]T_xA7-rf$aZy>U+:K,+p|sAO(Ybj%;^1&/JX)qR Tqr!tgF{yN~GYFzr>s' );
define( 'SECURE_AUTH_SALT',  '@~}.-%2s@S_p`l93(NewjF>=YlY==13J~(v=SsLhP)3BCb++)+Sj&*]/9b]-_/GG' );
define( 'LOGGED_IN_SALT',    '[Cle$vk:Ap1v,p!d()osv,vlQ@r4GMq;,(?IE5CXs.[?Ys[Xz:hQ)0w77k0KW+1*' );
define( 'NONCE_SALT',        '=@oe)g!(BYqMC tM{iXmwb1q~3t|dxhzz* nP-:-rJh]M/&6D#pT~%B+vlv Z/Nm' );
define( 'WP_CACHE_KEY_SALT', 'Xo2871~c,:z<^{<ym+*q/F1].XnDvl51o?]sA#6/TB|;<rc/PIA#CHW6M/zt3^&b' );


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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
