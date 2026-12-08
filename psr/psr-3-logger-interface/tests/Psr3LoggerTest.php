<?php

declare(strict_types=1);

namespace Psr3\Tests;

use Monolog\Handler\TestHandler;
use Monolog\Logger as MonologLogger;
use Monolog\Processor\PsrLogMessageProcessor;
use PHPUnit\Framework\TestCase;
use Psr\Log\InvalidArgumentException;
use Psr\Log\LoggerInterface;
use Psr\Log\LogLevel;
use Psr3\Examples\AuthenticationService;
use Psr3\Implementations\ConsoleLogger;
use Psr3\Implementations\InMemoryLogger;
use RuntimeException;
use Stringable;

final class Psr3LoggerTest extends TestCase
{
    public function testInMemoryLoggerImplementsOfficialContractAndInterpolatesPlaceholders(): void
    {
        $logger = new InMemoryLogger();

        self::assertInstanceOf(LoggerInterface::class, $logger);

        $stringable = new class () implements Stringable {
            public function __toString(): string
            {
                return 'Pedido {orderId} criado por {user}';
            }
        };

        $logger->info($stringable, [
            'orderId' => 42,
            'user' => 'brenno',
            'ignoredArray' => ['a', 'b'],
        ]);

        self::assertTrue($logger->hasRecord(LogLevel::INFO, 'Pedido 42 criado por brenno'));
    }

    public function testThrowsPsrInvalidArgumentExceptionForUnknownLogLevel(): void
    {
        $logger = new InMemoryLogger();

        $this->expectException(InvalidArgumentException::class);

        $logger->log('trace', 'Nível inexistente na RFC 5424');
    }

    public function testConsoleLoggerRespectsMinimumLevelAndFormatsExceptions(): void
    {
        $lines = [];
        $logger = new ConsoleLogger(
            minimumLevel: LogLevel::WARNING,
            writer: static function (string $line) use (&$lines): void {
                $lines[] = $line;
            },
        );

        $logger->info('Ignorado');
        $logger->error('Erro em {service}', [
            'service' => 'billing',
            'exception' => new RuntimeException('Timeout'),
        ]);

        self::assertCount(1, $lines);
        self::assertSame('[ERROR] Erro em billing | RuntimeException: Timeout', $lines[0]);
    }

    public function testAuthenticationServiceLogsLockoutFlowWithInMemoryLogger(): void
    {
        $logger = new InMemoryLogger();
        $service = new AuthenticationService(
            ['user@example.com' => password_hash('secret', PASSWORD_BCRYPT)],
            $logger,
        );

        self::assertFalse($service->authenticate('user@example.com', 'bad-1'));
        self::assertFalse($service->authenticate('user@example.com', 'bad-2'));
        self::assertFalse($service->authenticate('user@example.com', 'bad-3'));
        self::assertFalse($service->authenticate('user@example.com', 'secret'));

        self::assertTrue($logger->hasRecord(LogLevel::WARNING, 'tentativa 3'));
        self::assertTrue($logger->hasRecord(LogLevel::ALERT, 'Conta bloqueada'));
    }

    public function testAuthenticationServiceWorksSeamlesslyWithMonolog(): void
    {
        $handler = new TestHandler();
        $monolog = new MonologLogger('test', [$handler], [new PsrLogMessageProcessor()]);

        $service = new AuthenticationService(
            ['admin@example.com' => password_hash('valid', PASSWORD_BCRYPT)],
            $monolog,
        );

        self::assertTrue($service->authenticate('admin@example.com', 'valid'));
        self::assertTrue($handler->hasInfoThatContains('Usuário admin@example.com autenticado com sucesso.'));
    }
}
