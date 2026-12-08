<?php

declare(strict_types=1);

namespace Psr1\Examples;

/**
 * Valida identificadores de acordo com as convenções nominais da PSR-1.
 */
final class NamingConventionValidator
{
    public function isValidClassName(string $name): bool
    {
        return preg_match('/^[A-Z][a-zA-Z0-9]*$/', $name) === 1;
    }

    public function isValidConstantName(string $name): bool
    {
        return preg_match('/^[A-Z][A-Z0-9_]*$/', $name) === 1;
    }

    public function isValidMethodName(string $name): bool
    {
        if (str_starts_with($name, '__')) {
            return in_array(
                $name,
                [
                    '__construct',
                    '__destruct',
                    '__call',
                    '__callStatic',
                    '__get',
                    '__set',
                    '__isset',
                    '__unset',
                    '__sleep',
                    '__wakeup',
                    '__serialize',
                    '__unserialize',
                    '__toString',
                    '__invoke',
                    '__set_state',
                    '__clone',
                    '__debugInfo',
                ],
                true,
            );
        }

        return preg_match('/^[a-z][a-zA-Z0-9]*$/', $name) === 1;
    }
}
