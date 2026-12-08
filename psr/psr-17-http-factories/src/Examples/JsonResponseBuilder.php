<?php

declare(strict_types=1);

namespace Psr17\Examples;

use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;

/**
 * Construtor de respostas JSON desacoplado de qualquer biblioteca PSR-7 concreta.
 * Recebe apenas contratos PSR-17 (ResponseFactoryInterface e StreamFactoryInterface).
 */
final readonly class JsonResponseBuilder
{
    public function __construct(
        private ResponseFactoryInterface $responseFactory,
        private StreamFactoryInterface $streamFactory,
    ) {
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function json(array $payload, int $statusCode = 200): ResponseInterface
    {
        $encoded = json_encode($payload, JSON_THROW_ON_ERROR);
        $stream = $this->streamFactory->createStream($encoded);

        return $this->responseFactory
            ->createResponse($statusCode)
            ->withHeader('Content-Type', 'application/json; charset=utf-8')
            ->withBody($stream);
    }
}
