<?php

declare(strict_types=1);

$files = glob(__DIR__ . '/../psr/*/composer.json');
if ($files === false) {
    fwrite(STDERR, "Failed to scan subpackage composer.json files.\n");
    exit(1);
}

$failed = false;

foreach ($files as $file) {
    $relative = str_replace(dirname(__DIR__) . '/', '', $file);
    $command = sprintf('composer validate --strict --no-check-publish %s 2>&1', escapeshellarg($file));
    exec($command, $output, $exitCode);
    if ($exitCode !== 0) {
        fwrite(STDERR, "[FAIL] {$relative}\n" . implode("\n", $output) . "\n");
        $failed = true;
    } else {
        echo "[OK] {$relative}\n";
    }
    $output = [];
}

exit($failed ? 1 : 0);
