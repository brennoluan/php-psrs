<?php

declare(strict_types=1);

namespace Psr18\Tests;

use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Client\NetworkExceptionInterface;
use Psr\Http\Client\RequestExceptionInterface;
use Psr17\Implementations\HttpFactory;
use Psr18\Examples\PaymentGatewayClient;
use Psr18\Implementations\NetworkException;
use Psr18\Implementations\RetryingHttpClient;
use Psr18\Implementations\StubHttpClient;

final class Psr18HttpClientTest extends TestCase
{
    public function testReturns4xxAnd5xxResponsesWithoutThrowing(): void
    {
        $factory = new HttpFactory();
        $client = new StubHttpClient();

        self::assertInstanceOf(ClientInterface::class, $client);

        $client->queueOutcome($factory->createResponse(500)->withBody($factory->createStream('server error')));

        $response = $client->sendRequest($factory->createRequest('GET', 'https://example.org/status'));

        self::assertSame(500, $response->getStatusCode());
        self::assertSame('server error', (string) $response->getBody());
    }

    public function testThrowsRequestExceptionWhenUriHasNoHost(): void
    {
        $factory = new HttpFactory();
        $client = new StubHttpClient();

        $this->expectException(RequestExceptionInterface::class);

        $client->sendRequest($factory->createRequest('GET', '/relative-only'));
    }

    public function testRetryingClientRecoversFromNetworkAnd503Failures(): void
    {
        $factory = new HttpFactory();
        $stub = new StubHttpClient();
        $req = $factory->createRequest('POST', 'https://payments.example.com/v1/charges');

        $stub->queueOutcome(new NetworkException('Timeout', $req));
        $stub->queueOutcome($factory->createResponse(503)->withBody($factory->createStream('{"error":"busy"}')));
        $stub->queueOutcome($factory->createResponse(201)->withBody($factory->createStream('{"transaction_id":"tx_1"}')));

        $gateway = new PaymentGatewayClient(new RetryingHttpClient($stub, 3), $factory, $factory);
        $result = $gateway->charge('ORD-1', 1000);

        self::assertTrue($result['approved']);
        self::assertSame('tx_1', $result['transactionId']);
        self::assertCount(3, $stub->sentRequests());
    }

    public function testRetryingClientPropagatesNetworkExceptionAfterExhaustingAttempts(): void
    {
        $factory = new HttpFactory();
        $stub = new StubHttpClient();
        $req = $factory->createRequest('GET', 'https://example.org/ping');

        $stub->queueOutcome(new NetworkException('Refused 1', $req));
        $stub->queueOutcome(new NetworkException('Refused 2', $req));

        $retrying = new RetryingHttpClient($stub, maxAttempts: 2);

        $this->expectException(NetworkExceptionInterface::class);

        $retrying->sendRequest($req);
    }
}
