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
 * @link https://codex.wordpress.org/Editing_wp-config.php
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'default' );

/** MySQL database username */
define( 'DB_USER', 'user' );

/** MySQL database password */
define( 'DB_PASSWORD', 'user' );

/** MySQL hostname */
define( 'DB_HOST', 'db' );

/** Database Charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The Database Collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

define( 'WP_MEMORY_LIMIT', '1024M' );

/**
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY', 'O5x:f($o*4xZFQ@QfS>.N*t%_MUG0-##$9j;V0$f_OKDEaB%TP7],1{)=K0]&#d;' );
define( 'SECURE_AUTH_KEY', 'VM?1|GqBaX^p,BL7C}!5%P0yy<&RE-z0aNm;c>9%bGW6jKe1Hc&zxTk5* mO[~E=' );
define( 'LOGGED_IN_KEY', '08kOry}oKu=Dr97<3%E^Pti7[JqvLy?,c~+#xnh/&g} totI4+)ogF?7(tA:B:L?' );
define( 'NONCE_KEY', 'hx-WeSMg,)Qe=W8O]S93:tvU755IX^=PRU|_MM&>ip+_F#vunX$VK#)iI2/F|--3' );
define( 'AUTH_SALT', '*$ws<__1=V`@h3~N}gumocT{v[k1l?UPu^l|@u+7mO 9>im<5 `1-4tdAN/LCB-I' );
define( 'SECURE_AUTH_SALT', 'JO+tQZzR6%+i+kRqyM>#5y}/}I-,{|;:#DG]|lJ3]TZ1Mp?LKS]aV>u,N,8>yB~b' );
define( 'LOGGED_IN_SALT', 'Ndx(A0(N&2&z5o29jI*n9.~W|*g0#$*1J.*L)k_Pqoc`NJ~[Ca@uikLisKbotG/:' );
define( 'NONCE_SALT', 'NoP;@Xy|<*OXkDnxl5z9}<VVM%b`&1|^vHtJ%Dsw).HH(.vi&nJwh#r}I(IXGZ(E' );
define( 'WP_CACHE_KEY_SALT', 'vjzVY1<-tmmnxL,}VGdiCa[dJ[H4gnE5^xJ P*OR<qzDOqnk)76-]qRQ+,a^6a8F' );

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wpyr_';

// Pass "https" protocol from reverse proxies
if ( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https' ) {
	$_SERVER['HTTPS'] = 'on';
}

/**
 * For Front-end Development Server to be served via @kanopi/pack
 */
define( 'KANOPI_DEVELOPMENT_ASSET_URL', 'https://theme-assets.' . getenv( 'VIRTUAL_HOST' ) );

/* Multisite */
define( 'DOMAIN_CURRENT_SITE', getenv( 'VIRTUAL_HOST' ) );



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __FILE__ ) . '/' );
}
