<?php

declare(strict_types=1);

namespace Psr15\Tests;

use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr15\Examples\BearerAuthMiddleware;
use Psr15\Examples\ErrorCatchingMiddleware;
use Psr15\Examples\ProfileHandler;
use Psr15\Examples\TimingHeaderMiddleware;
use Psr15\Implementations\MiddlewareDispatcher;
use Psr17\Implementations\HttpFactory;
use RuntimeException;

final class Psr15HttpHandlersTest extends TestCase
{
    public function testMiddlewarePipelineShortCircuitsOnInvalidTokenAndPassesOnValidToken(): void
    {
        $factory = new HttpFactory();
        $auth = new BearerAuthMiddleware(['valid-token' => 'alice'], $factory, $factory);
        $timing = new TimingHeaderMiddleware();

        self::assertInstanceOf(MiddlewareInterface::class, $auth);
        self::assertInstanceOf(MiddlewareInterface::class, $timing);

        $pipeline = new MiddlewareDispatcher(
            new ProfileHandler($factory, $factory),
            [$timing, $auth],
        );

        self::assertInstanceOf(RequestHandlerInterface::class, $pipeline);

        $denied = $pipeline->handle($factory->createServerRequest('GET', '/me'));
        self::assertSame(401, $denied->getStatusCode());
        self::assertTrue($denied->hasHeader('X-Execution-Time-Ms'));

        $allowed = $pipeline->handle(
            $factory->createServerRequest('GET', '/me')->withHeader('Authorization', 'Bearer valid-token'),
        );
        self::assertSame(200, $allowed->getStatusCode());
        self::assertStringContainsString('"user":"alice"', (string) $allowed->getBody());
    }

    public function testErrorCatchingMiddlewareConvertsExceptionTo500Json(): void
    {
        $factory = new HttpFactory();
        $exploding = new class () implements RequestHandlerInterface {
            public function handle(ServerRequestInterface $request): ResponseInterface
            {
                throw new RuntimeException('Unexpected crash');
            }
        };

        $pipeline = new MiddlewareDispatcher(
            $exploding,
            [new ErrorCatchingMiddleware($factory, $factory)],
        );

        $response = $pipeline->handle($factory->createServerRequest('GET', '/boom'));

        self::assertSame(500, $response->getStatusCode());
        self::assertStringContainsString('Unexpected crash', (string) $response->getBody());
    }
}
