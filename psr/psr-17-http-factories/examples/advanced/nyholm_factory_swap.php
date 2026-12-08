<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Nyholm\Psr7\Factory\Psr17Factory;
use Psr17\Examples\JsonResponseBuilder;
use Psr17\Implementations\HttpFactory;

// Troca transparente entre nossa HttpFactory didática e a Nyholm\Psr7\Factory\Psr17Factory
$factories = [
    'Didactic HttpFactory' => new HttpFactory(),
    'Nyholm Psr17Factory' => new Psr17Factory(),
];

foreach ($factories as $label => $factory) {
    $builder = new JsonResponseBuilder($factory, $factory);
    $response = $builder->json(['factory' => $label, 'interoperable' => true], 201);

    echo sprintf(
        "[%s] Classe concreta: %s | HTTP %d | Body: %s\n",
        $label,
        $response::class,
        $response->getStatusCode(),
        (string) $response->getBody(),
    );
}
