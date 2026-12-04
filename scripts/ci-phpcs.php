<?php

// CI only: check PHPCS reports without hiding processing errors.
// Existing debt limits come from the first successful Linux scan (02301f2).
// Do not raise these limits just to pass CI.
function readReport(string $json): array {
  $report = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
  if (!is_array($report) || !is_array($report['totals'] ?? null) ||
      !is_array($report['files'] ?? null)) {
    throw new RuntimeException('Invalid PHPCS JSON report.');
  }
  $totals = ['errors' => 0, 'warnings' => 0, 'fixable' => 0];
  foreach ($report['files'] as $path => $file) {
    if (!is_string($path) || !is_array($file) ||
        !is_array($file['messages'] ?? null)) {
      throw new RuntimeException('Invalid PHPCS file report.');
    }
    $counts = ['errors' => 0, 'warnings' => 0];
    foreach ($file['messages'] as $message) {
      if (!is_array($message) ||
          !in_array($message['type'] ?? null, ['ERROR', 'WARNING'], true) ||
          !is_bool($message['fixable'] ?? null)) {
        throw new RuntimeException('Invalid PHPCS diagnostic.');
      }
      $kind = $message['type'] === 'ERROR' ? 'errors' : 'warnings';
      $counts[$kind]++;
      $totals[$kind]++;
      $totals['fixable'] += (int) $message['fixable'];
    }
    foreach ($counts as $key => $value) {
      if (($file[$key] ?? null) !== $value) {
        throw new RuntimeException('Inconsistent PHPCS file counts.');
      }
    }
  }
  foreach ($totals as $key => $value) {
    if (($report['totals'][$key] ?? null) !== $value) {
      throw new RuntimeException('Inconsistent PHPCS totals.');
    }
  }
  return $report;
}

function evaluateReport(int $code, array $totals, int $maxErrors, int $maxWarnings): int {
  if (!in_array($code, [0, 1, 2], true)) {
    throw new RuntimeException('PHPCS processing error (exit ' . $code . ').');
  }
  $hasFindings = $totals['errors'] + $totals['warnings'] > 0;
  if (($code === 0) === $hasFindings) {
    throw new RuntimeException('PHPCS exit code does not match diagnostics.');
  }
  return $totals['errors'] > $maxErrors || $totals['warnings'] > $maxWarnings ? 1 : 0;
}

function checkProcessOutput(string $output): void {
  $output = trim($output);
  if ($output === '') {
    return;
  }
  // PHPCS 3.13.6 emits its normal timing line even with --report-file.
  if (preg_match('/\ATime: [0-9A-Za-z., ]+; Memory: [0-9]+(?:\.[0-9]+)?[KMGT]?B\z/', $output) !== 1) {
    throw new RuntimeException('Unexpected PHPCS output outside JSON report.');
  }
}

function selfTest(): void {
  $message = ['type' => 'ERROR', 'fixable' => true];
  $report = [
    'totals' => ['errors' => 1, 'warnings' => 0, 'fixable' => 1],
    'files' => ['theme/example.php' => [
      'errors' => 1, 'warnings' => 0, 'messages' => [$message],
    ]],
  ];
  $cases = [
    'clean report' => [0, ['errors' => 0, 'warnings' => 0], 1, 0, 0],
    'within limit' => [2, ['errors' => 1, 'warnings' => 0], 1, 0, 0],
    'error increase' => [1, ['errors' => 2, 'warnings' => 0], 1, 0, 1],
    'warning increase' => [1, ['errors' => 0, 'warnings' => 1], 1, 0, 1],
    'processing error' => [3, ['errors' => 1, 'warnings' => 0], 1, 0, 2],
    'nonzero without findings' => [1, ['errors' => 0, 'warnings' => 0], 1, 0, 2],
    'zero with findings' => [0, ['errors' => 1, 'warnings' => 0], 1, 0, 2],
  ];
  $passed = 0;
  foreach ($cases as $name => [$code, $totals, $errors, $warnings, $expected]) {
    try {
      $actual = evaluateReport($code, $totals, $errors, $warnings);
    } catch (RuntimeException $e) {
      $actual = 2;
    }
    if ($actual !== $expected) {
      throw new RuntimeException('Self-test failed: ' . $name);
    }
    echo "PASS: $name\n";
    $passed++;
  }
  readReport(json_encode($report, JSON_THROW_ON_ERROR));
  echo "PASS: valid JSON report\n";
  $passed++;
  $report['totals']['errors'] = 0;
  foreach (['inconsistent totals' => json_encode($report, JSON_THROW_ON_ERROR),
            'invalid JSON' => '{invalid',
            'missing report fields' => '{}'] as $name => $json) {
    $rejected = false;
    try {
      readReport($json);
    } catch (JsonException | RuntimeException $e) {
      $rejected = true;
    }
    if (!$rejected) {
      throw new RuntimeException('Self-test failed: ' . $name);
    }
    echo "PASS: $name\n";
    $passed++;
  }
  foreach (['empty process output' => '', 'normal timing output' => "Time: 497ms; Memory: 24MB\n"] as $name => $output) {
    checkProcessOutput($output);
    echo "PASS: $name\n";
    $passed++;
  }
  $rejected = false;
  try {
    checkProcessOutput("Warning: example\nTime: 497ms; Memory: 24MB\n");
  } catch (RuntimeException $e) {
    $rejected = true;
  }
  if (!$rejected) {
    throw new RuntimeException('Self-test failed: unexpected process output');
  }
  echo "PASS: unexpected process output\n";
  $passed++;
  printf("Self-tests: %d passed\n", $passed);
}

$limits = [
  'format' => ['phpcs-format.xml', 5515, 0],
  'wpcs' => ['phpcs.xml.dist', 3, 5],
];

$temp = null;
$result = 2;
try {
  if ($argc === 2 && $argv[1] === '--self-test') {
    selfTest();
    $result = 0;
  } else {
    if ($argc !== 2 || !isset($limits[$argv[1]])) {
      throw new RuntimeException('Usage: php scripts/ci-phpcs.php format|wpcs|--self-test');
    }
    if (!chdir(dirname(__DIR__)) || !is_dir('theme') || !is_file('vendor/bin/phpcs')) {
      throw new RuntimeException('Project or PHPCS is missing.');
    }
    [$standard, $maxErrors, $maxWarnings] = $limits[$argv[1]];
    $temp = tempnam(sys_get_temp_dir(), 'ts-ci-phpcs-');
    if ($temp === false) {
      throw new RuntimeException('Could not create temporary report.');
    }
    $process = proc_open(
      [PHP_BINARY, 'vendor/bin/phpcs', '--standard=' . $standard, '--no-cache',
       '--report=json', '--report-file=' . $temp],
      [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['redirect', 1]],
      $pipes
    );
    if ($process === false) {
      throw new RuntimeException('Could not start PHPCS.');
    }
    fclose($pipes[0]);
    $output = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    $code = proc_close($process);
    if ($output === false) {
      throw new RuntimeException('Could not read PHPCS output.');
    }
    if (trim($output) !== '') {
      echo $output, PHP_EOL;
    }
    checkProcessOutput($output);
    if (!in_array($code, [0, 1, 2], true)) {
      throw new RuntimeException('PHPCS processing error (exit ' . $code . ').');
    }
    $json = file_get_contents($temp);
    if ($json === false) {
      throw new RuntimeException('Could not read PHPCS report.');
    }
    $report = readReport($json);
    $totals = $report['totals'];
    foreach ($report['files'] as $path => $file) {
      printf("%s: %d errors, %d warnings\n", $path, $file['errors'], $file['warnings']);
    }
    printf("PHPCS exit: %d\nErrors: %d (limit %d)\nWarnings: %d (limit %d)\n",
      $code, $totals['errors'], $maxErrors, $totals['warnings'], $maxWarnings);
    $result = evaluateReport($code, $totals, $maxErrors, $maxWarnings);
    if ($result === 1) {
      echo "Result: FAIL - diagnostic limit exceeded\n";
    } elseif ($totals['errors'] + $totals['warnings'] > 0) {
      echo "Result: WITHIN DEBT LIMIT - existing findings are not a clean scan\n";
      echo "::warning::PHPCS findings remain within the provisional CI debt limit.\n";
    } else {
      echo "Result: CLEAN\n";
    }
  }
} catch (Throwable $e) {
  fwrite(STDERR, 'CI PHPCS error: ' . $e->getMessage() . PHP_EOL);
} finally {
  if (is_string($temp) && is_file($temp) && !unlink($temp)) {
    fwrite(STDERR, "Could not delete temporary report.\n");
    $result = 2;
  }
}
exit($result);
