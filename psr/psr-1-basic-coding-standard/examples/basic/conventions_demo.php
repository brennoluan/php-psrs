<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr1\Examples\InvoiceCalculator;
use Psr1\Examples\NamingConventionValidator;

// Nota PSR-1: arquivos de entrada executáveis produzem side effects (saída),
// enquanto arquivos em src/ contêm exclusivamente declarações de símbolos.
$calculator = new InvoiceCalculator(taxRate: 0.10, currency: 'BRL');
$total = $calculator->calculateTotalWithTax([150.00, 49.90, 25.10]);

echo sprintf("Total da fatura (%s): %.2f\n\n", $calculator->getCurrency(), $total);

$validator = new NamingConventionValidator();
echo "Validação de nomenclatura PSR-1:\n";
echo '- Classe "InvoiceCalculator": ' . ($validator->isValidClassName('InvoiceCalculator') ? 'OK' : 'INVALID') . "\n";
echo '- Classe "invoice_calculator": ' . ($validator->isValidClassName('invoice_calculator') ? 'OK' : 'INVALID') . "\n";
echo '- Constante "DEFAULT_TAX_RATE": ' . ($validator->isValidConstantName('DEFAULT_TAX_RATE') ? 'OK' : 'INVALID') . "\n";
echo '- Método "calculateTotalWithTax": ' . ($validator->isValidMethodName('calculateTotalWithTax') ? 'OK' : 'INVALID') . "\n";
echo '- Método "Calculate_Total": ' . ($validator->isValidMethodName('Calculate_Total') ? 'OK' : 'INVALID') . "\n";
