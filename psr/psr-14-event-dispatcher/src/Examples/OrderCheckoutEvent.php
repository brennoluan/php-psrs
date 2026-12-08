<?php

declare(strict_types=1);

namespace Psr14\Examples;

use Psr\EventDispatcher\StoppableEventInterface;

/**
 * Evento interrompível: se uma etapa antifraude bloquear o pedido,
 * os listeners posteriores (como cobrança e envio) não são executados.
 */
final class OrderCheckoutEvent implements StoppableEventInterface, AuditTrailEventInterface
{
    private bool $propagationStopped = false;
    private ?string $rejectionReason = null;

    /** @var list<string> */
    private array $executedSteps = [];

    public function __construct(
        public readonly string $orderId,
        public readonly float $amount,
        public readonly string $customerCountry,
    ) {
    }

    public function recordStep(string $step): void
    {
        $this->executedSteps[] = $step;
    }

    /**
     * @return list<string>
     */
    public function executedSteps(): array
    {
        return $this->executedSteps;
    }

    public function reject(string $reason): void
    {
        $this->rejectionReason = $reason;
        $this->propagationStopped = true;
    }

    public function rejectionReason(): ?string
    {
        return $this->rejectionReason;
    }

    public function isPropagationStopped(): bool
    {
        return $this->propagationStopped;
    }

    public function auditSummary(): string
    {
        return sprintf('OrderCheckout(%s, %.2f)', $this->orderId, $this->amount);
    }
}
