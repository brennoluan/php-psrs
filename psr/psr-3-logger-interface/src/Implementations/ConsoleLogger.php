<?php

declare(strict_types=1);

namespace Psr3\Implementations;

use Closure;
use Psr\Log\AbstractLogger;
use Psr\Log\InvalidArgumentException;
use Psr\Log\LogLevel;
use Stringable;
use Throwable;

/**
 * Logger didático de console aderente à PSR-3 com filtragem por nível mínimo.
 */
final class ConsoleLogger extends AbstractLogger
{
    private const array LEVEL_WEIGHTS = [
        LogLevel::DEBUG => 100,
        LogLevel::INFO => 200,
        LogLevel::NOTICE => 250,
        LogLevel::WARNING => 300,
        LogLevel::ERROR => 400,
        LogLevel::CRITICAL => 500,
        LogLevel::ALERT => 550,
        LogLevel::EMERGENCY => 600,
    ];

    /** @var Closure(string): void */
    private readonly Closure $writer;

    private readonly int $minimumWeight;

    /**
     * @param (callable(string): void)|null $writer
     */
    public function __construct(
        string $minimumLevel = LogLevel::DEBUG,
        ?callable $writer = null,
    ) {
        if (!isset(self::LEVEL_WEIGHTS[$minimumLevel])) {
            throw new InvalidArgumentException(sprintf('Unknown minimum log level "%s".', $minimumLevel));
        }

        $this->minimumWeight = self::LEVEL_WEIGHTS[$minimumLevel];
        $this->writer = $writer !== null
            ? Closure::fromCallable($writer)
            : static function (string $line): void {
                echo $line . PHP_EOL;
            };
    }

    /**
     * @param mixed $level
     * @param array<mixed> $context
     */
    public function log($level, string|Stringable $message, array $context = []): void
    {
        if (!is_string($level) || !isset(self::LEVEL_WEIGHTS[$level])) {
            throw new InvalidArgumentException(
                sprintf('Invalid log level "%s".', is_scalar($level) ? (string) $level : get_debug_type($level)),
            );
        }

        if (self::LEVEL_WEIGHTS[$level] < $this->minimumWeight) {
            return;
        }

        $interpolated = InMemoryLogger::interpolate((string) $message, $context);
        $line = sprintf('[%s] %s', strtoupper($level), $interpolated);

        if (isset($context['exception']) && $context['exception'] instanceof Throwable) {
            $exception = $context['exception'];
            $line .= sprintf(' | %s: %s', $exception::class, $exception->getMessage());
        }

        ($this->writer)($line);
    }
}
