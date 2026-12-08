<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr14\Examples\AuditTrailEventInterface;
use Psr14\Examples\OrderCheckoutEvent;
use Psr14\Examples\UserRegisteredEvent;
use Psr14\Implementations\EventDispatcher;
use Psr14\Implementations\PrioritizedListenerProvider;

$provider = new PrioritizedListenerProvider();

// Listener polimórfico registrado na interface AuditTrailEventInterface:
// é acionado automaticamente para qualquer evento que implemente a interface!
$provider->addListener(
    AuditTrailEventInterface::class,
    static function (AuditTrailEventInterface $event): void {
        echo '[AUDIT] ' . $event->auditSummary() . PHP_EOL;
    },
    priority: 200,
);

$provider->addListener(
    UserRegisteredEvent::class,
    static function (UserRegisteredEvent $event): void {
        echo '[PUSH] Notificação mobile enviada para ' . $event->email . PHP_EOL;
    },
    priority: 10,
);

$dispatcher = new EventDispatcher($provider);
$dispatcher->dispatch(new UserRegisteredEvent('usr-500', 'rafael@example.com'));
$dispatcher->dispatch(new OrderCheckoutEvent('ORD-500', 899.90, 'BR'));
