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
define( 'DB_NAME', 'learnsphere' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',         'sF]t*Vb))&k:Fd6f&_W>2v_O )~z/U@_*g@&#Ht5M4I|+xV@v9Yz8/n%^*e(E#zq' );
define( 'SECURE_AUTH_KEY',  '&(K@rWmyWjR}53:Y~+68D>v&GOC5hnxhMcM9/&,Ut@kF%6FbFppP4N8l+K@B*DuM' );
define( 'LOGGED_IN_KEY',    ':FAO0&_3o %Lf6Z*nA>E5OkF::%aXl@V|~lqG3jf&^ %tE@8^RX(2UrneQ!nscKl' );
define( 'NONCE_KEY',        '@FSL8bYy.08Dk1#&(OYoBGP(q&h/0#n8m7CJW`SL0nB>5NCU<Jk(hEBp=y_o52gp' );
define( 'AUTH_SALT',        '8`U&2{]{=F%l9Wr&=@`tNtXz2M>x[w/cR/S( c_Z;f{ _S>]Koe`:I;+Ecb@TXuh' );
define( 'SECURE_AUTH_SALT', '0_eK3;]|^]j-2+$N4KXUXCN>$T+:a[%}gtySdv?fP%s];)6q>6ze9X.tdDB(+S5m' );
define( 'LOGGED_IN_SALT',   '8>p@-%oxXEgi#!V cK98~_=|WB!uu#j1XO9(JWI;we+)Z,k]IAmdB~H)dt-jahZr' );
define( 'NONCE_SALT',       'K!#4xgT#=MB+78wCX#h?yPN]7t9RI3}@Ki_AED4Wu8ahK*8Qs:&yT(faQxWS~#Mu' );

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
