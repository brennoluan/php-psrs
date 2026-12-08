<?php

declare(strict_types=1);

namespace PhpStandards\Tests;

use DateInterval;
use Nyholm\Psr7\Factory\Psr17Factory;
use PhpStandards\Integration\CacheBridge\Psr6ToPsr16CacheAdapter;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use Psr\Log\LogLevel;
use Psr11\Implementations\AutowiringContainer;
use Psr14\Examples\AuditTrailEventInterface;
use Psr14\Examples\UserRegisteredEvent;
use Psr14\Implementations\EventDispatcher;
use Psr14\Implementations\PrioritizedListenerProvider;
use Psr15\Examples\BearerAuthMiddleware;
use Psr15\Examples\ProfileHandler;
use Psr15\Implementations\MiddlewareDispatcher;
use Psr16\Examples\ApiRateLimiter;
use Psr18\Examples\PaymentGatewayClient;
use Psr18\Implementations\RetryingHttpClient;
use Psr18\Implementations\StubHttpClient;
use Psr20\Implementations\FrozenClock;
use Psr3\Examples\AuthenticationService;
use Psr3\Implementations\InMemoryLogger;
use Psr6\Implementations\InMemoryCachePool;

final class IntegrationExamplesTest extends TestCase
{
    public function testPsr3AndPsr11LoggerResolvedThroughContainer(): void
    {
        $logger = new InMemoryLogger();
        $container = new AutowiringContainer();
        $container->instance(LoggerInterface::class, $logger);
        $container->set(
            AuthenticationService::class,
            static fn (): AuthenticationService => new AuthenticationService(
                ['user@test.local' => password_hash('pw', PASSWORD_BCRYPT)],
                $logger,
            ),
        );

        /** @var AuthenticationService $auth */
        $auth = $container->get(AuthenticationService::class);

        self::assertTrue($auth->authenticate('user@test.local', 'pw'));
        self::assertTrue($logger->hasRecord(LogLevel::INFO, 'autenticado com sucesso'));
    }

    public function testPsr6ToPsr16CacheBridgeSharesStateAndClockExpiration(): void
    {
        $clock = FrozenClock::fromString('2026-12-08T12:00:00+00:00');
        $pool = new InMemoryCachePool($clock);
        $adapter = new Psr6ToPsr16CacheAdapter($pool);
        $limiter = new ApiRateLimiter($adapter, maxRequests: 1, windowSeconds: 60);

        self::assertTrue($limiter->attempt('client-a'));
        self::assertFalse($limiter->attempt('client-a'));
        self::assertTrue($pool->hasItem('ratelimit.client-a'));

        $clock->advanceBy(new DateInterval('PT61S'));

        self::assertFalse($adapter->has('ratelimit.client-a'));
        self::assertTrue($limiter->attempt('client-a'));
    }

    public function testPsr7Psr15Psr17PipelineRunsWithNyholmFactory(): void
    {
        $nyholm = new Psr17Factory();
        $pipeline = new MiddlewareDispatcher(
            new ProfileHandler($nyholm, $nyholm),
            [new BearerAuthMiddleware(['tok-nyholm' => 'pedro'], $nyholm, $nyholm)],
        );

        $request = $nyholm->createServerRequest('GET', 'https://api.test/me')
            ->withHeader('Authorization', 'Bearer tok-nyholm');

        $response = $pipeline->handle($request);

        self::assertSame(200, $response->getStatusCode());
        self::assertStringContainsString('"user":"pedro"', (string) $response->getBody());
    }

    public function testPsr18AndPsr17ClientWithNyholmAndRetries(): void
    {
        $nyholm = new Psr17Factory();
        $stub = new StubHttpClient();
        $stub->queueOutcome($nyholm->createResponse(503)->withBody($nyholm->createStream('{"error":"retry"}')));
        $stub->queueOutcome($nyholm->createResponse(201)->withBody($nyholm->createStream('{"transaction_id":"tx_7"}')));

        $gateway = new PaymentGatewayClient(new RetryingHttpClient($stub, 2), $nyholm, $nyholm);
        $result = $gateway->charge('ORD-7', 4200);

        self::assertTrue($result['approved']);
        self::assertSame('tx_7', $result['transactionId']);
    }

    public function testPsr14EventsLoggedThroughPsr3Listener(): void
    {
        $logger = new InMemoryLogger();
        $provider = new PrioritizedListenerProvider();
        $provider->addListener(
            AuditTrailEventInterface::class,
            static function (AuditTrailEventInterface $event) use ($logger): void {
                $logger->info('Audit: {summary}', ['summary' => $event->auditSummary()]);
            },
        );

        $dispatcher = new EventDispatcher($provider);
        $dispatcher->dispatch(new UserRegisteredEvent('u-88', 'audit@test.local'));

        self::assertTrue($logger->hasRecord(LogLevel::INFO, 'Audit: UserRegistered(u-88, audit@test.local)'));
    }
}
