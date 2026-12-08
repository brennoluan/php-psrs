<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr14\Examples\UserRegisteredEvent;
use Psr14\Implementations\EventDispatcher;
use Psr14\Implementations\PrioritizedListenerProvider;

$provider = new PrioritizedListenerProvider();

$provider->addListener(
    UserRegisteredEvent::class,
    static function (UserRegisteredEvent $event): void {
        echo sprintf("[WelcomeMail] Enviando boas-vindas para %s\n", $event->email);
    },
);

$provider->addListener(
    UserRegisteredEvent::class,
    static function (UserRegisteredEvent $event): void {
        echo sprintf("[CRM] Criando lead para usuário %s\n", $event->userId);
    },
);

$dispatcher = new EventDispatcher($provider);
$dispatcher->dispatch(new UserRegisteredEvent('usr-101', 'marina@example.com'));
