<?php

declare(strict_types=1);

namespace PhpStandards\RealWorld\OrderApi;

use DateTimeImmutable;
use Psr\Clock\ClockInterface;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\SimpleCache\CacheInterface;
use Psr13\Examples\LinkHeaderSerializer;
use Psr13\Implementations\GenericLinkProvider;
use Psr13\Implementations\Link;

/**
 * Handler REST sem framework que combina PSR-7, PSR-13, PSR-14, PSR-15, PSR-16, PSR-17 e PSR-20.
 */
final class OrderApiHandler implements RequestHandlerInterface
{
    /** @var array<string, array{id: string, customer: string, total: float, created_at: string}> */
    private array $orders = [];

    private int $sequence = 1;

    public function __construct(
        private readonly ResponseFactoryInterface $responseFactory,
        private readonly StreamFactoryInterface $streamFactory,
        private readonly EventDispatcherInterface $eventDispatcher,
        private readonly CacheInterface $cache,
        private readonly ClockInterface $clock,
        private readonly LinkHeaderSerializer $linkSerializer,
    ) {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $method = $request->getMethod();
        $path = $request->getUri()->getPath();

        if ($method === 'POST' && $path === '/api/v1/orders') {
            return $this->createOrder($request);
        }

        if ($method === 'GET' && preg_match('#^/api/v1/orders/(ORD-\d+)$#', $path, $matches) === 1) {
            return $this->getOrder($matches[1]);
        }

        return $this->jsonResponse(404, ['error' => 'Route not found']);
    }

    private function createOrder(ServerRequestInterface $request): ResponseInterface
    {
        $idempotencyKey = $request->getHeaderLine('Idempotency-Key');
        if ($idempotencyKey !== '') {
            $cacheKey = 'idempotency.' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $idempotencyKey);
            $cached = $this->cache->get($cacheKey);
            if (is_array($cached)) {
                /** @var array{id: string, customer: string, total: float, created_at: string} $cached */
                return $this->orderResponse(200, $cached)->withHeader('X-Idempotent-Replay', 'true');
            }
        }

        $body = $request->getParsedBody();
        if (!is_array($body) || !isset($body['total']) || !is_numeric($body['total'])) {
            return $this->jsonResponse(422, ['error' => 'Field "total" must be numeric.']);
        }

        /** @var string $customer */
        $customer = $request->getAttribute('authenticated_user', 'anonymous');
        $orderId = sprintf('ORD-%d', $this->sequence++);
        $now = $this->clock->now();
        $total = round((float) $body['total'], 2);

        $order = [
            'id' => $orderId,
            'customer' => $customer,
            'total' => $total,
            'created_at' => $now->format(DateTimeImmutable::ATOM),
        ];

        $this->orders[$orderId] = $order;

        if ($idempotencyKey !== '') {
            $cacheKey = 'idempotency.' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $idempotencyKey);
            $this->cache->set($cacheKey, $order, ttl: 600);
        }

        $this->eventDispatcher->dispatch(new OrderCreatedEvent($orderId, $customer, $total, $now));

        return $this->orderResponse(201, $order);
    }

    private function getOrder(string $orderId): ResponseInterface
    {
        if (!isset($this->orders[$orderId])) {
            return $this->jsonResponse(404, ['error' => 'Order not found']);
        }

        return $this->orderResponse(200, $this->orders[$orderId]);
    }

    /**
     * @param array{id: string, customer: string, total: float, created_at: string} $order
     */
    private function orderResponse(int $status, array $order): ResponseInterface
    {
        $links = (new GenericLinkProvider())
            ->withLink(new Link('self', '/api/v1/orders/' . $order['id']))
            ->withLink((new Link('collection', '/api/v1/orders'))->withAttribute('method', 'POST'));

        $payload = array_merge($order, ['_links' => $this->linkSerializer->toHalLinks($links)]);

        return $this->jsonResponse($status, $payload)
            ->withHeader('Link', $this->linkSerializer->toHttpHeader($links));
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function jsonResponse(int $status, array $payload): ResponseInterface
    {
        return $this->responseFactory
            ->createResponse($status)
            ->withHeader('Content-Type', 'application/hal+json')
            ->withBody($this->streamFactory->createStream(json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)));
    }
}
