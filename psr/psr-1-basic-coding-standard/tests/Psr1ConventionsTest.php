<?php

declare(strict_types=1);

namespace Psr1\Tests;

use PHPUnit\Framework\TestCase;
use Psr1\Examples\InvoiceCalculator;
use Psr1\Examples\NamingConventionValidator;

final class Psr1ConventionsTest extends TestCase
{
    public function testInvoiceCalculatorComputesTotalWithTax(): void
    {
        $calculator = new InvoiceCalculator(taxRate: 0.10, currency: 'USD');

        self::assertSame(110.0, $calculator->calculateTotalWithTax([40.0, 60.0]));
        self::assertSame('USD', $calculator->getCurrency());
    }

    public function testNamingConventionValidatorChecksClassConstantAndMethodNames(): void
    {
        $validator = new NamingConventionValidator();

        self::assertTrue($validator->isValidClassName('OrderRepository'));
        self::assertFalse($validator->isValidClassName('order_repository'));
        self::assertFalse($validator->isValidClassName('orderRepository'));

        self::assertTrue($validator->isValidConstantName('MAX_RETRY_ATTEMPTS'));
        self::assertFalse($validator->isValidConstantName('maxRetryAttempts'));

        self::assertTrue($validator->isValidMethodName('findActiveUsers'));
        self::assertTrue($validator->isValidMethodName('__construct'));
        self::assertFalse($validator->isValidMethodName('FindActiveUsers'));
        self::assertFalse($validator->isValidMethodName('find_active_users'));
    }
}
