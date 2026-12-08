<?php

declare(strict_types=1);

namespace Psr18\Implementations;

use Psr\Http\Client\ClientInterface;
use Psr\Http\Client\NetworkExceptionInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Decorator PSR-18 que repete automaticamente requisições idempotentes em falhas de rede ou HTTP 503.
 */
final readonly class RetryingHttpClient implements ClientInterface
{
    public function __construct(
        private ClientInterface $innerClient,
        private int $maxAttempts = 3,
    ) {
    }

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $attempt = 0;

        while (true) {
            $attempt++;

            try {
                $response = $this->innerClient->sendRequest($request);
            } catch (NetworkExceptionInterface $exception) {
                if ($attempt >= $this->maxAttempts) {
                    throw $exception;
                }

                continue;
            }

            if ($response->getStatusCode() !== 503 || $attempt >= $this->maxAttempts) {
                return $response;
            }
        }
    }
}
