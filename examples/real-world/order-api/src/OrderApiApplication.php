<?php

declare(strict_types=1);

namespace PhpStandards\RealWorld\OrderApi;

use Psr\Clock\ClockInterface;
use Psr\Container\ContainerInterface;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Log\LoggerInterface;
use Psr\SimpleCache\CacheInterface;
use Psr11\Implementations\AutowiringContainer;
use Psr13\Examples\LinkHeaderSerializer;
use Psr14\Examples\AuditTrailEventInterface;
use Psr14\Implementations\EventDispatcher;
use Psr14\Implementations\PrioritizedListenerProvider;
use Psr15\Examples\BearerAuthMiddleware;
use Psr15\Examples\ErrorCatchingMiddleware;
use Psr15\Examples\TimingHeaderMiddleware;
use Psr15\Implementations\MiddlewareDispatcher;
use Psr16\Implementations\InMemorySimpleCache;
use Psr17\Implementations\HttpFactory;

/**
 * Composition Root (PSR-11) que monta a mini API REST de pedidos integrando 9 PSRs sem framework.
 */
final class OrderApiApplication
{
    /**
     * @param array<string, string> $apiTokens
     */
    public static function buildContainer(
        LoggerInterface $logger,
        ClockInterface $clock,
        array $apiTokens = ['tok-order-api' => 'maria'],
    ): AutowiringContainer {
        $container = new AutowiringContainer();

        $factory = new HttpFactory();

        $container->instance(LoggerInterface::class, $logger);
        $container->instance(ClockInterface::class, $clock);
        $container->instance(ResponseFactoryInterface::class, $factory);
        $container->instance(StreamFactoryInterface::class, $factory);
        $container->instance(HttpFactory::class, $factory);
        $container->instance(LinkHeaderSerializer::class, new LinkHeaderSerializer());

        $container->set(
            CacheInterface::class,
            static function (ContainerInterface $c): CacheInterface {
                /** @var ClockInterface $clk */
                $clk = $c->get(ClockInterface::class);

                return new InMemorySimpleCache($clk);
            },
        );

        $container->set(
            EventDispatcherInterface::class,
            static function (ContainerInterface $c): EventDispatcherInterface {
                /** @var LoggerInterface $log */
                $log = $c->get(LoggerInterface::class);

                $provider = new PrioritizedListenerProvider();
                $provider->addListener(
                    AuditTrailEventInterface::class,
                    static function (AuditTrailEventInterface $event) use ($log): void {
                        $log->info('Auditoria API: {summary}', ['summary' => $event->auditSummary()]);
                    },
                );

                return new EventDispatcher($provider);
            },
        );

        $container->set(
            RequestHandlerInterface::class,
            static function (ContainerInterface $c) use ($apiTokens): RequestHandlerInterface {
                /** @var OrderApiHandler $handler */
                $handler = $c->get(OrderApiHandler::class);
                /** @var ResponseFactoryInterface $resFactory */
                $resFactory = $c->get(ResponseFactoryInterface::class);
                /** @var StreamFactoryInterface $streamFactory */
                $streamFactory = $c->get(StreamFactoryInterface::class);

                return new MiddlewareDispatcher(
                    fallbackHandler: $handler,
                    middlewares: [
                        new TimingHeaderMiddleware(),
                        new ErrorCatchingMiddleware($resFactory, $streamFactory),
                        new BearerAuthMiddleware($apiTokens, $resFactory, $streamFactory),
                    ],
                );
            },
        );

        return $container;
    }
}
