<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr17\Implementations\HttpFactory;
use Psr18\Examples\PaymentGatewayClient;
use Psr18\Implementations\StubHttpClient;

$factory = new HttpFactory();
$transport = new StubHttpClient();

$transport->queueOutcome(
    $factory->createResponse(201)
        ->withHeader('Content-Type', 'application/json')
        ->withBody($factory->createStream('{"transaction_id":"tx_9001"}')),
);
$transport->queueOutcome(
    $factory->createResponse(422)
        ->withHeader('Content-Type', 'application/json')
        ->withBody($factory->createStream('{"error":"insufficient_funds"}')),
);

$gateway = new PaymentGatewayClient($transport, $factory, $factory);

$ok = $gateway->charge('ORD-10', 12990);
$declined = $gateway->charge('ORD-11', 999900);

echo sprintf("ORD-10 => approved=%s status=%d tx=%s\n", $ok['approved'] ? 'sim' : 'não', $ok['status'], $ok['transactionId'] ?? '-');
echo sprintf("ORD-11 => approved=%s status=%d error=%s\n", $declined['approved'] ? 'sim' : 'não', $declined['status'], $declined['error'] ?? '-');
