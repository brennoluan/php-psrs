<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr4\Implementations\Psr4Autoloader;

$loader = new Psr4Autoloader();

// Múltiplos prefixos e diretórios de fallback para o mesmo namespace
$loader->addNamespace('Psr4\\Examples\\Fixtures\\', dirname(__DIR__, 2) . '/src/NonExistentFallback');
$loader->addNamespace('Psr4\\Examples\\Fixtures\\', dirname(__DIR__, 2) . '/src/Examples/Fixtures');
$loader->addNamespace('Psr1\\', dirname(__DIR__, 3) . '/psr-1-basic-coding-standard/src');

$classesToResolve = [
    'Psr4\\Examples\\Fixtures\\Billing\\Invoice',
    'Psr1\\Examples\\InvoiceCalculator',
    'UnknownVendor\\Missing\\ClassName',
];

echo "=== Resolução multi-prefixo PSR-4 ===\n";
foreach ($classesToResolve as $fqcn) {
    $path = $loader->resolveFilePath($fqcn);
    echo sprintf("%-45s => %s\n", $fqcn, $path ?? '[não encontrada — sem lançar exceção]');
}
