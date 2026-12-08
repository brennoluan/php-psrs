<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr12\Examples\OrderSummaryFormatter;

$formatter = new OrderSummaryFormatter('PHP Standards Store');

$summary = $formatter->format(
    orderId: 'ORD-2026-884',
    items: [
        ['name' => 'Livro Clean Architecture', 'price' => 89.90],
        ['name' => 'Teclado Mecânico', 'price' => 420.00],
        ['name' => 'Caneca PHP 8.5', 'price' => 45.00],
        ['name' => 'Adesivo PHP-FIG', 'price' => 12.50],
    ],
    createdAt: new DateTimeImmutable('2026-12-08 19:30:00'),
    couponCode: 'PSR12',
);

echo $summary . PHP_EOL;
