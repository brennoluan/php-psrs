<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr17\Examples\JsonResponseBuilder;
use Psr17\Implementations\HttpFactory;

$factory = new HttpFactory();
$builder = new JsonResponseBuilder($factory, $factory);

$response = $builder->json(['status' => 'healthy', 'php' => PHP_VERSION], 200);

echo sprintf(
    "HTTP %d (%s) => %s\n",
    $response->getStatusCode(),
    $response->getHeaderLine('Content-Type'),
    (string) $response->getBody(),
);
