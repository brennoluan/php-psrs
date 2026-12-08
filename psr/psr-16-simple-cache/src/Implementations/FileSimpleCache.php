<?php

declare(strict_types=1);

namespace Psr16\Implementations;

use DateInterval;
use DateTimeImmutable;
use JsonException;
use Psr\Clock\ClockInterface;
use Psr\SimpleCache\CacheInterface;
use RuntimeException;

/**
 * Implementação em disco (arquivos JSON) aderente à PSR-16 para valores serializáveis em JSON.
 */
final readonly class FileSimpleCache implements CacheInterface
{
    public function __construct(
        private string $directory,
        private ?ClockInterface $clock = null,
    ) {
        if (!is_dir($this->directory) && !mkdir($this->directory, 0775, true) && !is_dir($this->directory)) {
            throw new RuntimeException(sprintf('Unable to create cache directory "%s".', $this->directory));
        }
    }

    public function get(string $key, mixed $default = null): mixed
    {
        InvalidSimpleCacheKeyException::validateKey($key);

        $file = $this->filePath($key);
        if (!is_file($file)) {
            return $default;
        }

        $raw = file_get_contents($file);
        if ($raw === false) {
            return $default;
        }

        try {
            /** @var array{expiresAt: ?int, value: mixed} $payload */
            $payload = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            @unlink($file);

            return $default;
        }

        if ($payload['expiresAt'] !== null && $payload['expiresAt'] <= $this->now()->getTimestamp()) {
            @unlink($file);

            return $default;
        }

        return $payload['value'];
    }

    public function set(string $key, mixed $value, null|int|DateInterval $ttl = null): bool
    {
        InvalidSimpleCacheKeyException::validateKey($key);

        if (is_int($ttl) && $ttl <= 0) {
            return $this->delete($key);
        }

        $expiresAt = $this->resolveExpirationTimestamp($ttl);
        if ($expiresAt !== null && $expiresAt <= $this->now()->getTimestamp()) {
            return $this->delete($key);
        }

        try {
            $encoded = json_encode(
                ['expiresAt' => $expiresAt, 'value' => $value],
                JSON_THROW_ON_ERROR,
            );
        } catch (JsonException) {
            return false;
        }

        return file_put_contents($this->filePath($key), $encoded, LOCK_EX) !== false;
    }

    public function delete(string $key): bool
    {
        InvalidSimpleCacheKeyException::validateKey($key);
        $file = $this->filePath($key);

        return !is_file($file) || @unlink($file);
    }

    public function clear(): bool
    {
        $files = glob($this->directory . '/*.cache.json');
        if ($files === false) {
            return false;
        }

        foreach ($files as $file) {
            @unlink($file);
        }

        return true;
    }

    /**
     * @param iterable<string> $keys
     * @return iterable<string, mixed>
     */
    public function getMultiple(iterable $keys, mixed $default = null): iterable
    {
        $results = [];

        foreach ($keys as $key) {
            $results[$key] = $this->get($key, $default);
        }

        return $results;
    }

    /**
     * @param iterable<string, mixed> $values
     */
    public function setMultiple(iterable $values, null|int|DateInterval $ttl = null): bool
    {
        $ok = true;

        foreach ($values as $key => $value) {
            if (!is_string($key)) {
                throw new InvalidSimpleCacheKeyException('Cache keys in setMultiple() must be strings.');
            }

            $ok = $this->set($key, $value, $ttl) && $ok;
        }

        return $ok;
    }

    /**
     * @param iterable<string> $keys
     */
    public function deleteMultiple(iterable $keys): bool
    {
        $ok = true;

        foreach ($keys as $key) {
            $ok = $this->delete($key) && $ok;
        }

        return $ok;
    }

    public function has(string $key): bool
    {
        InvalidSimpleCacheKeyException::validateKey($key);
        $sentinel = new \stdClass();

        return $this->get($key, $sentinel) !== $sentinel;
    }

    private function filePath(string $key): string
    {
        return rtrim($this->directory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . hash('sha256', $key) . '.cache.json';
    }

    private function now(): DateTimeImmutable
    {
        return $this->clock !== null ? $this->clock->now() : new DateTimeImmutable();
    }

    private function resolveExpirationTimestamp(null|int|DateInterval $ttl): ?int
    {
        if ($ttl === null) {
            return null;
        }

        $now = $this->now();

        if ($ttl instanceof DateInterval) {
            return $now->add($ttl)->getTimestamp();
        }

        return $now->getTimestamp() + $ttl;
    }
}
