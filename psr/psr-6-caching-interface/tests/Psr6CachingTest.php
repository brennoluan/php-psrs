<?php

declare(strict_types=1);

namespace Psr6\Tests;

use DateInterval;
use PHPUnit\Framework\TestCase;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Cache\InvalidArgumentException;
use Psr20\Implementations\FrozenClock;
use Psr6\Examples\CachedProductCatalog;
use Psr6\Implementations\InMemoryCachePool;

final class Psr6CachingTest extends TestCase
{
    public function testDistinguishesCachedNullFromCacheMissUsingIsHit(): void
    {
        $pool = new InMemoryCachePool();

        self::assertInstanceOf(CacheItemPoolInterface::class, $pool);

        $miss = $pool->getItem('nullable.key');
        self::assertFalse($miss->isHit());
        self::assertNull($miss->get());

        $miss->set(null);
        $pool->save($miss);

        $hit = $pool->getItem('nullable.key');
        self::assertTrue($hit->isHit());
        self::assertNull($hit->get());
    }

    public function testSupportsDeferredBatchCommitAndExpirationWithClock(): void
    {
        $clock = FrozenClock::fromString('2026-12-08T12:00:00+00:00');
        $pool = new InMemoryCachePool($clock);

        $itemA = $pool->getItem('item.a')->set('alpha')->expiresAfter(60);
        $itemB = $pool->getItem('item.b')->set('beta')->expiresAfter(new DateInterval('PT2M'));

        $pool->saveDeferred($itemA);
        $pool->saveDeferred($itemB);
        self::assertTrue($pool->commit());

        self::assertTrue($pool->hasItem('item.a'));
        self::assertTrue($pool->hasItem('item.b'));

        $clock->advanceBy(new DateInterval('PT61S'));

        self::assertFalse($pool->hasItem('item.a'));
        self::assertTrue($pool->hasItem('item.b'));
    }

    public function testRejectsReservedCharactersInCacheKeys(): void
    {
        $pool = new InMemoryCachePool();

        $this->expectException(InvalidArgumentException::class);

        $pool->getItem('invalid:key/with@reserved');
    }

    public function testCachedProductCatalogCachesHitsAndNullMisses(): void
    {
        $pool = new InMemoryCachePool();
        $catalog = new CachedProductCatalog($pool, [
            'SKU-1' => ['sku' => 'SKU-1', 'name' => 'Mouse', 'price' => 199.90],
        ]);

        self::assertNotNull($catalog->findBySku('SKU-1'));
        self::assertNotNull($catalog->findBySku('SKU-1'));
        self::assertNull($catalog->findBySku('SKU-UNKNOWN'));
        self::assertNull($catalog->findBySku('SKU-UNKNOWN'));

        self::assertSame(2, $catalog->originQueriesCount());
    }
}
