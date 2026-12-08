<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr17\Implementations\HttpFactory;
use Psr18\Implementations\StubHttpClient;

$factory = new HttpFactory();
$client = new StubHttpClient();

// Regra PSR-18: HTTP 404 é uma resposta válida, não uma exceção
$client->queueOutcome(
    $factory->createResponse(404)
        ->withHeader('Content-Type', 'application/json')
        ->withBody($factory->createStream('{"error":"resource_not_found"}')),
);

$request = $factory->createRequest('GET', 'https://api.example.com/v1/books/999');
$response = $client->sendRequest($request);

echo sprintf(
    "HTTP %d %s (sem lançar exceção!) => %s\n",
    $response->getStatusCode(),
    $response->getReasonPhrase(),
    (string) $response->getBody(),
);
