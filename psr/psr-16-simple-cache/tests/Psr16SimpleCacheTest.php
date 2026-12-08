<?php

declare(strict_types=1);

namespace Psr16\Tests;

use DateInterval;
use PHPUnit\Framework\TestCase;
use Psr\SimpleCache\CacheInterface;
use Psr\SimpleCache\InvalidArgumentException;
use Psr16\Examples\ApiRateLimiter;
use Psr16\Implementations\FileSimpleCache;
use Psr16\Implementations\InMemorySimpleCache;
use Psr20\Implementations\FrozenClock;

final class Psr16SimpleCacheTest extends TestCase
{
    public function testInMemorySimpleCacheHandlesTtlZeroDeletionAndExpiration(): void
    {
        $clock = FrozenClock::fromString('2026-12-08T15:00:00+00:00');
        $cache = new InMemorySimpleCache($clock);

        self::assertInstanceOf(CacheInterface::class, $cache);

        $cache->set('greeting', 'olá', ttl: 30);
        self::assertTrue($cache->has('greeting'));
        self::assertSame('olá', $cache->get('greeting'));

        // Conforme PSR-16, TTL <= 0 DEVE remover o item imediatamente
        $cache->set('greeting', 'novo', ttl: 0);
        self::assertFalse($cache->has('greeting'));
        self::assertSame('fallback', $cache->get('greeting', 'fallback'));

        $cache->set('token', 'abc', ttl: new DateInterval('PT10S'));
        $clock->advanceBy(new DateInterval('PT11S'));
        self::assertFalse($cache->has('token'));
    }

    public function testRejectsReservedCharactersInKeys(): void
    {
        $cache = new InMemorySimpleCache();

        $this->expectException(InvalidArgumentException::class);

        $cache->set('bad/key@name', 'x');
    }

    public function testFileSimpleCachePersistsAndExpiresEntries(): void
    {
        $dir = sys_get_temp_dir() . '/php-standards-psr16-test-' . uniqid('', true);
        $clock = FrozenClock::fromString('2026-12-08T15:00:00+00:00');
        $cache = new FileSimpleCache($dir, $clock);

        try {
            $cache->set('config.mode', ['debug' => false], ttl: 15);
            self::assertTrue($cache->has('config.mode'));
            self::assertSame(['debug' => false], $cache->get('config.mode'));

            $clock->advanceBy(new DateInterval('PT20S'));
            self::assertFalse($cache->has('config.mode'));
        } finally {
            $cache->clear();
            @rmdir($dir);
        }
    }

    public function testRateLimiterEnforcesWindowLimits(): void
    {
        $clock = FrozenClock::fromString('2026-12-08T15:00:00+00:00');
        $cache = new InMemorySimpleCache($clock);
        $limiter = new ApiRateLimiter($cache, maxRequests: 2, windowSeconds: 60);

        self::assertTrue($limiter->attempt('client-1'));
        self::assertTrue($limiter->attempt('client-1'));
        self::assertFalse($limiter->attempt('client-1'));
        self::assertSame(0, $limiter->remaining('client-1'));

        $clock->advanceBy(new DateInterval('PT61S'));
        self::assertTrue($limiter->attempt('client-1'));
    }
}
