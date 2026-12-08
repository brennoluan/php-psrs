<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr15\Examples\BearerAuthMiddleware;
use Psr15\Examples\ProfileHandler;
use Psr15\Implementations\MiddlewareDispatcher;
use Psr17\Implementations\HttpFactory;

$factory = new HttpFactory();

$pipeline = new MiddlewareDispatcher(
    fallbackHandler: new ProfileHandler($factory, $factory),
    middlewares: [
        new BearerAuthMiddleware(['tok-secret-1' => 'diego'], $factory, $factory),
    ],
);

$unauthenticated = $factory->createServerRequest('GET', 'https://api.example.com/me');
$authenticated = $unauthenticated->withHeader('Authorization', 'Bearer tok-secret-1');

$res1 = $pipeline->handle($unauthenticated);
$res2 = $pipeline->handle($authenticated);

echo sprintf("Sem token => HTTP %d | %s\n", $res1->getStatusCode(), (string) $res1->getBody());
echo sprintf("Com token => HTTP %d | %s\n", $res2->getStatusCode(), (string) $res2->getBody());
