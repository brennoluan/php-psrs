<?php

declare(strict_types=1);

namespace Psr15\Examples;

use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * Handler final PSR-15 que devolve o perfil do usuário autenticado.
 */
final readonly class ProfileHandler implements RequestHandlerInterface
{
    public function __construct(
        private ResponseFactoryInterface $responseFactory,
        private StreamFactoryInterface $streamFactory,
    ) {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        /** @var string $user */
        $user = $request->getAttribute('authenticated_user', 'guest');

        $payload = json_encode([
            'user' => $user,
            'path' => $request->getUri()->getPath(),
        ], JSON_THROW_ON_ERROR);

        return $this->responseFactory
            ->createResponse(200)
            ->withHeader('Content-Type', 'application/json')
            ->withBody($this->streamFactory->createStream($payload));
    }
}
