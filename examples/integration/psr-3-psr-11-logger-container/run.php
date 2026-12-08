<?php

declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/vendor/autoload.php';

use Psr\Container\ContainerInterface;
use Psr\Log\LoggerInterface;
use Psr\Log\LogLevel;
use Psr11\Implementations\AutowiringContainer;
use Psr3\Examples\AuthenticationService;
use Psr3\Implementations\ConsoleLogger;

$container = new AutowiringContainer();

// PSR-11 fornece o contrato PSR-3 como singleton
$container->set(
    LoggerInterface::class,
    static fn (): LoggerInterface => new ConsoleLogger(LogLevel::INFO),
);

$container->set(
    AuthenticationService::class,
    static function (ContainerInterface $c): AuthenticationService {
        /** @var LoggerInterface $logger */
        $logger = $c->get(LoggerInterface::class);

        return new AuthenticationService(
            ['admin@php-standards.org' => password_hash('php85', PASSWORD_BCRYPT)],
            $logger,
        );
    },
);

/** @var AuthenticationService $auth */
$auth = $container->get(AuthenticationService::class);
$auth->authenticate('admin@php-standards.org', 'wrong');
$auth->authenticate('admin@php-standards.org', 'php85');
