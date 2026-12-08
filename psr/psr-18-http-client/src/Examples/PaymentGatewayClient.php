<?php

declare(strict_types=1);

namespace Psr18\Examples;

use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;

/**
 * SDK de gateway de pagamentos 100% agnóstico a cliente HTTP (PSR-18 + PSR-17).
 */
final readonly class PaymentGatewayClient
{
    public function __construct(
        private ClientInterface $httpClient,
        private RequestFactoryInterface $requestFactory,
        private StreamFactoryInterface $streamFactory,
        private string $baseUrl = 'https://payments.example.com',
    ) {
    }

    /**
     * @return array{approved: bool, status: int, transactionId: ?string, error: ?string}
     */
    public function charge(string $orderId, int $amountCents): array
    {
        $payload = json_encode([
            'order_id' => $orderId,
            'amount_cents' => $amountCents,
        ], JSON_THROW_ON_ERROR);

        $request = $this->requestFactory
            ->createRequest('POST', rtrim($this->baseUrl, '/') . '/v1/charges')
            ->withHeader('Content-Type', 'application/json')
            ->withHeader('Accept', 'application/json')
            ->withBody($this->streamFactory->createStream($payload));

        try {
            $response = $this->httpClient->sendRequest($request);
        } catch (ClientExceptionInterface $exception) {
            return [
                'approved' => false,
                'status' => 0,
                'transactionId' => null,
                'error' => $exception->getMessage(),
            ];
        }

        /** @var array{transaction_id?: string, error?: string} $data */
        $data = json_decode((string) $response->getBody(), true, 512, JSON_THROW_ON_ERROR);

        return [
            'approved' => $response->getStatusCode() >= 200 && $response->getStatusCode() < 300,
            'status' => $response->getStatusCode(),
            'transactionId' => $data['transaction_id'] ?? null,
            'error' => $data['error'] ?? null,
        ];
    }
}
