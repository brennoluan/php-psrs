<?php

declare(strict_types=1);

namespace Psr20\Examples;

use DateInterval;
use DateTimeImmutable;
use Psr\Clock\ClockInterface;

/**
 * Emite e valida tokens temporários com expiração determinística usando PSR-20.
 */
final readonly class AccessTokenService
{
    public function __construct(
        private ClockInterface $clock,
        private int $ttlSeconds = 900,
    ) {
    }

    /**
     * @return array{token: string, subject: string, issuedAt: DateTimeImmutable, expiresAt: DateTimeImmutable}
     */
    public function issue(string $subject): array
    {
        $now = $this->clock->now();
        $expiresAt = $now->add(new DateInterval('PT' . $this->ttlSeconds . 'S'));

        return [
            'token' => hash('sha256', $subject . ':' . $now->format('U.u')),
            'subject' => $subject,
            'issuedAt' => $now,
            'expiresAt' => $expiresAt,
        ];
    }

    /**
     * @param array{token: string, subject: string, issuedAt: DateTimeImmutable, expiresAt: DateTimeImmutable} $tokenData
     */
    public function isValid(array $tokenData): bool
    {
        return $this->clock->now() < $tokenData['expiresAt'];
    }
}
