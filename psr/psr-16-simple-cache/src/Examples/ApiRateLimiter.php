<?php

declare(strict_types=1);

namespace Psr16\Examples;

use Psr\SimpleCache\CacheInterface;

/**
 * Limitador de requisições (Rate Limiter) simples apoiado em PSR-16.
 */
final readonly class ApiRateLimiter
{
    public function __construct(
        private CacheInterface $cache,
        private int $maxRequests,
        private int $windowSeconds,
    ) {
    }

    public function attempt(string $clientId): bool
    {
        $key = 'ratelimit.' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $clientId);
        /** @var int $hits */
        $hits = $this->cache->get($key, 0);

        if ($hits >= $this->maxRequests) {
            return false;
        }

        $this->cache->set($key, $hits + 1, $this->windowSeconds);

        return true;
    }

    public function remaining(string $clientId): int
    {
        $key = 'ratelimit.' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $clientId);
        /** @var int $hits */
        $hits = $this->cache->get($key, 0);

        return max(0, $this->maxRequests - $hits);
    }
}
