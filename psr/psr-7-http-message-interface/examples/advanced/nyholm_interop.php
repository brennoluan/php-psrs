<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Nyholm\Psr7\Response as NyholmResponse;
use Psr7\Examples\JsonResponseInspector;
use Psr7\Implementations\Response as DidacticResponse;
use Psr7\Implementations\Stream;

$inspector = new JsonResponseInspector();

$didactic = new DidacticResponse(
    200,
    ['Content-Type' => 'application/json'],
    Stream::fromString('{"engine":"didactic-psr7"}'),
);

$nyholm = new NyholmResponse(
    200,
    ['Content-Type' => 'application/json'],
    '{"engine":"nyholm-psr7"}',
);

// O mesmo serviço inspeciona ambas as implementações sem acoplamento!
foreach ([$didactic, $nyholm] as $response) {
    $info = $inspector->inspect($response);
    echo sprintf(
        "[%s] HTTP %d => %s\n",
        $response::class,
        $info['status'],
        json_encode($info['payload'], JSON_THROW_ON_ERROR),
    );
}
