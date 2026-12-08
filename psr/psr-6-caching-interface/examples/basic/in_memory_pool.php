<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr6\Implementations\InMemoryCachePool;

$pool = new InMemoryCachePool();

$item = $pool->getItem('settings.theme');
if (!$item->isHit()) {
    echo "Cache MISS — computando e salvando valor...\n";
    $item->set('dark-mode')->expiresAfter(60);
    $pool->save($item);
}

$cached = $pool->getItem('settings.theme');
/** @var string $theme */
$theme = $cached->get();
echo sprintf("Cache HIT=%s | Valor=%s\n", $cached->isHit() ? 'true' : 'false', $theme);
