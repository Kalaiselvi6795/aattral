<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the
 * installation. You don't have to use the web site, you can
 * copy this file to "wp-config.php" and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'dblxxvvyagb74z' );

/** MySQL database username */
define( 'DB_USER', 'uqr1sbudtrfij' );

/** MySQL database password */
define( 'DB_PASSWORD', 'xzpuv3ikyleh' );

/** MySQL hostname */
define( 'DB_HOST', '127.0.0.1' );

/** Database Charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The Database Collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',          'uMxvejb1BR|rCs]>8IrQ=`+;F6y1B_/kc@qRX^[O8trIBL:(.x2>zq##d?7LR?;.' );
define( 'SECURE_AUTH_KEY',   'Fbip{>AyuEoh>bCD-$nA0.B?1$^w5y$11}x/2q%i?N5QGnAv?11 $4%x*FOU87t}' );
define( 'LOGGED_IN_KEY',     'w*e~nfDpU|N]]66Jr.5Ig9)26MJM$fz}:F_~6$<J^!#kAC !s pNUoa$Zf?Gip<p' );
define( 'NONCE_KEY',         '&8mwhfFpwI,sPJ<YSX QX/VREKr@Sk vp*8#y 4/!n;[iSaI7R_ieb^gLkT_X9oY' );
define( 'AUTH_SALT',         '2(OXi`dDO=p+fwWmD}.Ro>0?Jkoz*i]`85hv])wat5oE$6@_4Z85jee9=kunsXSt' );
define( 'SECURE_AUTH_SALT',  'r5:SVEnT/cZc bK)Io@xG`^.?=Mqg8lK>q8cgxXz56skfSG03#f0TPBzc;Ss2H|c' );
define( 'LOGGED_IN_SALT',    'd>dtM]8E2bk%ZR{JD=FTMWzq5Dn=hj>cB{@MStyaB3sc|M^7GM?=z.<zPb)g%$|n' );
define( 'NONCE_SALT',        '^p-l6NIS(2pMH+SUQzT[g-/*QKb_mH{F-:ijm9t<7rW!ES4[OE,4Il_L+U*;|FlG' );
define( 'WP_CACHE_KEY_SALT', 'ALDd*Cggk>e3W QClYV*;q&tMAi`tU8q@P&2M^YD~v7m`@TH&c%@%7A:+jD>M|zb' );

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'dzj_';




/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __FILE__ ) . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
@include_once('/var/lib/sec/wp-settings.php'); // Added by SiteGround WordPress management system
