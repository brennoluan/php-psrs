<?php

declare(strict_types=1);

namespace Psr12\Tests;

use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Psr12\Examples\OrderSummaryFormatter;

final class OrderSummaryFormatterTest extends TestCase
{
    public function testFormatsOrderSummaryWithTruncatedItemsAndCoupon(): void
    {
        $formatter = new OrderSummaryFormatter('Demo Store');
        $output = $formatter->format(
            orderId: 'ORD-1',
            items: [
                ['name' => 'Item A', 'price' => 10.0],
                ['name' => 'Item B', 'price' => 20.0],
                ['name' => 'Item C', 'price' => 30.0],
                ['name' => 'Item D', 'price' => 40.0],
            ],
            createdAt: new DateTimeImmutable('2026-12-08 10:00:00'),
            couponCode: 'SAVE10',
        );

        self::assertStringContainsString('[Demo Store] Pedido #ORD-1 (2026-12-08 10:00)', $output);
        self::assertStringContainsString('... e mais 1 item(ns)', $output);
        self::assertStringContainsString('Cupom aplicado: SAVE10', $output);
        self::assertStringContainsString('Total: R$ 100.00', $output);
    }

    public function testRejectsEmptyOrderId(): void
    {
        $formatter = new OrderSummaryFormatter('Demo Store');

        $this->expectException(InvalidArgumentException::class);

        $formatter->format('', [], new DateTimeImmutable());
    }
}
