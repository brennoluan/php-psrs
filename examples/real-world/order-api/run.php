<?php

declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/vendor/autoload.php';

use PhpStandards\RealWorld\OrderApi\OrderApiApplication;
use Psr\Http\Server\RequestHandlerInterface;
use Psr17\Implementations\HttpFactory;
use Psr20\Implementations\FrozenClock;
use Psr3\Implementations\ConsoleLogger;

$logger = new ConsoleLogger();
$clock = FrozenClock::fromString('2026-12-08T20:00:00+00:00');
$container = OrderApiApplication::buildContainer($logger, $clock);

/** @var HttpFactory $httpFactory */
$httpFactory = $container->get(HttpFactory::class);
/** @var RequestHandlerInterface $app */
$app = $container->get(RequestHandlerInterface::class);

// 1. Criação de pedido autenticado com Idempotency-Key
$createReq = $httpFactory->createServerRequest('POST', 'https://shop.example.com/api/v1/orders')
    ->withHeader('Authorization', 'Bearer tok-order-api')
    ->withHeader('Idempotency-Key', 'req-key-001')
    ->withParsedBody(['total' => 259.90]);

$res1 = $app->handle($createReq);
echo sprintf("POST /api/v1/orders (1ª vez) => HTTP %d | Link: %s\nBody: %s\n\n", $res1->getStatusCode(), $res1->getHeaderLine('Link'), (string) $res1->getBody());

// 2. Replay idempotente (atendido pelo cache PSR-16 sem duplicar pedido!)
$res2 = $app->handle($createReq);
echo sprintf("POST /api/v1/orders (replay) => HTTP %d | Replay=%s\nBody: %s\n\n", $res2->getStatusCode(), $res2->getHeaderLine('X-Idempotent-Replay'), (string) $res2->getBody());

// 3. Consulta GET do pedido criado
$getReq = $httpFactory->createServerRequest('GET', 'https://shop.example.com/api/v1/orders/ORD-1')
    ->withHeader('Authorization', 'Bearer tok-order-api');

$res3 = $app->handle($getReq);
echo sprintf("GET /api/v1/orders/ORD-1     => HTTP %d | Tempo=%sms\nBody: %s\n", $res3->getStatusCode(), $res3->getHeaderLine('X-Execution-Time-Ms'), (string) $res3->getBody());
