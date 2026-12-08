<?php

declare(strict_types=1);

namespace Psr18\Implementations;

use Psr\Http\Client\NetworkExceptionInterface;
use Psr\Http\Message\RequestInterface;
use Throwable;

/**
 * Exceção PSR-18 lançada quando a requisição falha por erro de rede (DNS, timeout, conexão recusada).
 */
final class NetworkException extends HttpClientException implements NetworkExceptionInterface
{
    public function __construct(
        string $message,
        private readonly RequestInterface $request,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }

    public function getRequest(): RequestInterface
    {
        return $this->request;
    }
}
