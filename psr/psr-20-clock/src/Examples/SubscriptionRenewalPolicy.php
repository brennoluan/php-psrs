<?php

declare(strict_types=1);

namespace Psr20\Examples;

use DateInterval;
use DateTimeImmutable;
use Psr\Clock\ClockInterface;

/**
 * Avalia o ciclo de vida de uma assinatura (ativa, período de carência ou suspensa)
 * sem acoplar regras de domínio ao relógio global do sistema operacional.
 */
final readonly class SubscriptionRenewalPolicy
{
    public function __construct(
        private ClockInterface $clock,
        private int $gracePeriodDays = 5,
    ) {
    }

    public function evaluateStatus(DateTimeImmutable $dueDate): string
    {
        $now = $this->clock->now();

        if ($now <= $dueDate) {
            return 'active';
        }

        $graceDeadline = $dueDate->add(new DateInterval('P' . $this->gracePeriodDays . 'D'));

        if ($now <= $graceDeadline) {
            return 'grace_period';
        }

        return 'suspended';
    }
}
