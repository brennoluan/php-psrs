<?php

declare(strict_types=1);

namespace Psr14\Tests;

use PHPUnit\Framework\TestCase;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\EventDispatcher\ListenerProviderInterface;
use Psr14\Examples\AuditTrailEventInterface;
use Psr14\Examples\OrderCheckoutEvent;
use Psr14\Examples\UserRegisteredEvent;
use Psr14\Implementations\EventDispatcher;
use Psr14\Implementations\PrioritizedListenerProvider;
use RuntimeException;

final class Psr14EventDispatcherTest extends TestCase
{
    public function testDispatcherReturnsExactSameEventInstanceAndRespectsPriorities(): void
    {
        $provider = new PrioritizedListenerProvider();
        $trace = [];

        $provider->addListener(
            UserRegisteredEvent::class,
            static function (UserRegisteredEvent $event) use (&$trace): void {
                $trace[] = 'low:' . $event->userId;
            },
            priority: 1,
        );

        $provider->addListener(
            AuditTrailEventInterface::class,
            static function (AuditTrailEventInterface $event) use (&$trace): void {
                $trace[] = 'audit:' . $event->auditSummary();
            },
            priority: 50,
        );

        $dispatcher = new EventDispatcher($provider);
        $event = new UserRegisteredEvent('u-1', 'dev@example.com');

        self::assertInstanceOf(EventDispatcherInterface::class, $dispatcher);
        self::assertInstanceOf(ListenerProviderInterface::class, $provider);

        $returned = $dispatcher->dispatch($event);

        self::assertSame($event, $returned);
        self::assertSame(['audit:UserRegistered(u-1, dev@example.com)', 'low:u-1'], $trace);
    }

    public function testStopsPropagationWhenStoppableEventRequestsIt(): void
    {
        $provider = new PrioritizedListenerProvider();

        $provider->addListener(
            OrderCheckoutEvent::class,
            static function (OrderCheckoutEvent $event): void {
                $event->recordStep('step-1');
                $event->reject('Blocked by risk engine');
            },
            priority: 10,
        );

        $provider->addListener(
            OrderCheckoutEvent::class,
            static function (OrderCheckoutEvent $event): void {
                $event->recordStep('step-2-should-not-run');
            },
            priority: 5,
        );

        $dispatcher = new EventDispatcher($provider);
        $event = new OrderCheckoutEvent('ORD-99', 99999.0, 'BR');
        $dispatcher->dispatch($event);

        self::assertTrue($event->isPropagationStopped());
        self::assertSame(['step-1'], $event->executedSteps());
        self::assertSame('Blocked by risk engine', $event->rejectionReason());
    }

    public function testDoesNotSwallowExceptionsThrownByListeners(): void
    {
        $provider = new PrioritizedListenerProvider();
        $provider->addListener(
            UserRegisteredEvent::class,
            static function (): void {
                throw new RuntimeException('Downstream failure');
            },
        );

        $dispatcher = new EventDispatcher($provider);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Downstream failure');

        $dispatcher->dispatch(new UserRegisteredEvent('u-2', 'fail@example.com'));
    }
}
