<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr16\Examples\ApiRateLimiter;
use Psr16\Implementations\InMemorySimpleCache;

$limiter = new ApiRateLimiter(new InMemorySimpleCache(), maxRequests: 3, windowSeconds: 60);

for ($i = 1; $i <= 4; $i++) {
    $allowed = $limiter->attempt('client-42');
    echo sprintf(
        "Requisição #%d: %s (restantes: %d)\n",
        $i,
        $allowed ? 'PERMITIDA' : 'BLOQUEADA (429)',
        $limiter->remaining('client-42'),
    );
}
