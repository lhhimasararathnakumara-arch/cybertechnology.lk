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
define( 'DB_NAME', 'cybertechnology.lk' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', '' );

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
define( 'AUTH_KEY',         'yCE1YjVq>-DS3~f7=::J8#K(6ZEmd$M&ViH:~iCY`]t-m(u/Gr<x6oek:V?NZq#C' );
define( 'SECURE_AUTH_KEY',  'EfCkdQ#L11m1`CFT?mwFHh iw<1Kp*[GU?^yja]7B_3CyPZ|AOnNB[0~8eTEy=)9' );
define( 'LOGGED_IN_KEY',    'k;#o%Uqvr]$/$|m]7E(@Zc|*)a;z OB$,|&T{Dwh~E8gGIn4_ZsI@W2YtE=A^6>;' );
define( 'NONCE_KEY',        'z%h1R3Ll]Id?w^mXc8.KvQ~l(w*oZxJNV/,j.^;L+l_8KfO0R%ixCm!:{|-0^U%H' );
define( 'AUTH_SALT',        '^ABIZfXNE{#^s:vXy#L6~`^/j[VfoGQ_X_C+WeIiHp0QTA#Rtbc :65;n5kfOo)*' );
define( 'SECURE_AUTH_SALT', 'l6tNe27[y5gVHS!_bKkfK;9I7QXv~(NfFwCn;R70$I2aVRhmsPL!mG7bS;SF`h6X' );
define( 'LOGGED_IN_SALT',   'q&y{2tP:e#Z^<_:v<UsLNPE1v%|`?Ld0Ri~wV{UKaniVIc]#[ATEO-Co0*&SX=x)' );
define( 'NONCE_SALT',       '1lQYAY,vVQ,Z;W!~#}iIkXO-M3;k&k3^ac.gebQk/Epud:ftYm/4S42n37|grl{_' );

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
define( 'WP_MEMORY_LIMIT', '512M' );
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
/* Add any custom values between this line and the "stop editing" line. */
define('WP_HOME','http://cybertechnology.lk');
define('WP_SITEURL','http://cybertechnology.lk/wordpress');

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
