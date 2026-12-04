<?php

declare(strict_types=1);

// Loaded as auto_prepend_file at global scope before PHPUnit, in a separate
// PHP process from the unit test doubles and the installation script.
require_once __DIR__ . '/environment.php';
$integration = totalsmart_integration_environment();
if (defined('ABSPATH') || function_exists('add_filter') ||
    !is_file($integration['wp'] . '/.totalsmart-installed') ||
    hash_file('sha256', $integration['wp'] . '/wp-config.php') !== hash_file('sha256', __DIR__ . '/config.php')) {
  throw new LogicException('Integration bootstrap guard failed.');
}
$_SERVER['HTTP_HOST'] = 'totalsmart-ci.invalid';
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['SERVER_PROTOCOL'] = 'HTTP/1.1';
require $integration['wp'] . '/wp-load.php';

if ($wp_version !== '7.1.5' || !is_blog_installed() ||
    DB_NAME !== 'totalsmart_ci' || DB_HOST !== '127.0.0.1:' . $integration['port'] ||
    $wpdb->prefix !== 'ts_ci_' || get_option('stylesheet') !== 'origintheme' ||
    get_option('blogname') !== 'TOTALSMART CI' || get_option('home') !== WP_HOME ||
    get_option('active_plugins') !== [] ||
    !function_exists('ts_save_seo_meta_box') || !function_exists('ts_resolve_saved_seo_title') ||
    has_action('save_post', 'ts_save_seo_meta_box') === false ||
    has_filter('pre_get_document_title', 'ts_resolve_saved_seo_title') === false) {
  throw new LogicException('Real theme and isolated WordPress were not loaded.');
}
