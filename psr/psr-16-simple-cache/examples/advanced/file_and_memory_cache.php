<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr16\Examples\ApiRateLimiter;
use Psr16\Implementations\FileSimpleCache;

$cacheDir = sys_get_temp_dir() . '/php-standards-psr16-demo-' . getmypid();
$fileCache = new FileSimpleCache($cacheDir);

try {
    // O mesmo ApiRateLimiter funciona com FileSimpleCache sem alterar uma linha!
    $limiter = new ApiRateLimiter($fileCache, maxRequests: 2, windowSeconds: 30);

    echo 'Tentativa 1 (FileSimpleCache): ' . ($limiter->attempt('api-key-1') ? 'OK' : 'LIMIT') . PHP_EOL;
    echo 'Tentativa 2 (FileSimpleCache): ' . ($limiter->attempt('api-key-1') ? 'OK' : 'LIMIT') . PHP_EOL;
    echo 'Tentativa 3 (FileSimpleCache): ' . ($limiter->attempt('api-key-1') ? 'OK' : 'LIMIT') . PHP_EOL;
} finally {
    $fileCache->clear();
    @rmdir($cacheDir);
}
