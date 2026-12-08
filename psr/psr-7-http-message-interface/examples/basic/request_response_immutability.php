<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr7\Implementations\Request;
use Psr7\Implementations\Response;
use Psr7\Implementations\Stream;

$originalRequest = new Request('GET', 'https://api.example.com/v1/orders?page=1');

// Imutabilidade PSR-7: withHeader() retorna uma NOVA instância sem modificar a original!
$authenticatedRequest = $originalRequest
    ->withHeader('Authorization', 'Bearer token-123')
    ->withHeader('Accept', 'application/json');

echo 'Original possui Authorization?    : ' . ($originalRequest->hasHeader('Authorization') ? 'sim' : 'não') . PHP_EOL;
echo 'Autenticada possui Authorization? : ' . ($authenticatedRequest->hasHeader('Authorization') ? 'sim' : 'não') . PHP_EOL;
echo 'Host derivado da URI              : ' . $authenticatedRequest->getHeaderLine('Host') . PHP_EOL;

$response = (new Response(201))
    ->withHeader('Content-Type', 'application/json')
    ->withBody(Stream::fromString('{"id":"ORD-42","status":"created"}'));

echo sprintf("Response: HTTP/%s %d %s | Body=%s\n", $response->getProtocolVersion(), $response->getStatusCode(), $response->getReasonPhrase(), (string) $response->getBody());
