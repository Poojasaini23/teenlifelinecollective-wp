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
define( 'DB_NAME', 'u521485282_PXres' );

/** Database username */
define( 'DB_USER', 'u521485282_WJ8OS' );

/** Database password */
define( 'DB_PASSWORD', 'QsO4PPb0ur' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          'd/tB1OLh;i>I8nS7vY!Eo{pRk@:VeNV`nDbfk/kCrnv#N~t=5$!&&Zde%:9:8$e+' );
define( 'SECURE_AUTH_KEY',   '/eVK+*@I9vltCTQM`O8FsuDcV>CviSU;aj4Yd>AT*f1)u 6^#_G5ZkrYmY--%v}h' );
define( 'LOGGED_IN_KEY',     'XkD2SX0]2e4@Uo)wXs 5.OXUi~2!2g+W+lEO-eI1/!0Eo>O($VjUw&;{uLIg+DJ!' );
define( 'NONCE_KEY',         '+=w&>M@_@3$mi#T`Rx#cNtnb=ci7?!.dc.8chlS6L+lRX|uUcC%BZYWL7(T9@azm' );
define( 'AUTH_SALT',         'O0`drqpb%n&-[w<UPG;B<UtzzbW{t5.p[$Xb(88Ew6=?Z2F_|)P7) )>DY5!Iww|' );
define( 'SECURE_AUTH_SALT',  'n2ibDL,c.#UbM$|-tfGvfrH:+<O!k:paj4%[1H16<h1r#(Jkseh%qy)^.)MpbbJ2' );
define( 'LOGGED_IN_SALT',    'yijD27Da&zI_uS},^xE5xJWyL!CH7k6=%N`k[Qg<ltJ>n?fCc@t;+1^8rroJ/0wD' );
define( 'NONCE_SALT',        'Km^Ai#XPRcT_$i4@zlNvSn[k~7RlnlScz9wJ+$.l1W%<xc8XU?KH7>HzmLdQSxN0' );
define( 'WP_CACHE_KEY_SALT', '_6oN.9Kn{s2d,w1P yG^KRG0B,]-0Y pmX275S92j(QXu,af|d05p=U~gX>.P6W8' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'aso_';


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', 'fafd5c75feff64f91e1a3db88d216efe' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
