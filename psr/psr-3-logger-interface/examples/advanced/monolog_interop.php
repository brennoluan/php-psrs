<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Monolog\Handler\StreamHandler;
use Monolog\Level;
use Monolog\Logger as MonologLogger;
use Monolog\Processor\PsrLogMessageProcessor;
use Psr3\Examples\AuthenticationService;

// Interoperabilidade real: trocamos nossa implementação didática pelo Monolog
// sem modificar uma única linha de AuthenticationService!
$monolog = new MonologLogger('auth');
$monolog->pushProcessor(new PsrLogMessageProcessor());
$monolog->pushHandler(new StreamHandler('php://stdout', Level::Debug));

$users = [
    'dev@php-standards.org' => password_hash('php85-rocks', PASSWORD_BCRYPT),
];

$auth = new AuthenticationService($users, $monolog);

$auth->authenticate('dev@php-standards.org', 'wrong-pass');
$auth->authenticate('dev@php-standards.org', 'php85-rocks');
