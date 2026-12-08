<?php

declare(strict_types=1);

namespace Psr18\Implementations;

use Closure;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Throwable;

/**
 * Cliente HTTP determinístico aderente à PSR-18 para exemplos offline e testes automatizados.
 *
 * Regra essencial da PSR-18 respeitada: respostas 4xx e 5xx são retornadas normalmente
 * como ResponseInterface — NUNCA convertidas automaticamente em exceções.
 */
final class StubHttpClient implements ClientInterface
{
    /** @var list<ResponseInterface|Throwable|Closure(RequestInterface): ResponseInterface> */
    private array $queue = [];

    /** @var list<RequestInterface> */
    private array $sentRequests = [];

    /**
     * @param ResponseInterface|Throwable|callable(RequestInterface): ResponseInterface $outcome
     */
    public function queueOutcome(ResponseInterface|Throwable|callable $outcome): void
    {
        $this->queue[] = is_callable($outcome) ? Closure::fromCallable($outcome) : $outcome;
    }

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        if ($request->getUri()->getHost() === '') {
            throw new RequestException('Request URI must include a non-empty host.', $request);
        }

        $this->sentRequests[] = $request;

        if ($this->queue === []) {
            throw new NetworkException('No queued response available in StubHttpClient.', $request);
        }

        $outcome = array_shift($this->queue);

        if ($outcome instanceof Throwable) {
            throw $outcome;
        }

        if ($outcome instanceof Closure) {
            return $outcome($request);
        }

        return $outcome;
    }

    /**
     * @return list<RequestInterface>
     */
    public function sentRequests(): array
    {
        return $this->sentRequests;
    }
}
