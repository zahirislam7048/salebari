<?php
/* Loaded first by every PHP entry point (admin pages, api/*.php, install.php). */

define('APP_ROOT', dirname(__DIR__));
define('SB_VERSION', '1.0.0');

require APP_ROOT . '/config.php';

if (SHOW_ERRORS) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
}

mb_internal_encoding('UTF-8');
if (function_exists('date_default_timezone_set')) {
    date_default_timezone_set('Asia/Dhaka');
}

require APP_ROOT . '/app/db.php';
require APP_ROOT . '/app/i18n.php';
require APP_ROOT . '/app/helpers.php';
require APP_ROOT . '/app/auth.php';
require APP_ROOT . '/app/upload.php';
require APP_ROOT . '/app/migrate.php';
require APP_ROOT . '/app/layout.php';
require APP_ROOT . '/app/extra_categories.php';
require APP_ROOT . '/app/seo.php';
require APP_ROOT . '/app/locations.php';
require APP_ROOT . '/app/stats.php';
require APP_ROOT . '/app/security.php';
require APP_ROOT . '/app/property_pages.php';
require APP_ROOT . '/app/property_data.php';
require APP_ROOT . '/app/guide_data.php';
require APP_ROOT . '/app/guide_data_outer.php';
require APP_ROOT . '/app/guide_data_outer2.php';
require APP_ROOT . '/app/aplus_content.php';
require APP_ROOT . '/app/category_keywords.php';
require APP_ROOT . '/app/category_lsi.php';
require APP_ROOT . '/app/category_attributes.php';
require APP_ROOT . '/app/category_content.php';
require APP_ROOT . '/app/page_content.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'path'     => base_path() . '/',
    ]);
    session_name('salebari');
    session_start();
}

/* Bring the schema up to date before any page queries it (no-op once current). */
installed();

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

/* Before the database exists, admin pages redirect to the installer. */
function installed(): bool
{
    static $ok = null;
    if ($ok !== null) {
        return $ok;
    }
    $ok = (db_ok() && table_exists('settings'));
    if ($ok) {
        auto_migrate();
        ensure_contact_numbers();
        ensure_contact_email();
        ensure_name_slugs();
        ensure_extra_categories();
        ensure_category_icons();
        ensure_category_url_slugs();
        ensure_price_numbers();
        ensure_property_fields();
    }
    return $ok;
}

/** setting('hero_sub', 'en') / setting('hero_sub', 'bn') */
function setting(string $key, string $lang = 'en', string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        if (installed()) {
            foreach (rows('SELECT k, v_en, v_bn FROM settings') as $r) {
                $cache[$r['k']] = $r;
            }
        }
    }
    if (!isset($cache[$key])) {
        return $default;
    }
    $v = field('v', $cache[$key], $lang);
    return $v === '' ? $default : $v;
}
