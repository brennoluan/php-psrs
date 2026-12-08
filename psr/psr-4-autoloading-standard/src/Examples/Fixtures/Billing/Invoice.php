<?php

declare(strict_types=1);

namespace Psr4\Examples\Fixtures\Billing;

final readonly class Invoice
{
    public function __construct(
        public string $number,
        public float $amount,
    ) {
    }
}
