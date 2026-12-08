<?php

declare(strict_types=1);

namespace PhpStandards\Integration\CacheBridge;

use DateInterval;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Cache\InvalidArgumentException as Psr6InvalidArgumentException;
use Psr\SimpleCache\CacheInterface;
use Psr16\Implementations\InvalidSimpleCacheKeyException;

/**
 * Adaptador que expõe qualquer pool PSR-6 como um cache PSR-16 (Adapter Pattern).
 */
final readonly class Psr6ToPsr16CacheAdapter implements CacheInterface
{
    public function __construct(
        private CacheItemPoolInterface $pool,
    ) {
    }

    public function get(string $key, mixed $default = null): mixed
    {
        try {
            $item = $this->pool->getItem($key);
        } catch (Psr6InvalidArgumentException $exception) {
            throw new InvalidSimpleCacheKeyException($exception->getMessage(), 0, $exception);
        }

        return $item->isHit() ? $item->get() : $default;
    }

    public function set(string $key, mixed $value, null|int|DateInterval $ttl = null): bool
    {
        try {
            if (is_int($ttl) && $ttl <= 0) {
                return $this->pool->deleteItem($key);
            }

            $item = $this->pool->getItem($key);
            $item->set($value)->expiresAfter($ttl);

            return $this->pool->save($item);
        } catch (Psr6InvalidArgumentException $exception) {
            throw new InvalidSimpleCacheKeyException($exception->getMessage(), 0, $exception);
        }
    }

    public function delete(string $key): bool
    {
        try {
            return $this->pool->deleteItem($key);
        } catch (Psr6InvalidArgumentException $exception) {
            throw new InvalidSimpleCacheKeyException($exception->getMessage(), 0, $exception);
        }
    }

    public function clear(): bool
    {
        return $this->pool->clear();
    }

    /**
     * @param iterable<string> $keys
     * @return iterable<string, mixed>
     */
    public function getMultiple(iterable $keys, mixed $default = null): iterable
    {
        $keyList = [];
        foreach ($keys as $key) {
            $keyList[] = $key;
        }

        try {
            $items = $this->pool->getItems($keyList);
        } catch (Psr6InvalidArgumentException $exception) {
            throw new InvalidSimpleCacheKeyException($exception->getMessage(), 0, $exception);
        }

        $result = [];
        foreach ($items as $key => $item) {
            $result[(string) $key] = $item->isHit() ? $item->get() : $default;
        }

        return $result;
    }

    /**
     * @param iterable<string, mixed> $values
     */
    public function setMultiple(iterable $values, null|int|DateInterval $ttl = null): bool
    {
        foreach ($values as $key => $value) {
            if (!is_string($key)) {
                throw new InvalidSimpleCacheKeyException('Keys must be strings.');
            }

            try {
                if (is_int($ttl) && $ttl <= 0) {
                    $this->pool->deleteItem($key);
                    continue;
                }

                $item = $this->pool->getItem($key);
                $item->set($value)->expiresAfter($ttl);
                $this->pool->saveDeferred($item);
            } catch (Psr6InvalidArgumentException $exception) {
                throw new InvalidSimpleCacheKeyException($exception->getMessage(), 0, $exception);
            }
        }

        return $this->pool->commit();
    }

    /**
     * @param iterable<string> $keys
     */
    public function deleteMultiple(iterable $keys): bool
    {
        $keyList = [];
        foreach ($keys as $key) {
            $keyList[] = $key;
        }

        try {
            return $this->pool->deleteItems($keyList);
        } catch (Psr6InvalidArgumentException $exception) {
            throw new InvalidSimpleCacheKeyException($exception->getMessage(), 0, $exception);
        }
    }

    public function has(string $key): bool
    {
        try {
            return $this->pool->hasItem($key);
        } catch (Psr6InvalidArgumentException $exception) {
            throw new InvalidSimpleCacheKeyException($exception->getMessage(), 0, $exception);
        }
    }
}
