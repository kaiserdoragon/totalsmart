<?php

if (!chdir(dirname(__DIR__))) {
  fwrite(STDERR, "Project directory not found.\n");
  exit(1);
}

$composer = getenv('COMPOSER_BINARY');
if ($composer === false || !is_file($composer)) {
  fwrite(STDERR, "Run this script with composer check.\n");
  exit(1);
}

$checks = [
  'lint' => [],
  'format:check' => ['--', '--report=summary'],
  'wpcs' => [],
  'phpstan' => [],
  'compatibility' => [],
];

$results = [];
foreach ($checks as $name => $args) {
  printf("\n=== %s ===\n", $name);
  $process = proc_open(
    [PHP_BINARY, $composer, '--no-interaction', 'run-script', $name, ...$args],
    [0 => STDIN, 1 => STDOUT, 2 => STDERR],
    $pipes
  );
  $results[$name] = $process === false ? 1 : proc_close($process);
}

$failed = 0;
echo "\n=== Check summary ===\n";
foreach ($results as $name => $code) {
  printf("%-16s %s (exit %d)\n", $name, $code === 0 ? 'PASS' : 'FAIL', $code);
  if ($code !== 0) {
    $failed++;
  }
}
printf("Checks: %d run, %d failed\n", count($results), $failed);
exit($failed === 0 ? 0 : 1);
