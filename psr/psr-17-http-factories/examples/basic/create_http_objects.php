<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr17\Implementations\HttpFactory;

$factory = new HttpFactory();

$uri = $factory->createUri('https://api.php-standards.org/v1/psrs?status=accepted');
$request = $factory->createRequest('GET', $uri)->withHeader('Accept', 'application/json');
$response = $factory->createResponse(200)
    ->withHeader('Content-Type', 'application/json')
    ->withBody($factory->createStream('{"count":14}'));

echo sprintf("Request : %s %s\n", $request->getMethod(), (string) $request->getUri());
echo sprintf("Response: %d %s | %s\n", $response->getStatusCode(), $response->getReasonPhrase(), (string) $response->getBody());
