<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr6\Implementations\InMemoryCachePool;

$pool = new InMemoryCachePool();

$rates = [
    'currency.USD' => 5.12,
    'currency.EUR' => 5.58,
    'currency.GBP' => 6.49,
];

// Enfileira múltiplos itens em lote sem confirmar imediatamente
foreach ($rates as $key => $rate) {
    $item = $pool->getItem($key);
    $item->set($rate)->expiresAfter(new DateInterval('PT10M'));
    $pool->saveDeferred($item);
}

// Persiste todo o lote de uma só vez
$pool->commit();

echo "Cotações carregadas em lote (getItems):\n";
foreach ($pool->getItems(array_keys($rates)) as $key => $item) {
    /** @var float $value */
    $value = $item->get();
    echo sprintf("- %s => R$ %.2f (hit=%s)\n", $key, $value, $item->isHit() ? 'sim' : 'não');
}
