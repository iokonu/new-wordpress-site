<?php
/**
 * Production Configuration for WordPress
 *
 * INSTRUCTIONS:
 * 1. Copy this file to wp-config.php on your production server
 * 2. Update the database credentials below
 * 3. Update WP_HOME and WP_SITEURL with your production domain
 */

// ** Database settings - UPDATE THESE WITH YOUR PRODUCTION VALUES ** //
define( 'DB_NAME', 'YOUR_PRODUCTION_DB_NAME' );
define( 'DB_USER', 'YOUR_PRODUCTION_DB_USER' );
define( 'DB_PASSWORD', 'YOUR_PRODUCTION_DB_PASSWORD' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// ** WordPress URL settings - UPDATE WITH YOUR DOMAIN ** //
define( 'WP_HOME', 'https://yourdomain.com' );
define( 'WP_SITEURL', 'https://yourdomain.com' );

// ** Security: Force HTTPS ** //
define( 'FORCE_SSL_ADMIN', true );
if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
    $_SERVER['HTTPS'] = 'on';
}

/**
 * Authentication unique keys and salts.
 * Keep these from your development config or generate new ones
 */
define( 'AUTH_KEY',         '=H6#p1V%@*2@`9#]Lm7AT2e9iUpXxwWpi`OcfMCYUSTiuuDOeRHveRQD)6ej(TL{' );
define( 'SECURE_AUTH_KEY',  'e{qE}eO&@,sjJiZ3QI$S X>Fg<#@OhdUv9zj#>L2oaJ?8&qwh7H3(x|E*Aig@oRD' );
define( 'LOGGED_IN_KEY',    'MP91Yi{LnBuDL9+lQ7R5;zVssH9]daY(T8>}t5zn5%vEsxUR$hpKb}#zA[iq^o<I' );
define( 'NONCE_KEY',        '(~+YP$ -a0a-Q8.WjR!HuPSY24c/RGb0B(t;J6z8;Md2NLTB+$`ha?m(}j9xSKJ:' );
define( 'AUTH_SALT',        'hKCw{`M:dDd(MRB=LBY.vMi:_9$ >7TzpF*.~;?h,VpI5A;K5hL<#{=fjuaAIPs;' );
define( 'SECURE_AUTH_SALT', 'v%?TwDg}=+.Tp>w7JqS@n8MwT{.i2ogb*qz*/jvy81v#llV1]MU~+)D#Y7s0j4zG' );
define( 'LOGGED_IN_SALT',   's:KxH1+{/PMjo4|,olavZ x`ap#)OF^(vAX8x9T_x=G*qQ5_<e+SHjb]=J`|}ve?' );
define( 'NONCE_SALT',       'wK(TDkDWaZHFGux] K ~d;X:;193?$j4AR[M-Z5?I;>wdV ]R#cx:lye3Q3ml0s3' );

// ** WordPress database table prefix ** //
$table_prefix = 'wp_';

// ** Production settings ** //
define( 'WP_DEBUG', false );
define( 'WP_DEBUG_LOG', false );
define( 'WP_DEBUG_DISPLAY', false );
@ini_set('display_errors', 0);

// ** File permissions ** //
define('FS_METHOD', 'direct');
define('FS_CHMOD_DIR', (0755 & ~ umask()));
define('FS_CHMOD_FILE', (0644 & ~ umask()));

// ** Performance optimizations ** //
define('WP_POST_REVISIONS', 5);
define('AUTOSAVE_INTERVAL', 300);
define('WP_CACHE', true);
define('COMPRESS_CSS', true);
define('COMPRESS_SCRIPTS', true);
define('CONCATENATE_SCRIPTS', true);
define('ENFORCE_GZIP', true);

// ** Security hardening ** //
define('DISALLOW_FILE_EDIT', true);
define('DISALLOW_FILE_MODS', false);

/* That's all, stop editing! Happy publishing. */

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
