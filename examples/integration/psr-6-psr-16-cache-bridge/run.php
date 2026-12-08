<?php

declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/vendor/autoload.php';

use PhpStandards\Integration\CacheBridge\Psr6ToPsr16CacheAdapter;
use Psr16\Examples\ApiRateLimiter;
use Psr6\Implementations\InMemoryCachePool;

// Um único pool PSR-6 serve tanto consumidores PSR-6 quanto consumidores PSR-16 via Adapter
$psr6Pool = new InMemoryCachePool();
$psr16Cache = new Psr6ToPsr16CacheAdapter($psr6Pool);

$limiter = new ApiRateLimiter($psr16Cache, maxRequests: 2, windowSeconds: 60);
$limiter->attempt('tenant-br');

// Lemos diretamente pelo pool PSR-6 o contador salvo via PSR-16
$rawItem = $psr6Pool->getItem('ratelimit.tenant-br');
/** @var int $count */
$count = $rawItem->get();

echo sprintf("Gravado via PSR-16, lido no pool PSR-6 => isHit=%s, valor=%d\n", $rawItem->isHit() ? 'sim' : 'não', $count);
