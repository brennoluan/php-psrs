<?php

declare(strict_types=1);

namespace Psr11\Implementations;

use Psr\Container\NotFoundExceptionInterface;

/**
 * Exceção lançada quando o identificador solicitado não existe no container (PSR-11).
 */
final class ServiceNotFoundException extends ContainerException implements NotFoundExceptionInterface
{
    public static function forId(string $id): self
    {
        return new self(sprintf('No entry was found for "%s" identifier.', $id));
    }
}
