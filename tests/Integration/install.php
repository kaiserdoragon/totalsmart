<?php

declare(strict_types=1);

require_once __DIR__ . '/environment.php';
$integration = totalsmart_integration_environment();

// Refuse to install against any existing tables, even in the CI database.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$connection = new mysqli($integration['host'], $integration['user'],
  $integration['password'], $integration['database'], $integration['port']);
$database = $connection->query('SELECT DATABASE() AS db, VERSION() AS version')->fetch_assoc();
if ($database['db'] !== 'totalsmart_ci' || !str_starts_with($database['version'], '8.0.46')) {
  throw new LogicException('Unexpected database name or MySQL version.');
}
if ($connection->query('SHOW TABLES')->num_rows !== 0) {
  throw new LogicException('Integration database must be empty before installation.');
}
printf("Isolated MySQL %s, empty database confirmed.\n", $database['version']);
$connection->close();

if (is_file($integration['wp'] . '/.totalsmart-installed') ||
    !is_file($integration['wp'] . '/wp-config.php') ||
    hash_file('sha256', $integration['wp'] . '/wp-config.php') !== hash_file('sha256', __DIR__ . '/config.php')) {
  throw new LogicException('Unexpected integration config or install marker.');
}
$_SERVER['HTTP_HOST'] = 'totalsmart-ci.invalid';
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['SERVER_PROTOCOL'] = 'HTTP/1.1';
define('WP_INSTALLING', true);
require $integration['wp'] . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/upgrade.php';
if (is_blog_installed() || $wp_version !== '7.1.5') {
  throw new LogicException('Unexpected WordPress installation state or version.');
}
wp_install('TOTALSMART CI', 'ci_admin', 'admin@example.invalid', false, '', wp_generate_password(32));
wp_installing(false);
update_option('active_plugins', []);
switch_theme('origintheme');
if (!is_blog_installed() || get_option('stylesheet') !== 'origintheme' ||
    get_option('home') !== WP_HOME || get_option('active_plugins') !== []) {
  throw new LogicException('WordPress installation or theme selection failed.');
}
if (file_put_contents(ABSPATH . '.totalsmart-installed', "isolated-ci\n") === false) {
  throw new LogicException('Could not write installation marker.');
}
echo "WordPress 7.1.5 installed and theme selected; plugins inactive.\n";
