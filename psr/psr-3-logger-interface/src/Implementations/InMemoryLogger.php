<?php

declare(strict_types=1);

namespace Psr3\Implementations;

use Psr\Log\AbstractLogger;
use Psr\Log\InvalidArgumentException;
use Psr\Log\LogLevel;
use Stringable;

/**
 * Implementação didática em memória da PSR-3 (Psr\Log\LoggerInterface).
 *
 * Útil tanto para demonstrar as regras da especificação (validação de nível RFC 5424
 * e interpolação de placeholders `{chave}`) quanto para asserções em testes unitários.
 */
final class InMemoryLogger extends AbstractLogger
{
    private const array VALID_LEVELS = [
        LogLevel::EMERGENCY,
        LogLevel::ALERT,
        LogLevel::CRITICAL,
        LogLevel::ERROR,
        LogLevel::WARNING,
        LogLevel::NOTICE,
        LogLevel::INFO,
        LogLevel::DEBUG,
    ];

    /**
     * @var list<array{level: string, message: string, context: array<mixed>}>
     */
    private array $records = [];

    /**
     * @param mixed $level
     * @param array<mixed> $context
     */
    public function log($level, string|Stringable $message, array $context = []): void
    {
        if (!is_string($level) || !in_array($level, self::VALID_LEVELS, true)) {
            throw new InvalidArgumentException(
                sprintf('Invalid log level "%s".', is_scalar($level) ? (string) $level : get_debug_type($level)),
            );
        }

        $interpolated = self::interpolate((string) $message, $context);

        $this->records[] = [
            'level' => $level,
            'message' => $interpolated,
            'context' => $context,
        ];
    }

    /**
     * @return list<array{level: string, message: string, context: array<mixed>}>
     */
    public function records(): array
    {
        return $this->records;
    }

    public function hasRecord(string $level, string $messageSubstring): bool
    {
        foreach ($this->records as $record) {
            if ($record['level'] === $level && str_contains($record['message'], $messageSubstring)) {
                return true;
            }
        }

        return false;
    }

    public function clear(): void
    {
        $this->records = [];
    }

    /**
     * Implementa a interpolação de placeholders definida na seção 1.2 da PSR-3.
     *
     * @param array<mixed> $context
     */
    public static function interpolate(string $message, array $context): string
    {
        $replacements = [];

        foreach ($context as $key => $value) {
            if (!is_string($key)) {
                continue;
            }

            if ($value === null || is_scalar($value) || $value instanceof Stringable) {
                $replacements['{' . $key . '}'] = (string) $value;
            }
        }

        return strtr($message, $replacements);
    }
}
