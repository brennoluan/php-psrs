<?php

declare(strict_types=1);

namespace PhpStandards\Tests;

use PhpStandards\RealWorld\OrderApi\OrderApiApplication;
use PHPUnit\Framework\TestCase;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Log\LogLevel;
use Psr17\Implementations\HttpFactory;
use Psr20\Implementations\FrozenClock;
use Psr3\Implementations\InMemoryLogger;

final class RealWorldOrderApiTest extends TestCase
{
    public function testEndToEndOrderCreationIdempotencyAuditAndHateoasLinks(): void
    {
        $logger = new InMemoryLogger();
        $clock = FrozenClock::fromString('2026-12-08T20:00:00+00:00');
        $container = OrderApiApplication::buildContainer($logger, $clock, ['tok-1' => 'sofia']);

        /** @var HttpFactory $factory */
        $factory = $container->get(HttpFactory::class);
        /** @var RequestHandlerInterface $app */
        $app = $container->get(RequestHandlerInterface::class);

        // Sem token => 401
        $unauth = $app->handle($factory->createServerRequest('POST', '/api/v1/orders'));
        self::assertSame(401, $unauth->getStatusCode());

        // Criação autenticada com Idempotency-Key => 201 + HATEOAS + Evento auditado + Clock determinístico
        $createReq = $factory->createServerRequest('POST', '/api/v1/orders')
            ->withHeader('Authorization', 'Bearer tok-1')
            ->withHeader('Idempotency-Key', 'idem-123')
            ->withParsedBody(['total' => 150.5]);

        $created = $app->handle($createReq);
        self::assertSame(201, $created->getStatusCode());
        self::assertStringContainsString('</api/v1/orders/ORD-1>; rel="self"', $created->getHeaderLine('Link'));
        self::assertTrue($created->hasHeader('X-Execution-Time-Ms'));

        /** @var array{id: string, customer: string, created_at: string, _links: array<string, mixed>} $payload */
        $payload = json_decode((string) $created->getBody(), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame('ORD-1', $payload['id']);
        self::assertSame('sofia', $payload['customer']);
        self::assertSame('2026-12-08T20:00:00+00:00', $payload['created_at']);
        self::assertArrayHasKey('self', $payload['_links']);
        self::assertTrue($logger->hasRecord(LogLevel::INFO, 'OrderCreated(id=ORD-1, customer=sofia'));

        // Replay idempotente => 200 com X-Idempotent-Replay e mesmo ORD-1 (sem disparar segundo evento)
        $replayed = $app->handle($createReq);
        self::assertSame(200, $replayed->getStatusCode());
        self::assertSame('true', $replayed->getHeaderLine('X-Idempotent-Replay'));
        self::assertCount(1, $logger->records());

        // Consulta GET => 200
        $fetched = $app->handle(
            $factory->createServerRequest('GET', '/api/v1/orders/ORD-1')
                ->withHeader('Authorization', 'Bearer tok-1'),
        );
        self::assertSame(200, $fetched->getStatusCode());
        self::assertStringContainsString('"id":"ORD-1"', (string) $fetched->getBody());
    }
}
