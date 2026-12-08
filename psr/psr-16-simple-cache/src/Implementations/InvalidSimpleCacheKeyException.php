<?php

declare(strict_types=1);

namespace Psr16\Implementations;

use InvalidArgumentException as SplInvalidArgumentException;
use Psr\SimpleCache\InvalidArgumentException;

/**
 * Exceção PSR-16 lançada quando uma chave de cache é inválida.
 */
final class InvalidSimpleCacheKeyException extends SplInvalidArgumentException implements InvalidArgumentException
{
    public static function validateKey(string $key): void
    {
        if ($key === '') {
            throw new self('Simple cache key must not be empty.');
        }

        if (preg_match('/[{}()\/\\\\@:]/', $key) === 1) {
            throw new self(sprintf('Simple cache key "%s" contains reserved PSR-16 characters ({}()/\\@:).', $key));
        }
    }
}
