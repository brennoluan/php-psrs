<?php

declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/vendor/autoload.php';

use Psr14\Examples\AuditTrailEventInterface;
use Psr14\Examples\OrderCheckoutEvent;
use Psr14\Examples\UserRegisteredEvent;
use Psr14\Implementations\EventDispatcher;
use Psr14\Implementations\PrioritizedListenerProvider;
use Psr3\Implementations\ConsoleLogger;

$logger = new ConsoleLogger();
$provider = new PrioritizedListenerProvider();

$provider->addListener(
    AuditTrailEventInterface::class,
    static function (AuditTrailEventInterface $event) use ($logger): void {
        $logger->info('Evento de domínio auditado: {summary}', [
            'summary' => $event->auditSummary(),
            'event_class' => $event::class,
        ]);
    },
);

$dispatcher = new EventDispatcher($provider);
$dispatcher->dispatch(new UserRegisteredEvent('usr-77', 'julia@example.com'));
$dispatcher->dispatch(new OrderCheckoutEvent('ORD-88', 450.00, 'BR'));
