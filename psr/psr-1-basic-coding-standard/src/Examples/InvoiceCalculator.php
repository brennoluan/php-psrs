<?php

declare(strict_types=1);

namespace Psr1\Examples;

/**
 * Exemplo de classe aderente à PSR-1:
 * - Arquivo apenas com declarações (sem side effects);
 * - Nome da classe em StudlyCaps;
 * - Constantes em UPPER_SNAKE_CASE;
 * - Métodos em camelCase.
 */
final class InvoiceCalculator
{
    public const string DEFAULT_CURRENCY = 'BRL';
    public const float DEFAULT_TAX_RATE = 0.08;

    public function __construct(
        private readonly float $taxRate = self::DEFAULT_TAX_RATE,
        private readonly string $currency = self::DEFAULT_CURRENCY,
    ) {
    }

    /**
     * @param list<float> $itemAmounts
     */
    public function calculateTotalWithTax(array $itemAmounts): float
    {
        $subtotal = array_sum($itemAmounts);

        return round($subtotal * (1.0 + $this->taxRate), 2);
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }
}
