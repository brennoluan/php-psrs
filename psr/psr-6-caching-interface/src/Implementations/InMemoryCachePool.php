<?php

declare(strict_types=1);

namespace Psr6\Implementations;

use DateTimeImmutable;
use Psr\Cache\CacheItemInterface;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Clock\ClockInterface;

/**
 * Pool de cache em memória aderente à PSR-6 com suporte a TTL,
 * expiração determinística via PSR-20 (ClockInterface) e persistência diferida (saveDeferred/commit).
 */
final class InMemoryCachePool implements CacheItemPoolInterface
{
    /**
     * @var array<string, array{value: mixed, expiresAt: ?DateTimeImmutable}>
     */
    private array $items = [];

    /**
     * @var array<string, CacheItem>
     */
    private array $deferred = [];

    public function __construct(
        private readonly ?ClockInterface $clock = null,
    ) {
    }

    public function __destruct()
    {
        $this->commit();
    }

    public function getItem(string $key): CacheItemInterface
    {
        InvalidCacheKeyException::validateKey($key);

        if (isset($this->deferred[$key])) {
            $deferredItem = $this->deferred[$key];
            if ($this->isExpired($deferredItem->getExpiration())) {
                unset($this->deferred[$key]);

                return new CacheItem($key, null, false, $this->clock);
            }

            return new CacheItem($key, $deferredItem->getRawValue(), true, $this->clock);
        }

        if (!isset($this->items[$key])) {
            return new CacheItem($key, null, false, $this->clock);
        }

        $entry = $this->items[$key];
        if ($this->isExpired($entry['expiresAt'])) {
            unset($this->items[$key]);

            return new CacheItem($key, null, false, $this->clock);
        }

        return new CacheItem($key, $entry['value'], true, $this->clock);
    }

    /**
     * @param string[] $keys
     * @return iterable<string, CacheItemInterface>
     */
    public function getItems(array $keys = []): iterable
    {
        $result = [];

        foreach ($keys as $key) {
            InvalidCacheKeyException::validateKey($key);
            $result[$key] = $this->getItem($key);
        }

        return $result;
    }

    public function hasItem(string $key): bool
    {
        return $this->getItem($key)->isHit();
    }

    public function clear(): bool
    {
        $this->items = [];
        $this->deferred = [];

        return true;
    }

    public function deleteItem(string $key): bool
    {
        InvalidCacheKeyException::validateKey($key);
        unset($this->items[$key], $this->deferred[$key]);

        return true;
    }

    /**
     * @param string[] $keys
     */
    public function deleteItems(array $keys): bool
    {
        foreach ($keys as $key) {
            $this->deleteItem($key);
        }

        return true;
    }

    public function save(CacheItemInterface $item): bool
    {
        if (!$item instanceof CacheItem) {
            return false;
        }

        $key = $item->getKey();
        InvalidCacheKeyException::validateKey($key);

        $expiration = $item->getExpiration();
        if ($this->isExpired($expiration)) {
            unset($this->items[$key], $this->deferred[$key]);

            return true;
        }

        $this->items[$key] = [
            'value' => $item->getRawValue(),
            'expiresAt' => $expiration,
        ];
        unset($this->deferred[$key]);

        return true;
    }

    public function saveDeferred(CacheItemInterface $item): bool
    {
        if (!$item instanceof CacheItem) {
            return false;
        }

        InvalidCacheKeyException::validateKey($item->getKey());
        $this->deferred[$item->getKey()] = clone $item;

        return true;
    }

    public function commit(): bool
    {
        foreach ($this->deferred as $item) {
            $this->save($item);
        }

        $this->deferred = [];

        return true;
    }

    private function isExpired(?DateTimeImmutable $expiresAt): bool
    {
        if ($expiresAt === null) {
            return false;
        }

        $now = $this->clock !== null ? $this->clock->now() : new DateTimeImmutable();

        return $expiresAt <= $now;
    }
}
