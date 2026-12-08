<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr15\Examples\ErrorCatchingMiddleware;
use Psr15\Examples\TimingHeaderMiddleware;
use Psr15\Implementations\MiddlewareDispatcher;
use Psr17\Implementations\HttpFactory;

$factory = new HttpFactory();

$failingHandler = new class () implements RequestHandlerInterface {
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        throw new RuntimeException('Database connection lost.');
    }
};

$pipeline = new MiddlewareDispatcher(
    fallbackHandler: $failingHandler,
    middlewares: [
        new TimingHeaderMiddleware(),
        new ErrorCatchingMiddleware($factory, $factory),
    ],
);

$response = $pipeline->handle($factory->createServerRequest('GET', 'https://api.example.com/orders'));

echo sprintf(
    "HTTP %d | Tempo: %sms | Body: %s\n",
    $response->getStatusCode(),
    $response->getHeaderLine('X-Execution-Time-Ms'),
    (string) $response->getBody(),
);
