<?php

declare(strict_types=1);

// This suite is intentionally limited to a disposable GitHub-hosted runner.
// No caller-supplied DB host, name, account, password or WordPress path is accepted.
function totalsmart_integration_environment(): array
{
  if (PHP_SAPI !== 'cli' ||
      getenv('GITHUB_ACTIONS') !== 'true' ||
      getenv('RUNNER_ENVIRONMENT') !== 'github-hosted' ||
      getenv('TOTALSMART_INTEGRATION_TESTS') !== '1') {
    throw new LogicException('Integration tests require the dedicated GitHub-hosted CI job.');
  }
  $root = realpath(dirname(__DIR__, 2));
  $workspace = realpath((string) getenv('GITHUB_WORKSPACE'));
  if ($root === false || $root !== $workspace) {
    throw new LogicException('Unexpected integration workspace.');
  }
  $wp = $root . '/.wp-integration/wordpress';
  if (realpath($wp) !== $wp || !is_file($wp . '/wp-load.php')) {
    throw new LogicException('Isolated WordPress checkout missing.');
  }
  $port = filter_var(getenv('TOTALSMART_CI_DB_PORT'), FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1024, 'max_range' => 65535],
  ]);
  if ($port === false) {
    throw new LogicException('Dedicated MySQL service port missing.');
  }
  // Public, synthetic credentials for the ephemeral CI-only service.
  return [
    'wp' => $wp,
    'host' => '127.0.0.1',
    'port' => $port,
    'database' => 'totalsmart_ci',
    'user' => 'totalsmart_ci',
    'password' => 'disposable-ci-only',
    'prefix' => 'ts_ci_',
  ];
}
