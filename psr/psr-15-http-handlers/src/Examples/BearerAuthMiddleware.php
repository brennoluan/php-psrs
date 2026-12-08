<?php

declare(strict_types=1);

namespace Psr15\Examples;

use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * Middleware PSR-15 de autenticação via Bearer Token.
 * Usa exclusivamente PSR-17 para fabricar respostas 401 sem acoplar-se a uma lib PSR-7.
 */
final readonly class BearerAuthMiddleware implements MiddlewareInterface
{
    /**
     * @param array<string, string> $tokensToUsers Mapa token => username
     */
    public function __construct(
        private array $tokensToUsers,
        private ResponseFactoryInterface $responseFactory,
        private StreamFactoryInterface $streamFactory,
    ) {
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $header = $request->getHeaderLine('Authorization');

        if (!str_starts_with($header, 'Bearer ')) {
            return $this->unauthorized('Missing Bearer token.');
        }

        $token = substr($header, 7);
        $user = $this->tokensToUsers[$token] ?? null;

        if ($user === null) {
            return $this->unauthorized('Invalid Bearer token.');
        }

        return $handler->handle($request->withAttribute('authenticated_user', $user));
    }

    private function unauthorized(string $reason): ResponseInterface
    {
        $payload = json_encode(['error' => 'Unauthorized', 'reason' => $reason], JSON_THROW_ON_ERROR);

        return $this->responseFactory
            ->createResponse(401)
            ->withHeader('Content-Type', 'application/json')
            ->withHeader('WWW-Authenticate', 'Bearer')
            ->withBody($this->streamFactory->createStream($payload));
    }
}
