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
define( 'DB_NAME', 'fiazadali' );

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
define( 'AUTH_KEY',         'SSFJ;gPi5hV~xr5m?l@WC0gF0Un}AuJ<R)yP^IBY4Tuj1tAf~8vU8#oS?o@ 6KRw' );
define( 'SECURE_AUTH_KEY',  'A:Dhyb&@ 1xp)gG~P%Frv]9MCfUKhYRkT.:a?m9>J]qT^UhOp>Q;zbm.O{_46{x7' );
define( 'LOGGED_IN_KEY',    '>p/<5X$ZwQ#k_5ZBB++U$N*8iY/jVn6sApfxhgwm>:`iNfjz+TEE0+>iRs@%/W`q' );
define( 'NONCE_KEY',        '.)BZ-,>tC`L&`xp_Q-FlA3{I>~_3Ec*p(:R={fvtAEO.g?-d[jktAe~ZzDFv^Fs-' );
define( 'AUTH_SALT',        'Ho,S9z5gSHn^h)<{6u~LHE-c8S62j3/9QG3^FBIJiZDN*g*d%zNP9J@^/ero_U.V' );
define( 'SECURE_AUTH_SALT', 's}l4{VkR-C$vb(}(vMm^(BDeC63x|Ana~s1N:UVd^*_aXikskK-Nlhry1*<W4Cwf' );
define( 'LOGGED_IN_SALT',   '12si,n@%B16g=G5X>Yb6$;6Bnn68rL.f.]^&FMO@MsC8,YG/slY Z][Nv=JE=B 5' );
define( 'NONCE_SALT',       '04@_M#=b{zy1e&c|nCmeSv{0eK~liU/{T ]hIb2(7]1OR3~}B`iDoL$`&j,t(g$*' );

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
