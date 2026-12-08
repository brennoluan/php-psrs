<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr6\Examples\CachedProductCatalog;
use Psr6\Implementations\InMemoryCachePool;

$pool = new InMemoryCachePool();
$catalog = new CachedProductCatalog($pool, [
    'SKU-100' => ['sku' => 'SKU-100', 'name' => 'Notebook Pro', 'price' => 7499.00],
]);

// 1ª busca: vai à origem
$first = $catalog->findBySku('SKU-100');
// 2ª busca: atendida pelo cache PSR-6
$second = $catalog->findBySku('SKU-100');
// 3ª e 4ª buscas por SKU inexistente: isHit() diferencia null cacheado de miss!
$missing1 = $catalog->findBySku('SKU-999');
$missing2 = $catalog->findBySku('SKU-999');

echo 'Produto encontrado: ' . ($first['name'] ?? 'n/a') . ' | Igual na 2ª chamada? ' . ($first === $second ? 'sim' : 'não') . PHP_EOL;
echo 'SKU-999 ausente?  : ' . ($missing1 === null && $missing2 === null ? 'sim' : 'não') . PHP_EOL;
echo 'Consultas à origem: ' . $catalog->originQueriesCount() . " (esperado: 2 em 4 chamadas)\n";
