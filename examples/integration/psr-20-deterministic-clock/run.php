<?php

declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/vendor/autoload.php';

use Psr16\Implementations\InMemorySimpleCache;
use Psr20\Implementations\FrozenClock;
use Psr6\Implementations\InMemoryCachePool;

$clock = FrozenClock::fromString('2026-12-08T18:00:00+00:00');
$psr6 = new InMemoryCachePool($clock);
$psr16 = new InMemorySimpleCache($clock);

$item = $psr6->getItem('session.token')->set('abc-123')->expiresAfter(300);
$psr6->save($item);
$psr16->set('session.token', 'abc-123', ttl: 300);

echo sprintf("t = 0s   | PSR-6 hit=%s | PSR-16 has=%s\n", $psr6->hasItem('session.token') ? 'sim' : 'não', $psr16->has('session.token') ? 'sim' : 'não');

$clock->advanceBy(new DateInterval('PT299S'));
echo sprintf("t = 299s | PSR-6 hit=%s | PSR-16 has=%s\n", $psr6->hasItem('session.token') ? 'sim' : 'não', $psr16->has('session.token') ? 'sim' : 'não');

$clock->advanceBy(new DateInterval('PT1S'));
echo sprintf("t = 300s | PSR-6 hit=%s | PSR-16 has=%s\n", $psr6->hasItem('session.token') ? 'sim' : 'não', $psr16->has('session.token') ? 'sim' : 'não');
