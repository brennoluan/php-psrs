<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr17\Implementations\HttpFactory;
use Psr18\Examples\PaymentGatewayClient;
use Psr18\Implementations\NetworkException;
use Psr18\Implementations\RetryingHttpClient;
use Psr18\Implementations\StubHttpClient;

$factory = new HttpFactory();
$baseClient = new StubHttpClient();

// 1ª tentativa: falha de rede; 2ª tentativa: HTTP 503; 3ª tentativa: HTTP 201 OK
$dummyRequest = $factory->createRequest('POST', 'https://payments.example.com/v1/charges');
$baseClient->queueOutcome(new NetworkException('Temporary DNS failure', $dummyRequest));
$baseClient->queueOutcome($factory->createResponse(503)->withBody($factory->createStream('{"error":"overloaded"}')));
$baseClient->queueOutcome($factory->createResponse(201)->withBody($factory->createStream('{"transaction_id":"tx_retry_ok"}')));

$retryingClient = new RetryingHttpClient($baseClient, maxAttempts: 3);
$gateway = new PaymentGatewayClient($retryingClient, $factory, $factory);

$result = $gateway->charge('ORD-77', 5500);

echo sprintf(
    "Resultado após %d tentativas => approved=%s tx=%s\n",
    count($baseClient->sentRequests()),
    $result['approved'] ? 'sim' : 'não',
    $result['transactionId'] ?? '-',
);
