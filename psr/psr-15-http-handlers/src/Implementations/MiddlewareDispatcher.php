<?php

declare(strict_types=1);

namespace Psr15\Implementations;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * Dispatcher de pipeline PSR-15 (padrão Onion / FIFO) reentrante e imutável por requisição.
 */
final readonly class MiddlewareDispatcher implements RequestHandlerInterface
{
    /**
     * @param list<MiddlewareInterface> $middlewares
     */
    public function __construct(
        private RequestHandlerInterface $fallbackHandler,
        private array $middlewares = [],
    ) {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return $this->dispatchAt(0, $request);
    }

    private function dispatchAt(int $index, ServerRequestInterface $request): ResponseInterface
    {
        if (!isset($this->middlewares[$index])) {
            return $this->fallbackHandler->handle($request);
        }

        $middleware = $this->middlewares[$index];
        $next = new class ($this, $index + 1) implements RequestHandlerInterface {
            public function __construct(
                private readonly MiddlewareDispatcher $dispatcher,
                private readonly int $nextIndex,
            ) {
            }

            public function handle(ServerRequestInterface $request): ResponseInterface
            {
                return $this->dispatcher->handleFromIndex($this->nextIndex, $request);
            }
        };

        return $middleware->process($request, $next);
    }

    /**
     * @internal
     */
    public function handleFromIndex(int $index, ServerRequestInterface $request): ResponseInterface
    {
        return $this->dispatchAt($index, $request);
    }
}
