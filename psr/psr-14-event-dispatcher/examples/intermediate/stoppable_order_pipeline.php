<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr14\Examples\OrderCheckoutEvent;
use Psr14\Implementations\EventDispatcher;
use Psr14\Implementations\PrioritizedListenerProvider;

$provider = new PrioritizedListenerProvider();

$provider->addListener(
    OrderCheckoutEvent::class,
    static function (OrderCheckoutEvent $event): void {
        $event->recordStep('fraud-check');
        if ($event->amount > 10000.0) {
            $event->reject('Valor acima do limite automático de antifraude.');
        }
    },
    priority: 100,
);

$provider->addListener(
    OrderCheckoutEvent::class,
    static function (OrderCheckoutEvent $event): void {
        $event->recordStep('charge-payment');
    },
    priority: 50,
);

$dispatcher = new EventDispatcher($provider);

$approved = $dispatcher->dispatch(new OrderCheckoutEvent('ORD-1', 250.0, 'BR'));
$blocked = $dispatcher->dispatch(new OrderCheckoutEvent('ORD-2', 25000.0, 'BR'));

echo 'ORD-1 etapas: ' . implode(' -> ', $approved->executedSteps()) . PHP_EOL;
echo 'ORD-2 etapas: ' . implode(' -> ', $blocked->executedSteps()) . ' | Rejeitado: ' . ($blocked->rejectionReason() ?? 'não') . PHP_EOL;
