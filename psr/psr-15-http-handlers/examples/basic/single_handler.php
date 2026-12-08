<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr15\Examples\ProfileHandler;
use Psr17\Implementations\HttpFactory;

$factory = new HttpFactory();
$handler = new ProfileHandler($factory, $factory);

$request = $factory->createServerRequest('GET', 'https://api.example.com/me')
    ->withAttribute('authenticated_user', 'carla');

$response = $handler->handle($request);

echo sprintf("HTTP %d | %s\n", $response->getStatusCode(), (string) $response->getBody());
