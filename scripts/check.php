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
  'wp:deprecated' => [],
];

$results = [];

foreach ($checks as $name => $args) {
  printf("\n=== %s ===\n", $name);

  $process = proc_open(
    [PHP_BINARY, $composer, '--no-interaction', 'run-script', $name, ...$args],
    [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['redirect', 1]],
    $pipes,
    null,
    null,
    ['blocking_pipes' => true]
  );

  if ($process === false) {
    $results[$name] = 1;
    fwrite(STDERR, "Could not run: $name\n");
    continue;
  }

  fclose($pipes[0]);
  $read = fpassthru($pipes[1]);
  fclose($pipes[1]);
  $code = proc_close($process);

  if ($read === false) {
    fwrite(STDERR, "Could not read output: $name\n");
    $code = $code === 0 ? 1 : $code;
  }

  $results[$name] = $code;
}

// 検査結果の集計
$failed = 0;

echo "\n=== Check summary ===\n";

foreach ($results as $name => $code) {
  printf(
    "%-16s %s (exit %d)\n",
    $name,
    $code === 0 ? 'PASS' : 'FAIL',
    $code
  );

  if ($code !== 0) {
    $failed++;
  }
}

printf(
  "Checks: %d run, %d failed\n",
  count($results),
  $failed
);

// 一括検査の終了コード
exit($failed === 0 ? 0 : 1);
