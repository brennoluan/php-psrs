<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr7\Examples\JsonResponseInspector;
use Psr7\Implementations\Response;
use Psr7\Implementations\ServerRequest;
use Psr7\Implementations\Stream;

$request = (new ServerRequest('POST', 'https://api.example.com/v1/users?notify=true'))
    ->withHeader('Content-Type', 'application/json')
    ->withParsedBody(['name' => 'Fernanda', 'email' => 'fernanda@example.com'])
    ->withAttribute('trace_id', 'req-9081');

/** @var array{name: string, email: string} $data */
$data = $request->getParsedBody();
/** @var string $traceId */
$traceId = $request->getAttribute('trace_id', 'unknown');

$response = new Response(
    statusCode: 201,
    headers: ['Content-Type' => 'application/json', 'X-Trace-Id' => $traceId],
    body: Stream::fromString(json_encode(['created' => true, 'user' => $data['name']], JSON_THROW_ON_ERROR)),
);

$inspector = new JsonResponseInspector();
$summary = $inspector->inspect($response);

echo sprintf(
    "Status: %d %s | Content-Type: %s | Payload: %s\n",
    $summary['status'],
    $summary['reason'],
    $summary['contentType'],
    json_encode($summary['payload'], JSON_THROW_ON_ERROR),
);
