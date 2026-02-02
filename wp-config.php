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
define( 'DB_NAME', 'yupay' );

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
define( 'AUTH_KEY',         ') wYrV${i6oDcFf*v&*~|O@k1;Dm2(/c?p4UOM;rKw|V(hG;dZ anTxJA5I`jgU~' );
define( 'SECURE_AUTH_KEY',  '_93&lNBB^317`c{+<y!:;J~vkhRi<KrdL4&Px(tVabW5#[|(}k #vg4+$>wlTgWk' );
define( 'LOGGED_IN_KEY',    '%%Ij%fDbsE0$FEez%%3kur81:)4NZ8W6*_0B)am27l-?3@zt:,X+2;F<oKO~>c?b' );
define( 'NONCE_KEY',        'C-aO|x(EAUYyz^N`*uN;kn_fq]g_6AU#XH}nRI)hV)x|_w}_;Y<QjS9a#4qN=[Ob' );
define( 'AUTH_SALT',        'C8T^qruBs0#4b=(;J ByE-4[k/,|]^=[A;~{G7[X3.phBPKMZY&`2)VF5$B(AT4,' );
define( 'SECURE_AUTH_SALT', 'W#*%rC,pfyoRlp9&wKj_K&fB^{E}RWtKKZbvDvC7B{m(}3P=Z}-y=+ksm]bBolOR' );
define( 'LOGGED_IN_SALT',   '_ZM+!420jfJ*es`}t%dmPp.5Ai>h5bTk} G<>=Vv08}vVy+AX0 qaB}H53ExEYp%' );
define( 'NONCE_SALT',       '=^-z`B;tjdKwcEJqU!0dC?_@{}han0tER%1l_|;C,O>GJ!l]s |D024>[g0jqmFl' );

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
