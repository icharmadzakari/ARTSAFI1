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
define( 'DB_NAME', 'kngdom' );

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
define( 'AUTH_KEY',         '_UPypZtqC$x)LN8}lo:_AZ4~D;YoJReDWW&5byiIQ@v%P*8SJ(D]q]tlhVN? vOr' );
define( 'SECURE_AUTH_KEY',  'LkG{y)g^k-d+0j@*z.t=7w2|!(AP1a|)pXr?|(MMozZKTTq7z{rVIVI~(4.^sGRk' );
define( 'LOGGED_IN_KEY',    'w%@j2^Fax(QwjH5`6;JVF($-TVX<@KhQv$B6*=(G?v9Z$!{}P^:^snlSu=OcqwE8' );
define( 'NONCE_KEY',        'htH5/Di,OL6TsUKmcdfY)95C=u4bCtoLeK8,6RjU^u>Om.iO`CYT:`_IG`iJ.)Q6' );
define( 'AUTH_SALT',        'fAJv[sB&!LH~ZD4F=z.+{Cg9j6{#Q+}l~(M]%AmB.+im`gf+wSetxGeGhXm~x,de' );
define( 'SECURE_AUTH_SALT', ']:/fv;bB.p)jkGgP`fHnuS}l*Nzd-sv/(L}oMTz_!rce@s.2X)OL9NQ$<d-Ah8Me' );
define( 'LOGGED_IN_SALT',   'T;[Y*Kk%i9>i._nB}#w{V_nv@>)PB<oWi[ yuKC+PFcDS7QW32Z6.TnN7G_1dkC6' );
define( 'NONCE_SALT',       'cHls+]hEP(a`E+?lhwS-C%i/2{{[c}lF<;m.xVic~c?<p5gFQ7E1)+$6!sI!nYZ~' );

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
