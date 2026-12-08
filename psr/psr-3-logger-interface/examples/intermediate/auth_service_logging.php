<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr3\Examples\AuthenticationService;
use Psr3\Implementations\ConsoleLogger;

$users = [
    'ana@example.com' => password_hash('segredo-forte-123', PASSWORD_BCRYPT),
];

$auth = new AuthenticationService($users, new ConsoleLogger());

$auth->authenticate('ana@example.com', 'senha-errada');
$auth->authenticate('ana@example.com', 'outra-errada');
$auth->authenticate('ana@example.com', 'terceira-errada');
$auth->authenticate('ana@example.com', 'segredo-forte-123');
