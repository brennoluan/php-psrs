<?php

declare(strict_types=1);

namespace Psr16\Implementations;

use DateInterval;
use DateTimeImmutable;
use Psr\Clock\ClockInterface;
use Psr\SimpleCache\CacheInterface;

/**
 * Implementação em memória aderente à PSR-16 (Psr\SimpleCache\CacheInterface).
 */
final class InMemorySimpleCache implements CacheInterface
{
    /**
     * @var array<string, array{value: mixed, expiresAt: ?DateTimeImmutable}>
     */
    private array $storage = [];

    public function __construct(
        private readonly ?ClockInterface $clock = null,
    ) {
    }

    public function get(string $key, mixed $default = null): mixed
    {
        InvalidSimpleCacheKeyException::validateKey($key);

        if (!isset($this->storage[$key])) {
            return $default;
        }

        $entry = $this->storage[$key];
        if ($entry['expiresAt'] !== null && $entry['expiresAt'] <= $this->now()) {
            unset($this->storage[$key]);

            return $default;
        }

        return $entry['value'];
    }

    public function set(string $key, mixed $value, null|int|DateInterval $ttl = null): bool
    {
        InvalidSimpleCacheKeyException::validateKey($key);

        if (is_int($ttl) && $ttl <= 0) {
            return $this->delete($key);
        }

        $expiresAt = $this->resolveExpiration($ttl);
        if ($expiresAt !== null && $expiresAt <= $this->now()) {
            return $this->delete($key);
        }

        $this->storage[$key] = [
            'value' => $value,
            'expiresAt' => $expiresAt,
        ];

        return true;
    }

    public function delete(string $key): bool
    {
        InvalidSimpleCacheKeyException::validateKey($key);
        unset($this->storage[$key]);

        return true;
    }

    public function clear(): bool
    {
        $this->storage = [];

        return true;
    }

    /**
     * @param iterable<string> $keys
     * @return iterable<string, mixed>
     */
    public function getMultiple(iterable $keys, mixed $default = null): iterable
    {
        $result = [];

        foreach ($keys as $key) {
            $result[$key] = $this->get($key, $default);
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
                throw new InvalidSimpleCacheKeyException('Cache keys in setMultiple() must be strings.');
            }

            $this->set($key, $value, $ttl);
        }

        return true;
    }

    /**
     * @param iterable<string> $keys
     */
    public function deleteMultiple(iterable $keys): bool
    {
        foreach ($keys as $key) {
            $this->delete($key);
        }

        return true;
    }

    public function has(string $key): bool
    {
        InvalidSimpleCacheKeyException::validateKey($key);

        if (!isset($this->storage[$key])) {
            return false;
        }

        $expiresAt = $this->storage[$key]['expiresAt'];
        if ($expiresAt !== null && $expiresAt <= $this->now()) {
            unset($this->storage[$key]);

            return false;
        }

        return true;
    }

    private function now(): DateTimeImmutable
    {
        return $this->clock !== null ? $this->clock->now() : new DateTimeImmutable();
    }

    private function resolveExpiration(null|int|DateInterval $ttl): ?DateTimeImmutable
    {
        if ($ttl === null) {
            return null;
        }

        $now = $this->now();

        if ($ttl instanceof DateInterval) {
            return $now->add($ttl);
        }

        return $now->modify(sprintf('+%d seconds', $ttl));
    }
}
