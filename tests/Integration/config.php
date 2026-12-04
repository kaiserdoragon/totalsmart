<?php

// Test fixture copied to the isolated WordPress checkout; never deploy.
require_once dirname(__DIR__, 2) . '/tests/Integration/environment.php';
$integration = totalsmart_integration_environment();
if (__DIR__ !== $integration['wp']) {
  throw new LogicException('Integration config is outside the disposable checkout.');
}
define('DB_NAME', $integration['database']);
define('DB_USER', $integration['user']);
define('DB_PASSWORD', $integration['password']);
define('DB_HOST', $integration['host'] . ':' . $integration['port']);
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATE', '');
$table_prefix = $integration['prefix'];

define('WP_HOME', 'http://totalsmart-ci.invalid');
define('WP_SITEURL', WP_HOME);
define('WP_ENVIRONMENT_TYPE', 'local');
define('WP_DEBUG', true);
define('WP_DEBUG_DISPLAY', true);
define('WP_DEBUG_LOG', false);
define('DISABLE_WP_CRON', true);
define('AUTOMATIC_UPDATER_DISABLED', true);
define('DISALLOW_FILE_MODS', true);
define('WP_HTTP_BLOCK_EXTERNAL', true);

// Preinitialize the real WordPress hooks before the core loads.
$GLOBALS['wp_filter']['pre_wp_mail'][PHP_INT_MAX][] = [
  'function' => static function () { return true; },
  'accepted_args' => 0,
];
$GLOBALS['wp_filter']['pre_http_request'][PHP_INT_MAX][] = [
  'function' => static function () { return new WP_Error('ci_http_blocked', 'HTTP disabled in integration tests.'); },
  'accepted_args' => 0,
];

if (!defined('ABSPATH')) {
  define('ABSPATH', __DIR__ . '/');
}
require_once ABSPATH . 'wp-settings.php';
