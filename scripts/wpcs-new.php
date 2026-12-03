<?php

// WPCS baseline comparison. This script does not modify the theme or baseline.
// Exit 0: no unmatched diagnostics; 1: review required; 2: processing error.

function runCommand(array $command): array {
  $process = proc_open(
    $command,
    [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['redirect', 1]],
    $pipes,
    null,
    null,
    ['blocking_pipes' => true]
  );
  if ($process === false) {
    throw new RuntimeException('Could not start: ' . $command[0]);
  }
  fclose($pipes[0]);
  $output = stream_get_contents($pipes[1]);
  fclose($pipes[1]);
  $code = proc_close($process);
  if ($output === false) {
    throw new RuntimeException('Could not read process output.');
  }
  return [$code, $output];
}

function readJson(string $file): array {
  if (!is_file($file) || !is_readable($file)) {
    throw new RuntimeException('Required JSON file is missing or unreadable.');
  }
  $json = file_get_contents($file);
  if ($json === false) {
    throw new RuntimeException('Could not read JSON.');
  }
  $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
  if (!is_array($data)) {
    throw new RuntimeException('Invalid JSON structure.');
  }
  return $data;
}

function checkPath(string $path): string {
  $path = str_replace('\\', '/', $path);
  if (!str_starts_with($path, 'theme/') ||
      strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'php' ||
      preg_match('~(?:^|/)(?:\.{1,2})(?:/|$)|//|[\x00-\x1f]~', $path)) {
    throw new RuntimeException('Invalid diagnostic file path.');
  }
  return $path;
}

function relativePath(string $path, string $root): string {
  $absolute = realpath($path);
  if ($absolute === false) {
    throw new RuntimeException('Diagnostic file not found.');
  }
  $absolute = str_replace('\\', '/', $absolute);
  $prefix = rtrim(str_replace('\\', '/', $root), '/') . '/';
  $matches = PHP_OS_FAMILY === 'Windows'
    ? strncasecmp($absolute, $prefix, strlen($prefix)) === 0
    : str_starts_with($absolute, $prefix);
  if (!$matches) {
    throw new RuntimeException('Diagnostic file is outside the repository.');
  }
  return checkPath(substr($absolute, strlen($prefix)));
}

function diagnostic(array $row, string $file): array {
  foreach (['source', 'message', 'type'] as $field) {
    if (!isset($row[$field]) || !is_string($row[$field])) {
      throw new RuntimeException('Invalid diagnostic field: ' . $field);
    }
  }
  foreach (['line', 'column', 'severity'] as $field) {
    if (!isset($row[$field]) || !is_int($row[$field]) || $row[$field] < 1) {
      throw new RuntimeException('Invalid diagnostic field: ' . $field);
    }
  }
  if (!in_array($row['type'], ['ERROR', 'WARNING'], true) ||
      !isset($row['fixable']) || !is_bool($row['fixable'])) {
    throw new RuntimeException('Invalid diagnostic type or fixable flag.');
  }
  return [
    'file' => checkPath($file),
    'line' => $row['line'],
    'column' => $row['column'],
    'source' => $row['source'],
    'message' => $row['message'],
    'type' => $row['type'],
    'severity' => $row['severity'],
    'fixable' => $row['fixable'],
  ];
}

function verifyTotals(array $data, array $rows): void {
  $expected = ['errors' => 0, 'warnings' => 0, 'fixable' => 0];
  foreach ($rows as $row) {
    $expected[$row['type'] === 'ERROR' ? 'errors' : 'warnings']++;
    $expected['fixable'] += (int) $row['fixable'];
  }
  foreach ($expected as $key => $count) {
    if (($data['totals'][$key] ?? null) !== $count) {
      throw new RuntimeException('Report totals do not match: ' . $key);
    }
  }
}

// Use zero-context hunks so unchanged lines can be mapped precisely.
function diffArgs(string $commit): array {
  return [
    'git', '--literal-pathspecs', 'diff', '--no-ext-diff', '--no-textconv',
    '--no-renames', '--no-color', '--no-relative', '--text', '--unified=0',
    '--inter-hunk-context=0', '--diff-algorithm=myers', '--no-indent-heuristic',
    $commit,
  ];
}

function lineMap(string $commit, string $file): array {
  [$code, $diff] = runCommand([...diffArgs($commit), '--', $file]);
  if ($code !== 0) {
    throw new RuntimeException('Git diff failed: ' . $file);
  }
  // Do not treat non-regular files or unmerged changes as unchanged.
  if (preg_match('/^(?:old mode|new mode|deleted file mode|new file mode|Unmerged path) /m', $diff)) {
    return ['unsafe' => true, 'hunks' => []];
  }
  preg_match_all('/^@@ -(\d+)(?:,(\d+))? \+(\d+)(?:,(\d+))? @@(?:[^\r\n]*)/m', $diff, $matches, PREG_SET_ORDER);
  if ($diff !== '' && !$matches) {
    // Unexpected diff output is not evidence that the file is unchanged.
    return ['unsafe' => true, 'hunks' => []];
  }
  $hunks = [];
  foreach ($matches as $match) {
    $hunks[] = [
      (int) $match[1],
      ($match[2] ?? '') === '' ? 1 : (int) $match[2],
      ($match[4] ?? '') === '' ? 1 : (int) $match[4],
    ];
  }
  return ['unsafe' => false, 'hunks' => $hunks];
}

function mappedLine(int $line, array $map): ?int {
  if ($map['unsafe']) {
    return null;
  }
  $offset = 0;
  foreach ($map['hunks'] as [$start, $oldCount, $newCount]) {
    if ($oldCount === 0) {
      // An insertion follows the old start line (or precedes line 1 at 0).
      if ($line <= $start) {
        break;
      }
    } else {
      if ($line < $start) {
        break;
      }
      if ($line < $start + $oldCount) {
        return null;
      }
    }
    $offset += $newCount - $oldCount;
  }
  return $line + $offset;
}

function keyFor(array $row): string {
  return json_encode($row, JSON_THROW_ON_ERROR);
}

$temp = null;
$result = 2;
try {
  $root = realpath(dirname(__DIR__));
  if ($root === false || !chdir($root) || !is_dir('theme')) {
    throw new RuntimeException('Project directory or theme not found.');
  }
  $base = readJson('quality/wpcs-baseline.json');
  if (($base['schemaVersion'] ?? null) !== 1 ||
      !is_string($base['commit'] ?? null) ||
      !preg_match('/^[0-9a-f]{40}$/D', $base['commit']) ||
      !isset($base['diagnostics']) || !is_array($base['diagnostics'])) {
    throw new RuntimeException('Invalid baseline schema or commit.');
  }
  $commit = $base['commit'];
  $baseline = [];
  foreach ($base['diagnostics'] as $row) {
    if (!is_array($row) || !is_string($row['file'] ?? null)) {
      throw new RuntimeException('Invalid baseline record.');
    }
    $baseline[] = diagnostic($row, $row['file']);
  }
  verifyTotals($base, $baseline);

  [$code, $top] = runCommand(['git', 'rev-parse', '--show-toplevel']);
  $gitRoot = $code === 0 ? realpath(trim($top)) : false;
  if ($gitRoot === false || $gitRoot !== $root) {
    throw new RuntimeException('Not running from the project Git repository.');
  }
  [$code] = runCommand(['git', 'cat-file', '-e', $commit . '^{commit}']);
  if ($code !== 0) {
    throw new RuntimeException('Baseline commit not available in local Git history.');
  }
  [$code, $conflicts] = runCommand(['git', 'ls-files', '-u']);
  if ($code !== 0 || $conflicts !== '') {
    throw new RuntimeException('Git index contains conflicts or could not be read.');
  }
  // A changed ruleset or lock file requires deliberate baseline review.
  [$code] = runCommand([
    ...diffArgs($commit), '--quiet', '--exit-code', '--',
    'phpcs.xml.dist', 'composer.lock', '.gitattributes',
  ]);
  if ($code !== 0) {
    throw new RuntimeException('Ruleset, lock file or Git attributes changed, or Git comparison failed.');
  }
  if (!is_file('vendor/bin/phpcs') || !is_file('phpcs.xml.dist') || !is_file('composer.lock')) {
    throw new RuntimeException('PHPCS, ruleset or Composer lock file not found.');
  }
  [$code, $version] = runCommand([PHP_BINARY, 'vendor/bin/phpcs', '--version']);
  if ($code !== 0 || !preg_match('/PHP_CodeSniffer version 3\.13\.6\b/', $version)) {
    throw new RuntimeException('Expected PHP_CodeSniffer 3.13.6. Restore locked dependencies.');
  }

  $temp = tempnam(sys_get_temp_dir(), 'ts-wpcs-');
  if ($temp === false) {
    throw new RuntimeException('Could not create temporary report.');
  }
  [$code] = runCommand([
    PHP_BINARY, 'vendor/bin/phpcs', '--standard=phpcs.xml.dist', '--no-cache',
    '--report=json', '--report-file=' . $temp,
  ]);
  // PHPCS 3.x: 0, 1 and 2 are scan results; 3 is a processing error.
  if (!in_array($code, [0, 1, 2], true)) {
    throw new RuntimeException('PHPCS execution failed (exit ' . $code . ').');
  }
  $report = readJson($temp);
  if (!isset($report['files']) || !is_array($report['files'])) {
    throw new RuntimeException('Invalid PHPCS report structure.');
  }
  $current = [];
  foreach ($report['files'] as $path => $entry) {
    if (!is_string($path) || !is_array($entry['messages'] ?? null)) {
      throw new RuntimeException('Invalid PHPCS file entry.');
    }
    $file = relativePath($path, $root);
    foreach ($entry['messages'] as $row) {
      $current[] = diagnostic($row, $file);
    }
  }
  verifyTotals($report, $current);
  if ($code !== 0 && !$current) {
    throw new RuntimeException('Non-zero PHPCS exit without diagnostics.');
  }

  $maps = [];
  $known = [];
  // Match every record at most once, including duplicate diagnostics.
  foreach ($baseline as $row) {
    $file = $row['file'];
    if (!isset($maps[$file])) {
      $maps[$file] = lineMap($commit, $file);
    }
    $line = mappedLine($row['line'], $maps[$file]);
    if ($line !== null) {
      $row['line'] = $line;
      $key = keyFor($row);
      $known[$key] = ($known[$key] ?? 0) + 1;
    }
  }
  $existing = 0;
  $review = [];
  foreach ($current as $row) {
    $key = keyFor($row);
    if (($known[$key] ?? 0) > 0) {
      $known[$key]--;
      $existing++;
    } else {
      $review[] = $row;
    }
  }
  foreach ($review as $row) {
    printf("%s:%d:%d %s %s\n  %s\n", $row['file'], $row['line'], $row['column'], $row['type'], $row['source'], $row['message']);
  }
  echo "\n=== WPCS baseline comparison ===\n";
  printf("Baseline commit: %s\n", substr($commit, 0, 7));
  printf("Baseline: %d\nCurrent: %d\nExisting: %d\nReview: %d\nBaseline unmatched: %d\n",
    count($baseline), count($current), $existing, count($review), count($baseline) - $existing);
  echo $review ? "Result: REVIEW REQUIRED\n" : "Result: NO UNMATCHED DIAGNOSTICS\n";
  $result = $review ? 1 : 0;
} catch (Throwable $e) {
  fwrite(STDERR, 'Comparison error: ' . $e->getMessage() . "\n");
} finally {
  if (is_string($temp) && is_file($temp) && !unlink($temp)) {
    fwrite(STDERR, "Could not delete temporary WPCS report.\n");
    $result = 2;
  }
}
exit($result);
