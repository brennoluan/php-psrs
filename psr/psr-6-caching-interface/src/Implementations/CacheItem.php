<?php

declare(strict_types=1);

namespace Psr6\Implementations;

use DateInterval;
use DateTimeImmutable;
use DateTimeInterface;
use Psr\Cache\CacheItemInterface;
use Psr\Clock\ClockInterface;

/**
 * Implementação didática de um item de cache aderente à PSR-6 (Psr\Cache\CacheItemInterface).
 */
final class CacheItem implements CacheItemInterface
{
    private ?DateTimeImmutable $expiresAt = null;

    public function __construct(
        private readonly string $key,
        private mixed $value = null,
        private readonly bool $hit = false,
        private readonly ?ClockInterface $clock = null,
    ) {
    }

    public function getKey(): string
    {
        return $this->key;
    }

    public function get(): mixed
    {
        if (!$this->hit) {
            return null;
        }

        return $this->value;
    }

    public function isHit(): bool
    {
        return $this->hit;
    }

    public function set(mixed $value): static
    {
        $this->value = $value;

        return $this;
    }

    public function expiresAt(?DateTimeInterface $expiration): static
    {
        $this->expiresAt = $expiration !== null
            ? DateTimeImmutable::createFromInterface($expiration)
            : null;

        return $this;
    }

    public function expiresAfter(int|DateInterval|null $time): static
    {
        if ($time === null) {
            $this->expiresAt = null;

            return $this;
        }

        $now = $this->clock !== null ? $this->clock->now() : new DateTimeImmutable();

        if ($time instanceof DateInterval) {
            $this->expiresAt = $now->add($time);

            return $this;
        }

        $this->expiresAt = $time <= 0
            ? $now->modify('-1 second')
            : $now->modify(sprintf('+%d seconds', $time));

        return $this;
    }

    public function getExpiration(): ?DateTimeImmutable
    {
        return $this->expiresAt;
    }

    public function getRawValue(): mixed
    {
        return $this->value;
    }
}
