<?php

declare(strict_types=1);

namespace Psr12\Examples;

use DateTimeImmutable;
use InvalidArgumentException;

use function count;
use function implode;
use function sprintf;

use const PHP_EOL;

/**
 * Exemplo canônico de formatação PSR-12 em PHP 8.5:
 * - Ordem estrita de cabeçalho: <?php, declare, namespace, use class, use function, use const;
 * - Visibilidade explícita em constantes, propriedades e métodos;
 * - Assinaturas multi-linha, tipos de retorno e estruturas de controle padronizadas.
 */
final class OrderSummaryFormatter
{
    public const string CURRENCY_SYMBOL = 'R$';
    private const int MAX_ITEMS_INLINE = 3;

    public function __construct(
        private readonly string $storeName,
    ) {
    }

    /**
     * @param list<array{name: string, price: float}> $items
     */
    public function format(
        string $orderId,
        array $items,
        DateTimeImmutable $createdAt,
        ?string $couponCode = null,
    ): string {
        if ($orderId === '') {
            throw new InvalidArgumentException('Order ID cannot be empty.');
        }

        $total = 0.0;
        $lines = [
            sprintf('[%s] Pedido #%s (%s)', $this->storeName, $orderId, $createdAt->format('Y-m-d H:i')),
        ];

        foreach ($items as $index => $item) {
            $total += $item['price'];

            if ($index < self::MAX_ITEMS_INLINE) {
                $lines[] = sprintf(
                    '  - %s: %s %.2f',
                    $item['name'],
                    self::CURRENCY_SYMBOL,
                    $item['price'],
                );
            }
        }

        if (count($items) > self::MAX_ITEMS_INLINE) {
            $remaining = count($items) - self::MAX_ITEMS_INLINE;
            $lines[] = sprintf('  ... e mais %d item(ns)', $remaining);
        }

        if ($couponCode !== null) {
            $lines[] = sprintf('Cupom aplicado: %s', $couponCode);
        }

        $lines[] = sprintf('Total: %s %.2f', self::CURRENCY_SYMBOL, $total);

        return implode(PHP_EOL, $lines);
    }
}
