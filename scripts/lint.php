<?php

if (!chdir(dirname(__DIR__)) || !is_dir('theme')) {
  fwrite(STDERR, "Theme directory not found.\n");
  exit(1);
}

$directory = new RecursiveDirectoryIterator('theme', FilesystemIterator::SKIP_DOTS);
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

$failed = 0;
foreach ($files as $file) {
  $process = proc_open(
    [PHP_BINARY, '-l', $file],
    [0 => STDIN, 1 => STDOUT, 2 => STDERR],
    $pipes
  );
  if ($process === false) {
    fwrite(STDERR, "Could not lint: $file\n");
    $failed++;
  } elseif (proc_close($process) !== 0) {
    $failed++;
  }
}

printf("Lint: %d checked, %d failed\n", count($files), $failed);
exit($failed === 0 ? 0 : 1);
