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
define( 'DB_NAME', 'prachidb' );

/** Database username */
define( 'DB_USER', 'prachidb 1' );

/** Database password */
define( 'DB_PASSWORD', 'rootal' );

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
define( 'AUTH_KEY',         'hSSYAaBCVNJrN}y*&Ic3Am#;JU O#74?09~xG4ukX2B{$2Wsbmlhek3lP7E*fs A' );
define( 'SECURE_AUTH_KEY',  '^R+@.!K3^,%tC,X1NU|jb!q,GE[lS{:)Gi74-0]KX;j<#pZ!F_j)17$>ht?}`*9S' );
define( 'LOGGED_IN_KEY',    'Q8e&ZQw/0>(wTiogNEE.UA-kc-Sx5hk=>D2qpxTjn-nar-%*|)Vko p5}#G)CWWe' );
define( 'NONCE_KEY',        '5KQx++0Yhv($>vwzG33cCS96B*m`1drE*6DmKEADB :11/8<y+Jpj4HX$/9DiFu`' );
define( 'AUTH_SALT',        'J4z*8gi6N~i]4WiCLg![!GQDNl Vz&>ttjcFOvj ~#Dk}U^g5]h;;:0,9>]iH>S(' );
define( 'SECURE_AUTH_SALT', 'JcH:7px!<6l$.#r0p3d4lBKdwJAE$J_aC6y5cukbE)$8hqGBGPHqN#!{YqDkNRIv' );
define( 'LOGGED_IN_SALT',   'zu+qclD6A*t54 kGA/=WHh#5}<8t);K/-|.1HBw0n$>H;&I`eA4D=931T!FY1g5i' );
define( 'NONCE_SALT',       'dNc+?Q.gD%~ryo85~7gN[j``[)%XSSD&|1.4z!v-r%Om@9ALjPpnXL`DUK-.M2>f' );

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

if ( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && strpos( $_SERVER['HTTP_X_FORWARDED_PROTO'], 'https' ) !== false ) {
	$_SERVER['HTTPS'] = 'on';
}

if ( ! empty( $_SERVER['HTTP_HOST'] ) ) {
	$tunnel_host = $_SERVER['HTTP_HOST'];
	if (
		preg_match( '/^[a-zA-Z0-9.-]+(?::\d+)?$/', $tunnel_host )
		&& stripos( $tunnel_host, 'localhost' ) !== 0
		&& strpos( $tunnel_host, '127.0.0.1' ) !== 0
	) {
		$tunnel_scheme = ( ! empty( $_SERVER['HTTPS'] ) && 'off' !== $_SERVER['HTTPS'] ) ? 'https' : 'http';
		define( 'WP_HOME', $tunnel_scheme . '://' . $tunnel_host . '/wordpress' );
		define( 'WP_SITEURL', $tunnel_scheme . '://' . $tunnel_host . '/wordpress' );
	}
}

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
