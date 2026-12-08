<?php

declare(strict_types=1);

namespace Psr18\Implementations;

use Psr\Http\Client\ClientExceptionInterface;
use RuntimeException;

/**
 * Exceção base PSR-18 para falhas no envio de requisições HTTP.
 */
class HttpClientException extends RuntimeException implements ClientExceptionInterface
{
}
