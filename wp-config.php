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
define( 'DB_NAME', 'u3399707_default' );

/** Database username */
define( 'DB_USER', 'u3399707_default' );

/** Database password */
define( 'DB_PASSWORD', 'H5IR1gNzD1N9j0Zx' );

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
define( 'AUTH_KEY',         '1bWlRWF45V8%Ntb=<F{Byam@PEJr$ZvP{21^faA<O@4/^cZ1[, >mjE_X<sxwGG_' );
define( 'SECURE_AUTH_KEY',  '==hLjDtl]82kU&*(f~B5o^m[aA9kxb24g)0V{^!ymB_UG[W{%F1;|#t;Z${0&kB<' );
define( 'LOGGED_IN_KEY',    'iFrIBA&`wN2IoZ_#g_19fIYo[d2]`9E3j/g30}KK!z~Jm<mSqP#o~EX#,>_%lhCa' );
define( 'NONCE_KEY',        'UthAax +d<AJa9[(N<,~qV(oW),aNMpOdjrs}$.,RByNBshR{]).79rEG=B9(06b' );
define( 'AUTH_SALT',        '|uw{#76[aI,q(L2rT4:41kYEwJSeK&czluB$F%x;mX3&c%ABuj|l~mJpOJ?wR4P|' );
define( 'SECURE_AUTH_SALT', 'O[U}S-yty81/ZRZbMnK{ocJD.MQ5V1!Q>?yE#={D:S*YBb7|ESoDi8nEv Ceqg?Z' );
define( 'LOGGED_IN_SALT',   'qvp?u12SX:tu$FXa<blop^&quPKMh5@Niqb7MVr+t3<;mG?6UbUfVq:4)eP/ 48H' );
define( 'NONCE_SALT',       '54@-xgV$qfnCtk}G<>mwF=[UziVqQP^(C2o/#pJ9X.o(% j)et<Z%J6M>DLq:5XU' );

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
