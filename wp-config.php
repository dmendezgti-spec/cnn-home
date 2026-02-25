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
define( 'DB_NAME', 'cnnchile' );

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
define( 'AUTH_KEY',         'g3/<T;s2j8mWoEJu6Y_G)ua`Fu~cc3ty@O6ar9T`&p/VI6824!yp a_;@%;DT,Dq' );
define( 'SECURE_AUTH_KEY',  'Rz!,`),YK+FBSKmecoC/J.)]PFf6`y%Gl-N2NP3/3xfqchn8v}?E Ebg]SqCcw0Q' );
define( 'LOGGED_IN_KEY',    '_~.ZPbE 5YV,6831g|*{Vv?@!|fwixqT&:T6~^xs+f+nFM$!I_:(U[aO; )N=npH' );
define( 'NONCE_KEY',        '~tDFp@%I&;mo@IF@iVZBQ=L=aUWpT/6,-7l_mY`hn[EpUImx<$QT4Rg:u%G-<{h>' );
define( 'AUTH_SALT',        ')H13`sy2D[NnuI[Nux5TlH9]Z#mc>)4J7y;cKZwGbe$+@Ht>RQf#m=8$.93K>Ajn' );
define( 'SECURE_AUTH_SALT', '~f)eU9>[0A?$f@x?dX,E[:p#lp,5p~IWKk%y6U7$e6Ig>BeP/N+!%8|ldy*yk,4$' );
define( 'LOGGED_IN_SALT',   'X@%SqDnS8LftdzqUlT`}JxYKi>A.K)WLi=8)=@j{<vE=Dp2EKcm&l_cp{9+*8,@s' );
define( 'NONCE_SALT',       'T5EC}gqg{9v6Q)AE)O;5]=n FA22RfL.q}gVa,<[#joMAP?N0Q4Z(},g+9UY_4~7' );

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

// define( 'WP_HOME', '' );
// define( 'WP_SITEURL', '' );

define( 'WP_AUTO_UPDATE_CORE', false );
define('WP_POST_REVISIONS', 3);

$_SERVER['HTTPS'] = 'on';

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
