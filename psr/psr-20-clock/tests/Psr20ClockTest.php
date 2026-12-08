<?php

declare(strict_types=1);

namespace Psr20\Tests;

use DateInterval;
use DateTimeImmutable;
use DateTimeZone;
use PHPUnit\Framework\TestCase;
use Psr\Clock\ClockInterface;
use Psr20\Examples\AccessTokenService;
use Psr20\Examples\SubscriptionRenewalPolicy;
use Psr20\Implementations\FrozenClock;
use Psr20\Implementations\SystemClock;

final class Psr20ClockTest extends TestCase
{
    public function testSystemClockImplementsContractAndRespectsTimezone(): void
    {
        $clock = new SystemClock(new DateTimeZone('America/Sao_Paulo'));

        self::assertInstanceOf(ClockInterface::class, $clock);
        self::assertSame('America/Sao_Paulo', $clock->now()->getTimezone()->getName());
    }

    public function testFrozenClockSupportsDeterministicTimeTravel(): void
    {
        $clock = FrozenClock::fromString('2026-12-08T10:00:00+00:00');
        $service = new AccessTokenService($clock, ttlSeconds: 600);

        $token = $service->issue('usr-1');
        self::assertTrue($service->isValid($token));

        $clock->advanceBy(new DateInterval('PT599S'));
        self::assertTrue($service->isValid($token));

        $clock->advanceBy(new DateInterval('PT1S'));
        self::assertFalse($service->isValid($token));
    }

    public function testSubscriptionRenewalPolicyTransitionsDeterministically(): void
    {
        $dueDate = new DateTimeImmutable('2026-12-10T00:00:00+00:00');
        $clock = FrozenClock::fromString('2026-12-10T00:00:00+00:00');
        $policy = new SubscriptionRenewalPolicy($clock, gracePeriodDays: 3);

        self::assertSame('active', $policy->evaluateStatus($dueDate));

        $clock->advanceBy(new DateInterval('P2D'));
        self::assertSame('grace_period', $policy->evaluateStatus($dueDate));

        $clock->advanceBy(new DateInterval('P2D'));
        self::assertSame('suspended', $policy->evaluateStatus($dueDate));
    }
}
