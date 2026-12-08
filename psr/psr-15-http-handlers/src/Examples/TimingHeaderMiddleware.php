<?php

declare(strict_types=1);

namespace Psr15\Examples;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * Middleware PSR-15 que mede o tempo de processamento e injeta X-Execution-Time-Ms na resposta.
 */
final class TimingHeaderMiddleware implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $start = hrtime(true);
        $response = $handler->handle($request);
        $elapsedMs = (hrtime(true) - $start) / 1_000_000;

        return $response->withHeader('X-Execution-Time-Ms', sprintf('%.3f', $elapsedMs));
    }
}
