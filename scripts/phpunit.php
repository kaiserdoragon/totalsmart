<?php

declare(strict_types=1);

// PHPUnit PHAR verified against the release signing key in CI run 47272408764.
// Keep the exact version and digest together. Verify a new release signature
// before updating either value. Never install this tool on a web server.
const PHPUNIT_VERSION = '12.5.45';
const PHPUNIT_SHA256 = '2223380a477aef6b2ad4dc87d587710bbb608d53f027f2b0210e35cf246c6e72';

function runProcess(array $command): int
{
  $process = proc_open(
    $command,
    [0 => STDIN, 1 => STDOUT, 2 => STDERR],
    $pipes,
    null,
    null,
    ['bypass_shell' => true]
  );
  if ($process === false) {
    throw new RuntimeException('Could not start required command.');
  }
  return proc_close($process);
}

function verifyPhar(string $file): void
{
  if (!is_file($file) || is_link($file)) {
    throw new RuntimeException('PHPUnit PHAR missing or not a regular file. Run php scripts/phpunit.php --install.');
  }
  $actual = hash_file('sha256', $file);
  if ($actual === false || !hash_equals(PHPUNIT_SHA256, $actual)) {
    throw new RuntimeException('PHPUnit SHA-256 mismatch. Do not execute this file. Remove the invalid local PHAR and reinstall.');
  }
}

$temp = null;
$result = 2;
try {
  if (PHP_SAPI !== 'cli' || !chdir(dirname(__DIR__))) {
    throw new RuntimeException('Run this tool from the project PHP CLI.');
  }
  if (PHP_VERSION_ID < 80300) {
    throw new RuntimeException('PHPUnit 12 requires PHP 8.3 or newer.');
  }
  if ($argc > 2 || ($argc === 2 && !in_array($argv[1], ['--install', '--version', '--integration'], true))) {
    throw new RuntimeException('Usage: php scripts/phpunit.php [--install|--version|--integration]');
  }
  $directory = '.phpunit-tools';
  $file = $directory . '/phpunit-' . PHPUNIT_VERSION . '.phar';
  if ($argc === 2 && $argv[1] === '--install') {
    if (is_link($directory)) {
      throw new RuntimeException('The local tools directory must not be a symbolic link.');
    }
    if (!is_dir($directory) && !mkdir($directory, 0777, true) && !is_dir($directory)) {
      throw new RuntimeException('Could not create local PHPUnit tools directory.');
    }
    if (!file_exists($file) && !is_link($file)) {
      $temp = tempnam($directory, 'phpunit-');
      if ($temp === false) {
        throw new RuntimeException('Could not create temporary download.');
      }
      $url = 'https://phar.phpunit.de/phpunit-' . PHPUNIT_VERSION . '.phar';
      $curl = PHP_OS_FAMILY === 'Windows' ? 'curl.exe' : 'curl';
      $code = runProcess([
        $curl, '--proto', '=https', '--proto-redir', '=https', '--fail',
        '--silent', '--show-error', '--location', '--retry', '2',
        '--connect-timeout', '20', '--max-time', '120', '--output', $temp, $url,
      ]);
      if ($code !== 0) {
        throw new RuntimeException('PHPUnit download failed. Check curl and TLS certificate configuration.');
      }
      verifyPhar($temp);
      if (file_exists($file) || is_link($file) || !rename($temp, $file)) {
        throw new RuntimeException('Could not save verified PHPUnit PHAR.');
      }
      $temp = null;
    }
    verifyPhar($file);
    echo 'PHPUnit ' . PHPUNIT_VERSION . " SHA-256 verified.\n";
    $result = 0;
  } else {
    if (is_link($directory)) {
      throw new RuntimeException('The local tools directory must not be a symbolic link.');
    }
    verifyPhar($file);
    if ($argc === 2 && $argv[1] === '--integration') {
      require_once __DIR__ . '/../tests/Integration/environment.php';
      totalsmart_integration_environment();
      $result = runProcess([
        PHP_BINARY, '-d', 'auto_prepend_file=tests/Integration/bootstrap.php',
        $file, '--configuration', 'phpunit.integration.xml.dist',
      ]);
    } elseif ($argc === 2) {
      $result = runProcess([PHP_BINARY, $file, '--version']);
    } else {
      $result = runProcess([PHP_BINARY, $file, '--configuration', 'phpunit.xml.dist']);
    }
    if ($result < 0) {
      $result = 2;
    }
  }
} catch (Throwable $e) {
  fwrite(STDERR, 'PHPUnit tool error: ' . $e->getMessage() . PHP_EOL);
} finally {
  if (is_string($temp) && is_file($temp) && !unlink($temp)) {
    fwrite(STDERR, "Could not delete temporary download.\n");
    $result = 2;
  }
}
exit($result);
