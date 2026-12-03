
<?php

if (!chdir(dirname(__DIR__)) || !is_dir('theme')) {
  fwrite(STDERR, "Theme directory not found.\n");
  exit(1);
}

$directory = new RecursiveDirectoryIterator(
  'theme',
  FilesystemIterator::SKIP_DOTS
);

$filter = new RecursiveCallbackFilterIterator(
  $directory,
  static function (SplFileInfo $file): bool {
    if ($file->isLink()) {
      return false;
    }

    return !$file->isDir() || !in_array(
      $file->getFilename(),
      ['vendor', 'node_modules', '.git', '.vscode', '.phpstan-deps'],
      true
    );
  }
);

// 検査対象のPHPファイルを取得
$files = [];

foreach (new RecursiveIteratorIterator($filter) as $file) {
  if ($file->isFile() && strtolower($file->getExtension()) === 'php') {
    $files[] = $file->getPathname();
  }
}

sort($files);

if (!$files) {
  fwrite(STDERR, "No PHP files found.\n");
  exit(1);
}

// PHP構文検査
$failed = 0;

foreach ($files as $file) {
  $process = proc_open(
    [PHP_BINARY, '-l', $file],
    [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['redirect', 1]],
    $pipes,
    null,
    null,
    ['blocking_pipes' => true]
  );

  if ($process === false) {
    fwrite(STDERR, "Could not lint: $file\n");
    $failed++;
    continue;
  }

  fclose($pipes[0]);
  $output = stream_get_contents($pipes[1]);
  fclose($pipes[1]);
  $code = proc_close($process);

  if ($code !== 0 || $output === false) {
    $failed++;

    echo $output === false
      ? "Could not read lint output: $file\n"
      : $output;
  }
}

// 検査結果の集計
printf(
  "Lint: %d checked, %d failed\n",
  count($files),
  $failed
);

// 構文検査の終了コード
exit($failed === 0 ? 0 : 1);
