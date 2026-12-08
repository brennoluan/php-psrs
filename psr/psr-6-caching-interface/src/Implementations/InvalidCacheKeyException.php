<?php

declare(strict_types=1);

namespace Psr6\Implementations;

use InvalidArgumentException as SplInvalidArgumentException;
use Psr\Cache\InvalidArgumentException;

/**
 * Exceção PSR-6 lançada quando uma chave de cache viola as regras da especificação.
 */
final class InvalidCacheKeyException extends SplInvalidArgumentException implements InvalidArgumentException
{
    public static function validateKey(string $key): void
    {
        if ($key === '') {
            throw new self('Cache key must not be empty.');
        }

        if (preg_match('/[{}()\/\\\\@:]/', $key) === 1) {
            throw new self(sprintf('Cache key "%s" contains reserved PSR-6 characters ({}()/\\@:).', $key));
        }
    }
}
