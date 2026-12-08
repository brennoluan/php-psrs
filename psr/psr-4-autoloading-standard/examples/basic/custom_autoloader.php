<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/src/Implementations/Psr4Autoloader.php';

use Psr4\Examples\Fixtures\Billing\Invoice;
use Psr4\Implementations\Psr4Autoloader;

// Exemplo básico: carregando classes sem depender do autoloader do Composer
$loader = new Psr4Autoloader();
$loader->addNamespace('Psr4\\', dirname(__DIR__, 2) . '/src');
$loader->register();

$resolved = $loader->resolveFilePath(Invoice::class);
$invoice = new Invoice('INV-2026-001', 349.90);

echo "Arquivo resolvido via PSR-4: {$resolved}\n";
echo sprintf("Instância carregada: %s (R$ %.2f)\n", $invoice->number, $invoice->amount);

$loader->unregister();
