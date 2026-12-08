<?php

declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/vendor/autoload.php';

use Nyholm\Psr7\Factory\Psr17Factory;
use Psr18\Examples\PaymentGatewayClient;
use Psr18\Implementations\RetryingHttpClient;
use Psr18\Implementations\StubHttpClient;

$nyholmFactory = new Psr17Factory();
$transport = new StubHttpClient();

$transport->queueOutcome(
    $nyholmFactory->createResponse(503)->withBody($nyholmFactory->createStream('{"error":"temporarily_unavailable"}')),
);
$transport->queueOutcome(
    $nyholmFactory->createResponse(201)->withBody($nyholmFactory->createStream('{"transaction_id":"tx_nyholm_1"}')),
);

$client = new RetryingHttpClient($transport, maxAttempts: 2);
$gateway = new PaymentGatewayClient($client, $nyholmFactory, $nyholmFactory);

$result = $gateway->charge('ORD-INT-1', 19900);

echo sprintf(
    "Cobrança via Nyholm PSR-17 + PSR-18 => approved=%s status=%d tx=%s tentativas=%d\n",
    $result['approved'] ? 'sim' : 'não',
    $result['status'],
    $result['transactionId'] ?? '-',
    count($transport->sentRequests()),
);
