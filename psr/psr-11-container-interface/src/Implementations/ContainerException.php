<?php

declare(strict_types=1);

namespace Psr11\Implementations;

use Psr\Container\ContainerExceptionInterface;
use RuntimeException;

/**
 * Exceção genérica de falha na resolução de um serviço no container (PSR-11).
 */
class ContainerException extends RuntimeException implements ContainerExceptionInterface
{
}
