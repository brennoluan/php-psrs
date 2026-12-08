<?php

declare(strict_types=1);

namespace Psr6\Examples;

use Psr\Cache\CacheItemPoolInterface;

/**
 * Repositório com estratégia Cache-Aside baseada exclusivamente em PSR-6.
 */
final class CachedProductCatalog
{
    private int $originQueries = 0;

    /**
     * @param array<string, array{sku: string, name: string, price: float}> $database
     */
    public function __construct(
        private readonly CacheItemPoolInterface $cachePool,
        private readonly array $database,
        private readonly int $ttlSeconds = 300,
    ) {
    }

    /**
     * @return array{sku: string, name: string, price: float}|null
     */
    public function findBySku(string $sku): ?array
    {
        $item = $this->cachePool->getItem('product.' . $sku);

        if ($item->isHit()) {
            /** @var array{sku: string, name: string, price: float}|null $cached */
            $cached = $item->get();

            return $cached;
        }

        // Cache miss: busca na fonte de origem (inclusive armazenando null para evitar cache penetration)
        $this->originQueries++;
        $product = $this->database[$sku] ?? null;

        $item->set($product)->expiresAfter($this->ttlSeconds);
        $this->cachePool->save($item);

        return $product;
    }

    public function originQueriesCount(): int
    {
        return $this->originQueries;
    }
}
