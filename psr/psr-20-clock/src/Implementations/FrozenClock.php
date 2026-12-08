<?php

declare(strict_types=1);

namespace Psr20\Implementations;

use DateInterval;
use DateTimeImmutable;
use Psr\Clock\ClockInterface;

/**
 * Implementação determinística da PSR-20 para testes automatizados e simulações temporais.
 */
final class FrozenClock implements ClockInterface
{
    public function __construct(
        private DateTimeImmutable $currentTime,
    ) {
    }

    public static function fromString(string $isoDateTime): self
    {
        return new self(new DateTimeImmutable($isoDateTime));
    }

    public function now(): DateTimeImmutable
    {
        return $this->currentTime;
    }

    public function setTo(DateTimeImmutable $newTime): void
    {
        $this->currentTime = $newTime;
    }

    public function advanceBy(DateInterval $interval): void
    {
        $this->currentTime = $this->currentTime->add($interval);
    }
}
