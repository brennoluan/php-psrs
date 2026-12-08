<?php

declare(strict_types=1);

namespace Psr5\Examples;

use InvalidArgumentException;

/**
 * Calcula totais de pedidos com documentação estruturada conforme a proposta PSR-5 (Draft).
 *
 * Um DocBlock completo segundo a PSR-5 é composto por:
 * 1. Summary (linha única terminada em ponto);
 * 2. Description (parágrafos opcionais com detalhes técnicos);
 * 3. Tags estruturadas (detalhadas na proposta complementar PSR-19).
 */
final class DocumentedOrderCalculator
{
    /**
     * Calcula o valor líquido de um pedido após descontos percentuais.
     *
     * Este método demonstra tipos expressivos de DocBlock (como listas tipadas e shapes)
     * utilizados em conjunto com a tipagem nativa do PHP 8.5 por ferramentas como PHPStan.
     *
     * @param list<array{sku: string, unitPrice: float, quantity: positive-int}> $items Itens do pedido.
     * @param float $discountPercent Percentual de desconto entre 0.0 e 100.0.
     *
     * @return array{subtotal: float, discount: float, total: float} Resumo financeiro arredondado.
     *
     * @throws InvalidArgumentException Quando o desconto estiver fora do intervalo [0, 100].
     */
    public function calculate(array $items, float $discountPercent = 0.0): array
    {
        if ($discountPercent < 0.0 || $discountPercent > 100.0) {
            throw new InvalidArgumentException('Discount percent must be between 0 and 100.');
        }

        $subtotal = 0.0;
        foreach ($items as $item) {
            $subtotal += $item['unitPrice'] * $item['quantity'];
        }

        $discount = round($subtotal * ($discountPercent / 100.0), 2);
        $total = round($subtotal - $discount, 2);

        return [
            'subtotal' => round($subtotal, 2),
            'discount' => $discount,
            'total' => $total,
        ];
    }
}
