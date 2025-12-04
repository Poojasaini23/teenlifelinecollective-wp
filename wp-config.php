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
define( 'DB_NAME', 'sql_staging_tlc' );

/** Database username */
define( 'DB_USER', 'sql_staging_tlc' );

/** Database password */
define( 'DB_PASSWORD', '55055ad7028c2' );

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
define( 'AUTH_KEY',         'J8PgasN4!a?}Wn5+D{v2ja<x?P,(TVa7D[YPSk>^*B($44ZoT*TG<</#F>nvJ]7o' );
define( 'SECURE_AUTH_KEY',  'THgCh#$QE$~P(}[?{S4kjUT=RVnI)1!9lDb1i29K1lbp{i>k%Ixt=HH{&3ZbRxae' );
define( 'LOGGED_IN_KEY',    '2e`j@Z; QRAI 7jS0NHoG04xQBHt7i53/hP>+7v*2Cjxp%`a6&S>;2R6n}SaN@_F' );
define( 'NONCE_KEY',        '>+3.Z8dO^k1@@obY)|S6#dTMFf%Q<fT8cU%-R~)^N^*IL9{koZtbh.i,PT3mHX^b' );
define( 'AUTH_SALT',        'gsX+o6YGU^m#@V&ImeFOHM/_vdmQ|^aRwqZc T^l8E *CVkeyC}wk1w,i}JLf#4p' );
define( 'SECURE_AUTH_SALT', 'R&2dVu*Da>YXNKjdv8k-eP3n;a }#=]Oafu*AoD/AgpxW`+>`K^Y1CBko!o(4&+k' );
define( 'LOGGED_IN_SALT',   '@}TQOOEKolc_<L6u(_e)ya,Y0sAh:&v]jxV#,awR$7i.lHH*QA,5WQ,}<xaA&KsI' );
define( 'NONCE_SALT',       'm9&Aq0uARc5iJk[PZE4XSe4r0z?Mi/MKL|tZB-kef2yLcz]U>w+L?w(&9N~f,OS4' );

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
$table_prefix = 'aso_';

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
