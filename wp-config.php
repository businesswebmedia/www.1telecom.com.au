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
define( 'DB_NAME', '1telecom' );

/** Database username */
define( 'DB_USER', '1telecom' );

/** Database password */
define( 'DB_PASSWORD', 'mano8oPzC8uxxMyrrkUv' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1:3306' );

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
define( 'AUTH_KEY',          '~fOX/RT!mu*cmIa/ZnmMH1>#|lAw1o:o%GH),1SxgTKyW!CIZzRoJ<p]Q=%FQOR#' );
define( 'SECURE_AUTH_KEY',   'xu|9MdTp>Z*+ 3aX)F%g%{ c-&+5EAZh_5JN*-4GPvtV@i;Xq1fYEbBf.j(3A<`F' );
define( 'LOGGED_IN_KEY',     '{$UE]+LIm?>J.vR(;6e{y:WQ<TyXOU=3/4-T>d7{BO3FC.0g]DK=0&n`7UIX<]d>' );
define( 'NONCE_KEY',         'MgO3>fBJ?;lu(B>tByV%@q*Qf1!y;A(o:0Z50!x#Y2Y9gx{If}KY|]O?I@Oop]56' );
define( 'AUTH_SALT',         'mdD<M[g%ZJTgvn5_r|k UQEwq72RMCvK2)}0-;K;p3h/&]-B5oxpt/-}{l?M3Tws' );
define( 'SECURE_AUTH_SALT',  'fI,.}XfX0l,fiuI*l5NyJIl<[JIclspQ>I;F(7%=Z2;9qyE8-<O;]iJk_cCSpjai' );
define( 'LOGGED_IN_SALT',    'JaC8oe)%nBNr;dAQ:fS/.LW;WD5{@B#Z]lRz_}9R9gf2!6;mIV F(1s^]G(lL,~k' );
define( 'NONCE_SALT',        '=m7A-!PmlzJ1v& }l/|gaLszJ?P1/V~~Jg=t<M-^^@qhNjsk,*0CCrTFl Vc;B6C' );
define( 'WP_CACHE_KEY_SALT', 'M<QYl%`$f0D>82JEPDE46;004lAO)&5(=!cnvx*d7pnqF]k=w8-#5y5).L-rCAwW' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'SERVMASK_PREFIX_';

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
define( 'WP_DEBUG', true );


/* Add any custom values between this line and the "stop editing" line. */



define( 'FS_METHOD', 'direct' );
define( 'WP_DEBUG_DISPLAY', false );
define( 'WP_DEBUG_LOG', true );
define( 'CONCATENATE_SCRIPTS', false );
define( 'AUTOSAVE_INTERVAL', 600 );
define( 'WP_POST_REVISIONS', 5 );
define( 'EMPTY_TRASH_DAYS', 21 );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
