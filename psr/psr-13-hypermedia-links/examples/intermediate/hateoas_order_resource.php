<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . '/vendor/autoload.php';

use Psr13\Examples\LinkHeaderSerializer;
use Psr13\Implementations\GenericLinkProvider;
use Psr13\Implementations\Link;

$orderLinks = (new GenericLinkProvider())
    ->withLink(new Link('self', '/api/v1/orders/42'))
    ->withLink((new Link('payment', '/api/v1/orders/42/pay'))->withAttribute('method', 'POST'))
    ->withLink((new Link('cancel', '/api/v1/orders/42/cancel'))->withAttribute('method', 'DELETE'))
    ->withLink(new Link('items', '/api/v1/orders/42/items{?page,limit}'));

$serializer = new LinkHeaderSerializer();

$resource = [
    'id' => 42,
    'status' => 'pending_payment',
    'total' => 299.90,
    '_links' => $serializer->toHalLinks($orderLinks),
];

echo json_encode($resource, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . PHP_EOL;
