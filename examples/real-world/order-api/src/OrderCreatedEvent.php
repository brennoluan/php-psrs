<?php

declare(strict_types=1);

namespace PhpStandards\RealWorld\OrderApi;

use DateTimeImmutable;
use Psr14\Examples\AuditTrailEventInterface;

final readonly class OrderCreatedEvent implements AuditTrailEventInterface
{
    public function __construct(
        public string $orderId,
        public string $customer,
        public float $total,
        public DateTimeImmutable $createdAt,
    ) {
    }

    public function auditSummary(): string
    {
        return sprintf(
            'OrderCreated(id=%s, customer=%s, total=%.2f, at=%s)',
            $this->orderId,
            $this->customer,
            $this->total,
            $this->createdAt->format(DateTimeImmutable::ATOM),
        );
    }
}
