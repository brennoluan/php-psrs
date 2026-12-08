<?php

declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/vendor/autoload.php';

use Nyholm\Psr7\Factory\Psr17Factory;
use Psr15\Examples\BearerAuthMiddleware;
use Psr15\Examples\ErrorCatchingMiddleware;
use Psr15\Examples\ProfileHandler;
use Psr15\Examples\TimingHeaderMiddleware;
use Psr15\Implementations\MiddlewareDispatcher;
use Psr17\Implementations\HttpFactory;

$factories = [
    'Didactic PSR-7/17' => new HttpFactory(),
    'Nyholm PSR-7/17' => new Psr17Factory(),
];

foreach ($factories as $label => $factory) {
    $pipeline = new MiddlewareDispatcher(
        fallbackHandler: new ProfileHandler($factory, $factory),
        middlewares: [
            new TimingHeaderMiddleware(),
            new ErrorCatchingMiddleware($factory, $factory),
            new BearerAuthMiddleware(['secret-2026' => 'brenno'], $factory, $factory),
        ],
    );

    $request = $factory
        ->createServerRequest('GET', 'https://api.php-standards.org/v1/profile')
        ->withHeader('Authorization', 'Bearer secret-2026');

    $response = $pipeline->handle($request);

    echo sprintf(
        "[%s] HTTP %d (%s) | Tempo=%sms | Body=%s\n",
        $label,
        $response->getStatusCode(),
        $response::class,
        $response->getHeaderLine('X-Execution-Time-Ms'),
        (string) $response->getBody(),
    );
}
